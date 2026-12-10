<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;
use ZipArchive;

class PlatformBackupController extends Controller
{
    private const BACKUP_DIRECTORY = 'platform-backups';

    public function index(): JsonResponse
    {
        $disk = Storage::disk('local');
        $backups = collect($disk->files(self::BACKUP_DIRECTORY))
            ->filter(fn (string $path): bool => preg_match('/^canteen-backup-[\w-]+\.zip$/', basename($path)) === 1)
            ->map(fn (string $path): array => [
                'id' => pathinfo($path, PATHINFO_FILENAME),
                'name' => basename($path),
                'createdAt' => date(DATE_ATOM, $disk->lastModified($path)),
                'sizeBytes' => $disk->size($path),
            ])
            ->sortByDesc('createdAt')
            ->values();

        return response()->json($backups)->header('Cache-Control', 'no-store, private');
    }

    public function store(): JsonResponse
    {
        if (! class_exists(ZipArchive::class)) {
            return response()->json(['message' => 'The PHP zip extension must be enabled to create backups.'], 503);
        }

        $disk = Storage::disk('local');
        $backupPath = $disk->path(self::BACKUP_DIRECTORY);
        File::ensureDirectoryExists($backupPath);
        $lockPath = $backupPath.DIRECTORY_SEPARATOR.'.backup.lock';
        $lock = @fopen($lockPath, 'c');
        if ($lock === false) {
            return response()->json(['message' => 'Could not open the backup lock file.'], 503);
        }
        if (! flock($lock, LOCK_EX | LOCK_NB)) {
            fclose($lock);
            return response()->json(['message' => 'A database backup is already running.'], 409);
        }
        @chmod($lockPath, 0600);

        $id = 'canteen-backup-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(8));
        $filename = "{$id}.zip";
        $finalPath = $disk->path(self::BACKUP_DIRECTORY.'/'.$filename);
        $workDirectory = storage_path('app/backup-work/'.$id);
        $databaseFilename = "database-{$id}.zip";
        $databaseArchive = $disk->path(config('backup.backup.name').'/'.$databaseFilename);

        try {
            File::ensureDirectoryExists($workDirectory);
            config(['backup.backup.source.databases' => [config('database.default')]]);
            $exitCode = Artisan::call('backup:run', [
                '--only-db' => true,
                '--disable-notifications' => true,
                '--filename' => $databaseFilename,
                '--timeout' => 300,
            ]);
            if ($exitCode !== 0 || ! is_file($databaseArchive)) {
                Log::error('Canteen database backup command failed.', [
                    'exit_code' => $exitCode,
                    'output' => Artisan::output(),
                ]);
                throw new RuntimeException('The database export failed. Check the backend logs and database dump utility.');
            }

            $this->assembleArchive($databaseArchive, $finalPath, $workDirectory, $id);
            return response()->json([
                'id' => $id,
                'name' => $filename,
                'createdAt' => date(DATE_ATOM, filemtime($finalPath)),
                'sizeBytes' => filesize($finalPath),
            ], 201)->header('Cache-Control', 'no-store, private');
        } catch (Throwable $error) {
            @unlink($finalPath);
            Log::error('Canteen platform backup failed.', [
                'backup_id' => $id,
                'exception' => $error->getMessage(),
            ]);
            throw $error;
        } finally {
            $disk->delete(config('backup.backup.name').'/'.$databaseFilename);
            File::deleteDirectory($workDirectory);
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public function download(string $id): BinaryFileResponse
    {
        $path = $this->backupPath($id);
        abort_unless(is_file($path), 404, 'Backup not found.');

        return response()->download($path, basename($path), [
            'Content-Type' => 'application/zip',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function destroy(string $id)
    {
        $path = $this->backupPath($id);
        abort_unless(is_file($path), 404, 'Backup not found.');
        unlink($path);

        return response()->noContent();
    }

    private function assembleArchive(
        string $databaseArchivePath,
        string $finalPath,
        string $workDirectory,
        string $id,
    ): void {
        $databaseZip = new ZipArchive();
        if ($databaseZip->open($databaseArchivePath) !== true) {
            throw new RuntimeException('The database export archive could not be opened.');
        }

        $outputZip = new ZipArchive();
        if ($outputZip->open($finalPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $databaseZip->close();
            throw new RuntimeException('The final ZIP archive could not be created.');
        }

        try {
            $databaseDumpCount = 0;
            $archivePassword = config('backup.backup.password');
            if (is_string($archivePassword) && $archivePassword !== '') {
                $databaseZip->setPassword($archivePassword);
            }

            for ($index = 0; $index < $databaseZip->numFiles; $index++) {
                $entry = $databaseZip->getNameIndex($index);
                if (! is_string($entry) || ! str_starts_with($entry, 'db-dumps/')) {
                    continue;
                }

                $dumpName = basename($entry);
                if ($dumpName === '' || $dumpName === '.' || $dumpName === '..') {
                    continue;
                }

                $source = $databaseZip->getStream($entry);
                if ($source === false) {
                    continue;
                }
                $dumpPath = $workDirectory.DIRECTORY_SEPARATOR.$dumpName;
                $destination = fopen($dumpPath, 'wb');
                if ($destination === false) {
                    fclose($source);
                    throw new RuntimeException('Could not write the database dump to temporary storage.');
                }
                stream_copy_to_stream($source, $destination);
                fclose($source);
                fclose($destination);
                if (! $outputZip->addFile($dumpPath, 'databases/'.$dumpName)) {
                    throw new RuntimeException('Could not add the database dump to the backup archive.');
                }
                $databaseDumpCount++;
            }

            if ($databaseDumpCount === 0) {
                throw new RuntimeException('The database export did not contain a SQL dump.');
            }

            $filesDirectory = storage_path('app/public');
            $outputZip->addEmptyDir('files');
            if (File::isDirectory($filesDirectory)) {
                foreach (File::allFiles($filesDirectory) as $file) {
                    $relativePath = str_replace('\\', '/', $file->getRelativePathname());
                    if (! $outputZip->addFile($file->getPathname(), 'files/'.$relativePath)) {
                        throw new RuntimeException('Could not add an uploaded file to the backup archive.');
                    }
                }
            }

            $outputZip->addFromString('manifest.json', json_encode([
                'application' => 'Smart CanteenAI',
                'backupId' => $id,
                'createdAt' => now()->toIso8601String(),
                'databaseConnection' => config('database.default'),
                'filesDirectory' => 'storage/app/public',
            ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
            $outputZip->addFromString('README.txt', implode(PHP_EOL, [
                'Smart CanteenAI recovery archive',
                '',
                'databases/ contains the SQL database export.',
                'files/ contains uploaded files from storage/app/public.',
                'Restore application code from the matching GitHub repository commit.',
                'Configure a new .env file separately; credentials and secrets are never included.',
                'Restore the SQL dump with the database engine client, then copy files/ into storage/app/public.',
                '',
            ]));

            if (! $outputZip->close()) {
                throw new RuntimeException('The backup archive could not be finalized.');
            }
        } catch (Throwable $error) {
            $outputZip->close();
            throw $error;
        } finally {
            $databaseZip->close();
        }
    }

    private function backupPath(string $id): string
    {
        abort_unless(preg_match('/^canteen-backup-[\w-]+$/', $id) === 1, 404, 'Backup not found.');

        return Storage::disk('local')->path(self::BACKUP_DIRECTORY.'/'.$id.'.zip');
    }
}
