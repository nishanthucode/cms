@extends('admin.layouts.app')
@section('title', 'User Management') @section('page-title', 'User Management')

@section('header-actions')
    <span style="font-size:.78rem; color:var(--ink3);">Manage admin accounts &amp; permissions</span>
@endsection

@section('content')
    <div class="card" style="overflow:hidden;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td style="color:var(--ink3); font-size:.75rem;">{{ $user->id }}</td>
                            <td>
                                <div style="display:flex; align-items:center; gap:.6rem;">
                                    <div
                                        style="width:32px; height:32px; border-radius:50%; background:{{ $user->isSuperAdmin() ? 'var(--accent)' : 'var(--blue)' }}; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.75rem; font-weight:700; flex-shrink:0;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span style="font-weight:500; font-size:.85rem;">{{ $user->name }}</span>
                                        @if($user->id === auth()->id())
                                            <span class="badge badge-blue" style="margin-left:.4rem; font-size:.6rem;">You</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:.82rem; color:var(--ink2);">{{ $user->email }}</td>
                            <td>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.role', $user) }}" style="display:inline;">
                                        @csrf @method('PATCH')
                                        <select name="role" onchange="this.form.submit()"
                                            style="font-size:.75rem; padding:.3rem .5rem; border-radius:5px; margin:0; width:auto;">
                                            <option value="editor" {{ $user->role === 'editor' ? 'selected' : '' }}>Editor</option>
                                            <option value="super_admin" {{ $user->role === 'super_admin' ? 'selected' : '' }}>Admin
                                            </option>
                                        </select>
                                    </form>
                                @else
                                    <span class="badge badge-red">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge badge-green">Active</span>
                                @else
                                    <span class="badge badge-yellow">Pending</span>
                                @endif
                            </td>
                            <td style="font-size:.78rem; color:var(--ink3);">{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div style="display:flex; align-items:center; gap:.6rem;">
                                    @if($user->id !== auth()->id())
                                        {{-- Toggle Active --}}
                                        <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}"
                                            style="display:inline;">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn-ghost" style="font-size:.75rem; padding:.35rem .75rem;"
                                                onclick="return confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} this user?')">
                                                {{ $user->is_active ? '⊗ Deactivate' : '✓ Activate' }}
                                            </button>
                                        </form>
                                        {{-- Delete --}}
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="table-action-del"
                                                onclick="return confirm('Permanently delete {{ $user->name }}?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Reset Password UI --}}
                                    <div
                                        style="display:flex; align-items:center; gap:.4rem; border:1px solid var(--border); padding:.2rem .4rem; border-radius:8px; background:var(--bg-lt);">
                                        <form method="POST" action="{{ route('admin.users.reset-password', $user) }}"
                                            style="display:flex; align-items:center; gap:.3rem; margin:0;"
                                            onsubmit="return confirm('Reset password for {{ $user->name }}?')">
                                            @csrf @method('PATCH')
                                            <input type="text" name="new_password" placeholder="New Password" required
                                                minlength="8"
                                                style="font-size:.72rem; padding:.25rem .5rem; border-radius:5px; border:1px solid var(--border); width:110px; height:28px; margin:0; background:#fff;">
                                            <button type="submit" class="btn-primary"
                                                style="font-size:.7rem; padding:.25rem .75rem; border-radius:5px; height:28px; white-space:nowrap; background:var(--purple); color:#fff; border:none; cursor:pointer;">
                                                Set Pass
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--ink3); padding:2rem;">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection