@extends('admin.layouts.app')
@section('title','Blog Posts') @section('page-title','Blog Posts')
@section('header-actions')
<a href="{{ route('admin.blog.create') }}" class="btn-primary">+ New Post</a>
@endsection
@section('content')
<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Date</th><th></th></tr></thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td style="font-weight:600; color:var(--ink); max-width:280px;">
                        <span style="display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $post->title }}</span>
                    </td>
                    <td>{{ $post->category->name ?? '—' }}</td>
                    <td>{{ $post->author->name ?? '—' }}</td>
                    <td><span class="badge {{ $post->is_published ? 'badge-green' : 'badge-yellow' }}">{{ $post->is_published ? 'Published' : 'Draft' }}</span></td>
                    <td style="font-size:.78rem;">{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.blog.edit', $post) }}" class="table-action" style="margin-right:.75rem;">Edit</a>
                        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" style="display:inline;" onsubmit="return confirm('Delete post?')">
                            @csrf @method('DELETE') <button class="table-action-del">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; color:var(--ink3); padding:2.5rem;">No posts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1.25rem; border-top:1px solid var(--border);">{{ $posts->links() }}</div>
</div>
@endsection