@extends('admin.layouts.app')
@section('title', 'Backup') @section('page-title', 'Backup System')

@section('content')

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:1.5rem;">

    {{-- Create backup --}}
    <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
        <div style="width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.25rem; background:var(--purple-lt); color:var(--purple); margin-bottom:.5rem;">
            💾
        </div>
        <div>
            <h2 style="font-weight:700; font-size:1.1rem; color:var(--ink); margin-bottom:.5rem;">Create Backup</h2>
            <p style="font-size:.85rem; color:var(--ink3); line-height:1.6; margin-bottom:1rem;">
                Creates a <strong style="color:var(--ink);">.zip</strong> file containing:<br>
                • Full database SQL dump<br>
                • All uploaded images & files
            </p>
        </div>
        <form method="POST" action="{{ route('admin.backup.create') }}" id="backup-form" style="margin-top:auto;">
            @csrf
            <button type="submit" onclick="startBackup()" id="backup-btn"
                    class="btn-primary" style="width:100%; padding:.75rem 1rem; font-size:.9rem; font-weight:600;">
                ⟳ Create Backup Now
            </button>
        </form>
    </div>

    {{-- Stats --}}
    <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
        <p class="section-label">Storage Overview</p>
        <div style="display:flex; flex-direction:column; gap:1rem; margin-top:.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); padding-bottom:.5rem;">
                <span style="font-size:.85rem; color:var(--ink2); font-weight:500;">Total Backups</span>
                <span style="font-size:.95rem; font-weight:700; color:var(--ink);">{{ $files->count() }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); padding-bottom:.5rem;">
                <span style="font-size:.85rem; color:var(--ink2); font-weight:500;">Latest Backup</span>
                <span style="font-size:.85rem; font-weight:600; color:var(--purple);">{{ $files->first()['date'] ?? '—' }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:.85rem; color:var(--ink2); font-weight:500;">Storage Location</span>
                <span style="font-size:.75rem; font-family:monospace; background:var(--bg); padding:.2rem .5rem; border-radius:4px; color:var(--ink3);">storage/app/backups/</span>
            </div>
        </div>
    </div>

    {{-- Info --}}
    <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
        <p class="section-label">Backup Tips</p>
        <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:.75rem; font-size:.85rem; color:var(--ink2); line-height:1.5;">
            <li style="display:flex; gap:.5rem;"><span style="color:var(--purple);">•</span> Create backups before major site changes</li>
            <li style="display:flex; gap:.5rem;"><span style="color:var(--purple);">•</span> Download and store backups securely off-server</li>
            <li style="display:flex; gap:.5rem;"><span style="color:var(--purple);">•</span> Delete old backups periodically to free up disk space</li>
            <li style="display:flex; gap:.5rem;"><span style="color:var(--purple);">•</span> The SQL file can be easily imported via phpMyAdmin</li>
        </ul>
    </div>
</div>

{{-- Backup files list --}}
<div class="card" style="margin-top:2rem; overflow:hidden;">
    <div style="padding:1.25rem; border-bottom:1px solid var(--border); background:var(--sidebar-bg);">
        <p class="section-label" style="margin:0;">Existing Backups</p>
    </div>

    @if($files->isEmpty())
    <div style="padding:3rem 1.5rem; text-align:center; color:var(--ink3); font-size:.9rem; font-weight:500;">
        No backups yet. Create your first one above.
    </div>
    @else
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:600px;">
            <thead>
                <tr style="border-bottom:2px solid var(--border); background:var(--bg);">
                    <th style="text-align:left; padding:1rem 1.25rem; font-size:.75rem; font-weight:700; color:var(--ink3); text-transform:uppercase; letter-spacing:.05em;">Filename</th>
                    <th style="text-align:left; padding:1rem 1.25rem; font-size:.75rem; font-weight:700; color:var(--ink3); text-transform:uppercase; letter-spacing:.05em;">Size</th>
                    <th style="text-align:left; padding:1rem 1.25rem; font-size:.75rem; font-weight:700; color:var(--ink3); text-transform:uppercase; letter-spacing:.05em;">Created Date</th>
                    <th style="text-align:right; padding:1rem 1.25rem; font-size:.75rem; font-weight:700; color:var(--ink3); text-transform:uppercase; letter-spacing:.05em;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($files as $file)
                <tr style="border-bottom:1px solid var(--border); transition:background .2s;" onmouseover="this.style.background='var(--sidebar-bg)'" onmouseout="this.style.background='transparent'">
                    <td style="padding:1rem 1.25rem; font-family:monospace; font-size:.85rem; color:var(--ink);"><strong>{{ $file['name'] }}</strong></td>
                    <td style="padding:1rem 1.25rem; font-size:.85rem; color:var(--ink2); font-weight:600;"><span style="background:var(--bg); padding:.2rem .5rem; border-radius:6px; border:1px solid var(--border);">{{ $file['size'] }}</span></td>
                    <td style="padding:1rem 1.25rem; font-size:.85rem; color:var(--ink2);">{{ $file['date'] }}</td>
                    <td style="padding:1rem 1.25rem;">
                        <div style="display:flex; items-center:center; justify-content:flex-end; gap:1rem;">
                            <a href="{{ route('admin.backup.download', $file['name']) }}"
                               style="font-size:.8rem; font-weight:600; color:var(--purple); text-decoration:none; display:flex; align-items:center; gap:.3rem;"
                               onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                               ↓ Download
                            </a>
                            <form method="POST" action="{{ route('admin.backup.destroy', $file['name']) }}"
                                  onsubmit="return confirm('Are you sure you want to permanently delete this backup?')" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:none; border:none; cursor:pointer; font-size:.8rem; font-weight:600; color:#ff6b6b; display:flex; align-items:center; gap:.2rem; padding:0;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                                    ✕ Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@push('scripts')
<script>
function startBackup() {
    const btn = document.getElementById('backup-btn');
    const form = document.getElementById('backup-form');
    
    // Changing text first
    btn.textContent = '⟳ Creating backup...';
    btn.style.opacity = '.6';
    
    // We use a tiny timeout before disabling to ensure the form submission registers
    setTimeout(() => {
        btn.disabled = true;
    }, 50);
}
</script>
@endpush
@endsection
