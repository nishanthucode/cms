@extends('admin.layouts.app')
@section('title', 'Activity Logs') @section('page-title', 'Activity Logs')

@section('content')
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr style="border-bottom:1px solid #2a3144; background:#161b27;">
                    <th class="text-left px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-400">User</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Action</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Module</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Record</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-400">IP</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr class="border-b hover:bg-white/[.02] transition-colors" style="border-color:#2a3144;">
                    <td class="px-5 py-3 text-white font-medium">{{ $log->user->name ?? 'System' }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full font-medium
                            {{ $log->action === 'created' ? 'bg-green-500/15 text-green-400'  : '' }}
                            {{ $log->action === 'updated' ? 'bg-yellow-500/15 text-yellow-400': '' }}
                            {{ $log->action === 'deleted' ? 'bg-red-500/15 text-red-400'      : '' }}">
                            {{ ucfirst($log->action) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-slate-300">{{ $log->module }}</td>
                    <td class="px-5 py-3 text-slate-400">#{{ $log->record_id ?? '—' }}</td>
                    <td class="px-5 py-3 text-slate-500 text-xs font-mono">{{ $log->ip_address }}</td>
                    <td class="px-5 py-3 text-slate-400 text-xs">{{ $log->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No activity logs yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t" style="border-color:#2a3144;">{{ $logs->links() }}</div>
</div>
@endsection
