@extends('admin.layouts.app')
@section('title','Products') @section('page-title','Products')
@section('header-actions')
<a href="{{ route('admin.products.create') }}" class="btn-primary">+ Add Product</a>
@endsection
@section('content')
<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Product</th><th>Category</th><th>Images</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:.75rem;">
                            @if($product->images->first())
                            <img src="{{ Storage::url($product->images->first()->image_path) }}" style="width:42px; height:42px; border-radius:6px; object-fit:cover; border:1px solid var(--border);">
                            @else
                            <div style="width:42px; height:42px; border-radius:6px; background:var(--bg2); display:flex; align-items:center; justify-content:center; font-size:.7rem; color:var(--ink3);">N/A</div>
                            @endif
                            <span style="font-weight:600; color:var(--ink);">{{ $product->name }}</span>
                        </div>
                    </td>
                    <td>{{ $product->category->name ?? '—' }}</td>
                    <td>{{ $product->images->count() }}</td>
                    <td><span class="badge {{ $product->is_active ? 'badge-green' : 'badge-gray' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.products.edit', $product) }}?page={{ $products->currentPage() }}" class="table-action" style="margin-right:.75rem;">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline;" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE') <button class="table-action-del">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center; color:var(--ink3); padding:2.5rem;">No products yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1.25rem; border-top:1px solid var(--border);">{{ $products->links() }}</div>
</div>
@endsection