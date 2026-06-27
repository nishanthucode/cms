@extends('admin.layouts.app')
@section('title', 'Manage Footer')
@section('page-title', 'Footer Navigation Management')

@section('content')
<div style="display:flex; flex-direction:column; gap:1.5rem;">
    
    {{-- ── Tagline Section ──────────────── --}}
    <div class="card" style="padding:1.5rem;">
        <p class="section-label" style="margin-bottom:1rem;">Footer Tagline / Brief Description</p>
        <form method="POST" action="{{ route('admin.footer.description.update') }}" style="display:flex; gap:1rem; align-items:flex-end;">
            @csrf
            <div style="flex:1;">
                <textarea name="footer_description" rows="2" placeholder="e.g., Safe, Reliable & Professional Scaffolding Solutions."
                          style="width:100%; padding:.6rem .9rem; margin-top:.35rem; resize:none;">{{ $about->footer_description ?? '' }}</textarea>
            </div>
            <button type="submit" class="btn-primary" style="padding:.65rem 1.5rem;">
                Save Tagline
            </button>
        </form>
    </div>

    {{-- ── Global Add Header Section ────── --}}
    <div class="card" style="padding:1.5rem; background: var(--bg2); border: 2px dashed var(--border);">
        <p class="section-label" style="margin-bottom:1rem; color:var(--blue);">+ Add New Footer Header (Column)</p>
        <form method="POST" action="{{ route('admin.footer.category.store') }}" style="display:grid; grid-template-columns: 1fr 120px 160px; gap:1rem; align-items:end;">
            @csrf
            <div>
                <label>Header Name</label>
                <input type="text" name="name" placeholder="e.g., Quick Links" required
                       style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">
            </div>
            <div>
                <label>Display Order</label>
                <input type="number" name="display_order" value="1" min="1"
                       style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">
            </div>
            <button type="submit" class="btn-primary" style="padding:.65rem;">
                Create Header
            </button>
        </form>
    </div>

    {{-- ── List of Headers and their independent sections ── --}}
    @forelse($categories as $cat)
    <div class="card" style="padding:0; overflow:hidden;">
        {{-- Header Bar --}}
        <div style="background:var(--bg2); border-bottom:1px solid var(--border); padding:1rem 1.5rem; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <span style="font-size:1.1rem; font-weight:800; color:var(--ink);">{{ $cat->name }}</span>
                <span style="font-size:.7rem; background:var(--blue-lt); color:var(--blue); padding:.2rem .5rem; border-radius:4px; font-weight:700;">ORDER: {{ $cat->display_order }}</span>
            </div>
            <div style="display:flex; gap:.75rem;">
                {{-- Edit Header Form (Inline Toggle-via-Prompt or just simple form) --}}
                <button onclick="editHeaderName('{{ $cat->id }}', '{{ $cat->name }}', '{{ $cat->display_order }}')" style="border:none; background:none; cursor:pointer; color:var(--blue); font-size:.85rem; font-weight:600;">Edit Header</button>
                
                <form method="POST" action="{{ route('admin.footer.category.destroy', $cat) }}" onsubmit="return confirm('Delete this header and all its links?')">
                    @csrf @method('DELETE')
                    <button style="border:none; background:none; cursor:pointer; color:var(--red); font-size:.85rem; font-weight:600;">Delete Header</button>
                </form>
            </div>
        </div>

        {{-- Links Table --}}
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead style="background:#fafafa; border-bottom:1px solid var(--border);">
                <tr>
                    <th style="padding:.75rem 1.5rem; font-size:.7rem; font-weight:700; color:var(--ink3); text-transform:uppercase;">Link Label</th>
                    <th style="padding:.75rem 1.5rem; font-size:.7rem; font-weight:700; color:var(--ink3); text-transform:uppercase;">URL / Target</th>
                    <th style="padding:.75rem 1.5rem; font-size:.7rem; font-weight:700; color:var(--ink3); text-transform:uppercase; text-align:center;">Order</th>
                    <th style="padding:.75rem 1.5rem; font-size:.7rem; font-weight:700; color:var(--ink3); text-transform:uppercase; text-align:right;">Action</th>
                </tr>
            </thead>
            <tbody style="font-size:.875rem;">
                @forelse($cat->links as $link)
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:1rem 1.5rem; font-weight:600; color:var(--ink);">{{ $link->label }}</td>
                    <td style="padding:1rem 1.5rem; color:var(--ink2); font-family:monospace; font-size:.8rem;">{{ $link->url }}</td>
                    <td style="padding:1rem 1.5rem; text-align:center; font-weight:700; color:var(--ink3);">{{ $link->display_order }}</td>
                    <td style="padding:1rem 1.5rem; text-align:right;">
                        <form method="POST" action="{{ route('admin.footer.link.destroy', $link) }}" onsubmit="return confirm('Remove this link?')">
                            @csrf @method('DELETE')
                            <button style="border:none; background:none; cursor:pointer; color:var(--red); font-size:1.1rem; line-height:1;">✕</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:2rem 1.5rem; text-align:center; color:var(--ink3); font-size:.85rem;">No links in this column yet. Add one below.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Add Link Form (Attached to Header) --}}
        <div style="padding:1.25rem 1.5rem; background:#fcfcfc; border-top:1px solid var(--border);">
            <p style="font-size:.75rem; font-weight:700; color:var(--ink2); margin-bottom:.75rem; text-transform:uppercase;">Add New Link to "{{ $cat->name }}"</p>
            <form method="POST" action="{{ route('admin.footer.link.store') }}" style="display:grid; grid-template-columns:1fr 1fr 100px 100px; gap:.75rem; align-items:end;">
                @csrf
                <input type="hidden" name="footer_category_id" value="{{ $cat->id }}">
                <div>
                    <label style="font-size:.7rem;">Link Label</label>
                    <input type="text" name="label" placeholder="e.g. Terms of Service" required
                           style="width:100%; padding:.5rem .75rem; margin-top:.25rem; font-size:.85rem;">
                </div>
                <div>
                    <label style="font-size:.7rem;">URL / Route</label>
                    <input type="text" name="url" placeholder="/terms" required
                           style="width:100%; padding:.5rem .75rem; margin-top:.25rem; font-size:.85rem;">
                </div>
                <div>
                    <label style="font-size:.7rem;">Order</label>
                    <input type="number" name="display_order" value="1" min="1"
                           style="width:100%; padding:.5rem .75rem; margin-top:.25rem; font-size:.85rem;">
                </div>
                <button type="submit" class="btn-primary" style="padding:.5rem; font-size:.85rem;">
                    + Add Link
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="card" style="padding:4rem; text-align:center;">
        <h3 style="color:var(--ink3);">No headers created yet. Use the form above to start.</h3>
    </div>
    @endforelse

</div>

{{-- Hidden Form for Editing Headers via JS --}}
<form id="edit-header-form" method="POST" style="display:none;">
    @csrf @method('PUT')
    <input type="hidden" name="name" id="edit-header-name">
    <input type="hidden" name="display_order" id="edit-header-order">
</form>

<script>
function editHeaderName(id, currentName, currentOrder) {
    const newName = prompt('Enter new name for header:', currentName);
    if (!newName) return;
    
    const newOrder = prompt('Enter display order:', currentOrder);
    if (!newOrder) return;

    const form = document.getElementById('edit-header-form');
    form.action = `/admin/footer/category/${id}`;
    document.getElementById('edit-header-name').value = newName;
    document.getElementById('edit-header-order').value = newOrder;
    form.submit();
}
</script>
@endsection
