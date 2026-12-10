'use client';

import { useCallback, useEffect, useMemo, useState } from 'react';

type Backup = {
  id: string;
  name: string;
  createdAt: string;
  sizeBytes: number;
};

type SortKey = 'name' | 'createdAt' | 'sizeBytes';
type SortDirection = 'asc' | 'desc';

const pageSize = 10;

export default function PlatformBackups() {
  const [backups, setBackups] = useState<Backup[]>([]);
  const [loading, setLoading] = useState(true);
  const [creating, setCreating] = useState(false);
  const [deletingId, setDeletingId] = useState('');
  const [search, setSearch] = useState('');
  const [sortKey, setSortKey] = useState<SortKey>('createdAt');
  const [sortDirection, setSortDirection] = useState<SortDirection>('desc');
  const [page, setPage] = useState(1);
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');

  const loadBackups = useCallback(async () => {
    setLoading(true);
    setError('');
    try {
      const response = await fetch('/api/backend/platform/backups', { cache: 'no-store' });
      const data: unknown = await response.json();
      if (!response.ok || !Array.isArray(data)) {
        throw new Error(readMessage(data, 'Could not load backups.'));
      }
      setBackups(data.filter(isBackup));
    } catch (cause) {
      setError(cause instanceof Error ? cause.message : 'Could not load backups.');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => { void loadBackups(); }, [loadBackups]);

  const visibleBackups = useMemo(() => {
    const normalized = search.trim().toLowerCase();
    return backups
      .filter((backup) => !normalized || backup.name.toLowerCase().includes(normalized))
      .sort((left, right) => {
        const comparison = sortKey === 'createdAt'
          ? Date.parse(left.createdAt) - Date.parse(right.createdAt)
          : sortKey === 'sizeBytes'
            ? left.sizeBytes - right.sizeBytes
            : left.name.localeCompare(right.name);
        return sortDirection === 'asc' ? comparison : -comparison;
      });
  }, [backups, search, sortDirection, sortKey]);
  const pageCount = Math.max(1, Math.ceil(visibleBackups.length / pageSize));
  const pageBackups = visibleBackups.slice((page - 1) * pageSize, page * pageSize);

  function changeSort(key: SortKey) {
    if (sortKey === key) setSortDirection((current) => current === 'asc' ? 'desc' : 'asc');
    else {
      setSortKey(key);
      setSortDirection(key === 'createdAt' ? 'desc' : 'asc');
    }
    setPage(1);
  }

  async function createBackup() {
    if (creating) return;
    setCreating(true);
    setError('');
    setNotice('');
    try {
      const response = await fetch('/api/backend/platform/backups', { method: 'POST' });
      const result: unknown = await response.json();
      if (!response.ok) throw new Error(readMessage(result, 'Backup could not be created.'));
      setNotice('Database and uploaded files backup created successfully.');
      await loadBackups();
    } catch (cause) {
      setError(cause instanceof Error ? cause.message : 'Backup could not be created.');
    } finally {
      setCreating(false);
    }
  }

  async function deleteBackup(backup: Backup) {
    if (deletingId || !window.confirm(`Delete "${backup.name}"? This cannot be undone.`)) return;
    setDeletingId(backup.id);
    setError('');
    setNotice('');
    try {
      const response = await fetch(`/api/backend/platform/backups/${encodeURIComponent(backup.id)}`, {
        method: 'DELETE',
      });
      if (!response.ok) {
        const result: unknown = await response.json();
        throw new Error(readMessage(result, 'Backup could not be deleted.'));
      }
      setNotice(`${backup.name} deleted.`);
      await loadBackups();
    } catch (cause) {
      setError(cause instanceof Error ? cause.message : 'Backup could not be deleted.');
    } finally {
      setDeletingId('');
    }
  }

  return (
    <section className="platform-page">
      <div className="platform-page-header">
        <div>
          <p className="text-xs font-bold uppercase tracking-[.16em] text-emerald-700">Data protection</p>
          <h1 className="m-0 text-3xl font-extrabold text-slate-950">Database backups</h1>
          <p className="mt-2 text-sm text-slate-500">Each ZIP contains a database export and uploaded files.</p>
        </div>
        <button
          type="button"
          onClick={() => void createBackup()}
          disabled={creating}
          className="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 disabled:cursor-wait disabled:opacity-60"
        >
          {creating ? 'Creating backup…' : 'Backup Now'}
        </button>
      </div>

      <div className="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950">
        Backups are stored on this server. Download them and keep an off-server copy to protect against server or disk failure.
      </div>
      {error && <p className="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{error}</p>}
      {notice && <p className="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{notice}</p>}

      <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-4">
          <div>
            <h2 className="m-0 text-lg font-bold text-slate-900">Backup archive list</h2>
            <p className="mt-1 text-xs text-slate-500">{visibleBackups.length} backup{visibleBackups.length === 1 ? '' : 's'}</p>
          </div>
          <label className="w-full max-w-sm">
            <span className="sr-only">Search backups</span>
            <input
              type="search"
              value={search}
              onChange={(event) => { setSearch(event.target.value); setPage(1); }}
              placeholder="Search backup name"
              className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
            />
          </label>
        </div>
        <div className="overflow-x-auto">
          <table className="w-full min-w-[760px] border-collapse text-left text-sm">
            <thead className="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
              <tr>
                <th scope="col" className="px-4 py-3">Sl</th>
                <th scope="col" className="px-4 py-3"><SortButton label="Backup Name" active={sortKey === 'name'} direction={sortDirection} onClick={() => changeSort('name')} /></th>
                <th scope="col" className="px-4 py-3"><SortButton label="Date" active={sortKey === 'createdAt'} direction={sortDirection} onClick={() => changeSort('createdAt')} /></th>
                <th scope="col" className="px-4 py-3"><SortButton label="Size" active={sortKey === 'sizeBytes'} direction={sortDirection} onClick={() => changeSort('sizeBytes')} /></th>
                <th scope="col" className="px-4 py-3">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {loading ? (
                <tr><td colSpan={5} className="px-4 py-12 text-center text-slate-500">Loading backups…</td></tr>
              ) : pageBackups.length ? pageBackups.map((backup, index) => (
                <tr key={backup.id} className="hover:bg-slate-50/70">
                  <td className="px-4 py-3 text-slate-500">{(page - 1) * pageSize + index + 1}</td>
                  <td className="px-4 py-3 font-semibold text-slate-900">{backup.name}</td>
                  <td className="px-4 py-3 text-slate-600">{formatDate(backup.createdAt)}</td>
                  <td className="px-4 py-3 text-slate-600">{formatBytes(backup.sizeBytes)}</td>
                  <td className="px-4 py-3">
                    <div className="flex gap-2">
                      <a
                        href={`/api/backend/platform/backups/${encodeURIComponent(backup.id)}/download`}
                        className="rounded-lg border border-emerald-200 px-3 py-2 text-xs font-bold text-emerald-800 hover:bg-emerald-50"
                      >Download</a>
                      <button
                        type="button"
                        onClick={() => void deleteBackup(backup)}
                        disabled={Boolean(deletingId)}
                        className="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-700 hover:bg-red-50 disabled:opacity-50"
                      >{deletingId === backup.id ? 'Deleting…' : 'Delete'}</button>
                    </div>
                  </td>
                </tr>
              )) : (
                <tr><td colSpan={5} className="px-4 py-12 text-center text-slate-500">{search ? 'No backups match your search.' : 'No backups yet. Select “Backup Now” to create one.'}</td></tr>
              )}
            </tbody>
          </table>
        </div>
        <div className="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 py-3">
          <span className="text-xs text-slate-500">Page {page} of {pageCount}</span>
          <div className="flex gap-2">
            <button type="button" onClick={() => setPage((current) => Math.max(1, current - 1))} disabled={page <= 1} className="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold disabled:opacity-40">Previous</button>
            <button type="button" onClick={() => setPage((current) => Math.min(pageCount, current + 1))} disabled={page >= pageCount} className="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold disabled:opacity-40">Next</button>
          </div>
        </div>
      </section>
    </section>
  );
}

function SortButton({
  label,
  active,
  direction,
  onClick,
}: {
  label: string;
  active: boolean;
  direction: SortDirection;
  onClick: () => void;
}) {
  return (
    <button type="button" onClick={onClick} className="inline-flex items-center gap-1 font-bold uppercase tracking-wide">
      {label}<span aria-hidden="true">{active ? (direction === 'asc' ? '↑' : '↓') : '↕'}</span>
    </button>
  );
}

function isBackup(value: unknown): value is Backup {
  return value !== null
    && typeof value === 'object'
    && 'id' in value && typeof value.id === 'string'
    && 'name' in value && typeof value.name === 'string'
    && 'createdAt' in value && typeof value.createdAt === 'string'
    && 'sizeBytes' in value && typeof value.sizeBytes === 'number';
}

function readMessage(value: unknown, fallback: string): string {
  if (value && typeof value === 'object' && 'message' in value && typeof value.message === 'string') {
    return value.message;
  }
  return fallback;
}

function formatDate(value: string): string {
  const date = new Date(value);
  return Number.isNaN(date.getTime()) ? value : date.toLocaleString();
}

function formatBytes(bytes: number): string {
  if (bytes < 1024) return `${bytes} B`;
  const units = ['KB', 'MB', 'GB', 'TB'];
  let value = bytes / 1024;
  let unitIndex = 0;
  while (value >= 1024 && unitIndex < units.length - 1) {
    value /= 1024;
    unitIndex++;
  }
  return `${value.toFixed(1)} ${units[unitIndex]}`;
}
