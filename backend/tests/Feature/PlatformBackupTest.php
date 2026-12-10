<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlatformBackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $platformAdmin = User::withoutGlobalScopes()->forceCreate([
            'tenant_id' => null,
            'name' => 'Backup Platform Admin',
            'username' => 'backup-platform-admin',
            'email' => 'backup-platform-admin@example.test',
            'phone' => '01700000061',
            'token_no' => 999061,
            'role' => 'platform_admin',
            'status' => 'active',
            'password' => 'correct-password',
        ]);
        Sanctum::actingAs($platformAdmin, ['platform_admin']);
    }

    public function test_platform_admin_can_list_and_download_backups(): void
    {
        $path = 'platform-backups/canteen-backup-20261210-120000-abc12345.zip';
        Storage::disk('local')->put($path, 'zip-content');

        $this->getJson('/api/platform/backups')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', basename($path))
            ->assertJsonPath('0.sizeBytes', strlen('zip-content'));

        $this->get('/api/platform/backups/canteen-backup-20261210-120000-abc12345/download')
            ->assertOk()
            ->assertHeader('content-type', 'application/zip')
            ->assertHeader('content-disposition', 'attachment; filename=canteen-backup-20261210-120000-abc12345.zip');
    }

    public function test_platform_admin_can_delete_a_backup_and_cannot_use_path_traversal(): void
    {
        $id = 'canteen-backup-20261210-120000-abc12345';
        Storage::disk('local')->put("platform-backups/{$id}.zip", 'zip-content');

        $this->deleteJson("/api/platform/backups/{$id}")
            ->assertNoContent();
        Storage::disk('local')->assertMissing("platform-backups/{$id}.zip");

        $this->getJson('/api/platform/backups/%2E%2E%2Foutside/download')
            ->assertNotFound();
    }
}
