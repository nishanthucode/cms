@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

@push('styles')
<style>
    .dash-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; margin-bottom: 1.75rem; }
    .dash-grid-2 { display: grid; grid-template-columns: 1fr 340px; gap: 1.25rem; }
    @media (max-width: 1024px) {
        .dash-grid-4 { grid-template-columns: repeat(2, 1fr); }
        .dash-grid-2 { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .dash-grid-4 { grid-template-columns: 1fr; }
    }
</style>
@endpush

{{-- Stat Cards --}}
<div class="dash-grid-4">

    <div class="stat-card">
        <div class="stat-icon ic-red" style="border-radius:12px;">📩</div>
        <div class="stat-number">{{ $totalEnquiries ?? 0 }}</div>
        <div class="stat-label">Enquiries</div>
        <div style="margin-top:.75rem; padding-top:.75rem; border-top:1px solid var(--border); display:flex; align-items:center; gap:.4rem; font-size:.75rem; color:var(--green); font-weight:600;">
            <span>↑</span> <span style="color:var(--ink3); font-weight:400;">Total received</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon ic-pink" style="border-radius:12px;">✦</div>
        <div class="stat-number">{{ $totalBlogs ?? 0 }}</div>
        <div class="stat-label">Blog Posts</div>
        <div style="margin-top:.75rem; padding-top:.75rem; border-top:1px solid var(--border); display:flex; align-items:center; gap:.4rem; font-size:.75rem; color:var(--ink3); font-weight:400;">
            Published articles
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon ic-green" style="border-radius:12px;">▣</div>
        <div class="stat-number">{{ $totalProducts ?? 0 }}</div>
        <div class="stat-label">Products</div>
        <div style="margin-top:.75rem; padding-top:.75rem; border-top:1px solid var(--border); display:flex; align-items:center; gap:.4rem; font-size:.75rem; color:var(--ink3); font-weight:400;">
            Active listings
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon ic-orange" style="border-radius:12px;">◈</div>
        <div class="stat-number">{{ $totalServices ?? 0 }}</div>
        <div class="stat-label">Services</div>
        <div style="margin-top:.75rem; padding-top:.75rem; border-top:1px solid var(--border); display:flex; align-items:center; gap:.4rem; font-size:.75rem; color:var(--ink3); font-weight:400;">
            Active services
        </div>
    </div>

    <!-- @if(auth()->user()->isSuperAdmin() && ($pendingUsers ?? 0) > 0)
    <div class="stat-card" style="background:var(--yellow-lt); border-color:var(--yellow); cursor:pointer;" onclick="location.href='{{ route('admin.users.index') }}'">
        <div class="stat-icon ic-yellow" style="border-radius:12px; background:var(--yellow); color:#fff; opacity:1;">⏳</div>
        <div class="stat-number" style="color:#92400e;">{{ $pendingUsers }}</div>
        <div class="stat-label" style="color:#92400e;">Pending Approvals</div>
        <div style="margin-top:.75rem; padding-top:.75rem; border-top:1px solid #fcd34d; font-size:.75rem; color:#92400e; font-weight:600;">
            Review and activate accounts →
        </div>
    </div>
    @endif -->

</div>

{{-- Second row --}}
<div class="dash-grid-4">
    <div class="stat-card">
        <div class="stat-icon ic-yellow" style="border-radius:12px;">◧</div>
        <div class="stat-number">{{ $totalProjects ?? 0 }}</div>
        <div class="stat-label">Projects</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon ic-teal" style="border-radius:12px;">⊡</div>
        <div class="stat-number">{{ $totalGalleryImages ?? 0 }}</div>
        <div class="stat-label">Gallery Images</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon ic-blue" style="border-radius:12px;">◎</div>
        <div class="stat-number">{{ $totalJobs ?? 0 }}</div>
        <div class="stat-label">Job Listings</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon ic-purple" style="border-radius:12px;">★</div>
        <div class="stat-number">{{ $totalTestimonials ?? 0 }}</div>
        <div class="stat-label">Testimonials</div>
    </div>
</div>

{{-- Bottom section --}}
<div class="dash-grid-2">

    {{-- Recent Enquiries --}}
    <div class="card">
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between;">
            <div>
                <p style="font-weight:700; font-size:.95rem; color:var(--ink);">Recent Enquiries</p>
                <p style="font-size:.75rem; color:var(--ink3); margin-top:2px;">Latest messages from visitors</p>
            </div>
            <a href="{{ route('admin.enquiries.index') }}" class="btn-ghost" style="font-size:.75rem;">View All →</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentEnquiries ?? [] as $e)
                    <tr>
                        <td style="font-weight:600; color:var(--ink);">{{ $e->name }}</td>
                        <td style="font-size:.8rem;">{{ $e->email }}</td>
                        <td>{{ $e->service_interest ?? '—' }}</td>
                        <td>
                            <span class="badge {{ match($e->status) {
                                'new'     => 'badge-blue',
                                'read'    => 'badge-yellow',
                                'replied' => 'badge-green',
                                'closed'  => 'badge-gray',
                                default   => 'badge-gray'
                            } }}">{{ ucfirst($e->status) }}</span>
                        </td>
                        <td style="font-size:.78rem; color:var(--ink3);">{{ $e->created_at->format('d M') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color:var(--ink3); padding:2.5rem;">No enquiries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card" style="padding:1.25rem;">
        <p style="font-weight:700; font-size:.95rem; color:var(--ink); margin-bottom:.25rem;">Quick Actions</p>
        <p style="font-size:.75rem; color:var(--ink3); margin-bottom:1.1rem;">Jump to common tasks</p>

        <div style="display:flex; flex-direction:column; gap:.6rem;">
            @foreach([
                [route('admin.blog.create'),        'ic-pink',   '✦', 'Write Blog Post'],
                [route('admin.products.create'),    'ic-green',  '▣', 'Add Product'],
                [route('admin.enquiries.index'),    'ic-red',    '◉', 'View Enquiries'],
                [route('admin.sliders.create'),     'ic-blue',   '▤', 'Add Hero Slide'],
                [route('admin.hero-nav-items.create'),'ic-indigo','▥', 'Add Navbar Link'],
                [route('admin.careers.create'),     'ic-orange', '◎', 'Post New Job'],
                [route('admin.gallery.index'),      'ic-cyan',   '⊡', 'Manage Gallery'],
                [route('admin.testimonials.create'),'ic-purple', '★', 'Add Testimonial'],
            ] as [$url, $ic, $icon, $label])
            <a href="{{ $url }}" style="display:flex; align-items:center; gap:.75rem; padding:.65rem .875rem; border-radius:10px; border:1px solid var(--border); background:var(--bg); transition:all .18s; font-size:.83rem; font-weight:500; color:var(--ink2);"
               onmouseover="this.style.background='var(--purple-lt)'; this.style.borderColor='var(--purple-mid)'; this.style.color='var(--purple)';"
               onmouseout="this.style.background='var(--bg)'; this.style.borderColor='var(--border)'; this.style.color='var(--ink2)';">
                <span class="nav-icon {{ $ic }}" style="width:28px; height:28px; border-radius:8px; font-size:.8rem; display:flex; align-items:center; justify-content:center; flex-shrink:0;">{{ $icon }}</span>
                {{ $label }}
                <span style="margin-left:auto; color:var(--ink3); font-size:.8rem;">→</span>
            </a>
            @endforeach
        </div>
    </div>

</div>

<div class="card" style="margin-top:1.25rem; overflow:hidden;">
    <div style="padding:1.1rem 1.25rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; gap:1rem;">
        <div>
            <p style="font-weight:700; font-size:.95rem; color:var(--ink);">Navbar Management</p>
            <p style="font-size:.75rem; color:var(--ink3); margin-top:2px;">Cards shown right below the Navbar.</p>
        </div>
        <div style="display:flex; align-items:center; gap:.6rem;">
            <a href="{{ route('admin.hero-nav-items.create') }}" class="btn-primary" style="padding:.5rem .85rem; font-size:.75rem;">+ Add Link</a>
            <a href="{{ route('admin.hero-nav-items.index') }}" class="btn-ghost" style="font-size:.75rem;">Manage All</a>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Card</th>
                    <th>URL</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($heroNavItems as $item)
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:.6rem;">
                            <span style="width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; color:var(--ink2); border:1px solid var(--border); border-radius:8px;">
                                {!! $heroNavIcons[$item->icon_key] ?? '' !!}
                            </span>
                            <strong style="color:var(--ink);">{{ $item->label }}</strong>
                        </div>
                    </td>
                    <td style="max-width:340px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $item->url }}</td>
                    <td>{{ $item->display_order }}</td>
                    <td><span class="badge {{ $item->is_active ? 'badge-green' : 'badge-gray' }}">{{ $item->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <div style="display:flex; align-items:center; gap:.7rem;">
                            <a href="{{ route('admin.hero-nav-items.edit', $item) }}" class="table-action">Edit</a>
                            <form method="POST" action="{{ route('admin.hero-nav-items.destroy', $item) }}" onsubmit="return confirm('Delete this Navbar link?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="table-action-del">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:var(--ink3); padding:1.85rem;">No Navbar links found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
