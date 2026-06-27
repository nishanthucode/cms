@extends('admin.layouts.app')
@section('title', 'Enquiry Detail')
@section('page-title', 'Enquiry Detail')

@section('header-actions')
    <a href="{{ route('admin.enquiries.index') }}" class="btn-outline">← Back</a>
@endsection

@section('content')
    <div style="display:grid; grid-template-columns: 2fr 300px; gap:1.25rem; align-items:start;">

        {{-- Left column --}}
        <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.5rem;">

            <div>
                <p class="section-label" style="margin-bottom:.4rem;">Name</p>
                <p style="font-size:1.1rem; font-weight:600; color:var(--ink);">{{ $enquiry->name }}</p>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                <div>
                    <p class="section-label" style="margin-bottom:.4rem;">Email</p>
                    <a href="mailto:{{ $enquiry->email }}"
                        style="color:var(--purple); text-decoration:none; font-weight:500;">
                        {{ $enquiry->email }}
                    </a>
                </div>
                <div>
                    <p class="section-label" style="margin-bottom:.4rem;">Phone</p>
                    <p style="color:var(--ink2); font-weight:500;">{{ $enquiry->phone ?: '—' }}</p>
                </div>
            </div>

            <div>
                <p class="section-label" style="margin-bottom:.4rem;">Service Interest</p>
                <p style="color:var(--ink2); font-weight:500;">{{ $enquiry->service_interest ?: '—' }}</p>
            </div>

            <div>
                <p class="section-label" style="margin-bottom:.6rem;">Message</p>
                <div
                    style="background:var(--bg); border:1px solid var(--border); border-radius:var(--radius); padding:1.25rem; font-size:.9rem; line-height:1.6; color:var(--ink2);">
                    {!! nl2br(e($enquiry->message)) !!}
                </div>
            </div>

        </div>

        {{-- Right column --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                <p class="section-label">Details</p>

                <div style="display:flex; flex-direction:column; gap:.8rem; font-size:.85rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color:var(--ink3); font-weight:600;">Received</span>
                        <span
                            style="font-weight:600; color:var(--ink);">{{ $enquiry->created_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color:var(--ink3); font-weight:600;">Status</span>
                        @php
                            $badgeClasses = [
                                'new' => 'badge-blue',
                                'read' => 'badge-yellow',
                                'replied' => 'badge-green',
                                'closed' => 'badge-gray'
                            ];
                            $badgeClass = $badgeClasses[$enquiry->status] ?? 'badge-gray';
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            {{ ucfirst($enquiry->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                <p class="section-label">Update Status</p>

                <form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()" style="width:100%;">
                        @foreach(['new', 'read', 'replied', 'closed'] as $s)
                            <option value="{{ $s }}" {{ $enquiry->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </form>

                <a href="mailto:{{ $enquiry->email }}" class="btn-primary" style="width:100%; margin-top:.5rem;">
                    Reply via Email
                </a>
            </div>

        </div>

    </div>
@endsection