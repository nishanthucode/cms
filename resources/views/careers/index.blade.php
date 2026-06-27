@extends('layouts.app')
@section('title', 'Careers')

@section('content')

{{-- ── HERO SECTION ── --}}
<div class="relative overflow-hidden bg-gradient-to-br from-[#013912] via-[#004d26] to-[#1dbf73] py-20 md:py-32">
    {{-- Decorative Background Glow --}}
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-green-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-6 relative z-10">
        <div class="max-w-3xl reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 text-white/90 text-xs font-bold tracking-widest uppercase mb-6 border border-white/20">
                Join our visionary team
            </span>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-black text-white leading-[1.1] mb-6">
                Be Part of the <span class="text-emerald-300">Future.</span>
            </h1>
            <p class="text-lg md:text-xl text-white/80 leading-relaxed font-medium mb-8">
                Work on projects that matter, learn with experts, and grow in a culture that values innovation and impact. We're building something great, and we want you to be part of it.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#open-positions" class="px-8 py-4 bg-white text-[#013912] font-bold rounded-lg hover:bg-emerald-50 transition-all shadow-xl hover:-translate-y-1">
                    See Open Roles
                </a>
                <a href="{{ route('contact') }}" class="px-8 py-4 border-2 border-white/30 text-white font-bold rounded-lg hover:bg-white/10 transition-all">
                    Reach Out
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ── CORE VALUES SECTION ── --}}
<div class="bg-gray-50 py-20 border-b border-gray-200">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            {{-- Growth --}}
            <div class="reveal">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Continuous Growth</h3>
                <p class="text-gray-600 leading-relaxed font-medium">Unlock your full potential through learning Stipends, mentorship, and opportunities to lead high-stakes projects.</p>
            </div>
            {{-- Innovation --}}
            <div class="reveal" style="transition-delay: 150ms;">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.751-1.002-2.368l-.548-.547z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Impactful Innovation</h3>
                <p class="text-gray-600 leading-relaxed font-medium">We don't just solve problems; we redefine standards. Join a team where your ideas can become global solutions.</p>
            </div>
            {{-- Work-Life --}}
            <div class="reveal" style="transition-delay: 300ms;">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">People First</h3>
                <p class="text-gray-600 leading-relaxed font-medium">Talent isn't just a resource; it's a personality. Flexible working, health perks, and a culture that respects your time.</p>
            </div>
        </div>
    </div>
</div>

{{-- ── OPEN POSITIONS ── --}}
<div id="open-positions" class="bg-white py-24">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-16 reveal">
            <h2 class="text-3xl md:text-5xl font-black text-gray-900 mb-4">Open Positions</h2>
            <p class="text-lg text-gray-500 font-medium max-w-xl mx-auto">Found your perfect fit? Click to expand details and apply in minutes.</p>
        </div>

        @if(session('success'))
        <div class="mb-10 p-5 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-4 text-emerald-800 reveal">
            <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <p class="font-bold text-lg">Application Received!</p>
                <p class="font-medium text-emerald-700/80">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        <div class="space-y-6">
            @forelse($jobs as $job)
            <div class="group border border-gray-100 rounded-2xl bg-white shadow-sm hover:shadow-xl hover:border-emerald-100 transition-all duration-300 overflow-hidden reveal">
                {{-- Job Header --}}
                <div class="p-8 cursor-pointer flex flex-col md:flex-row md:items-center justify-between gap-6"
                     onclick="toggleJob({{ $job->id }})">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="text-xl md:text-2xl font-black text-gray-900 group-hover:text-emerald-600 transition-colors">
                                {{ $job->title }}
                            </h3>
                            @if($job->job_type)
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-full">
                                {{ $job->job_type }}
                            </span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-6 text-gray-500 text-sm font-bold">
                            @if($job->location)
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $job->location }}
                            </span>
                            @endif
                            @if($job->salary_range)
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $job->salary_range }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6">
                        <button class="bg-gray-100 text-gray-900 px-6 py-2.5 rounded-lg font-black text-sm group-hover:bg-emerald-600 group-hover:text-white transition-all whitespace-nowrap">
                            View Details
                        </button>
                        <div id="toggle-icon-{{ $job->id }}" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 transition-transform duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                {{-- Job Body --}}
                <div id="job-body-{{ $job->id }}" class="hidden border-t border-gray-100 bg-gray-50/50">
                    <div class="p-8 md:p-12">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-12">
                            <div>
                                <h4 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-4">Job Description</h4>
                                <div class="text-gray-700 leading-relaxed font-medium space-y-4">
                                    {!! nl2br(e($job->description)) !!}
                                </div>
                            </div>
                            @if($job->requirements)
                            <div>
                                <h4 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-4">Core Requirements</h4>
                                <div class="text-gray-700 leading-relaxed font-medium">
                                    {!! nl2br(e($job->requirements)) !!}
                                </div>
                            </div>
                            @endif
                        </div>

                        {{-- Apply Form --}}
                        <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
                            <h4 class="text-xl font-black text-gray-900 mb-8">Ready to Apply?</h4>
                            <form method="POST" action="{{ route('careers.apply', $job) }}" enctype="multipart/form-data" class="space-y-6">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Full Name *</label>
                                        <input type="text" name="applicant_name" required placeholder="John Doe"
                                               class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Email Address *</label>
                                        <input type="email" name="applicant_email" required placeholder="john@example.com"
                                               class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Phone Number</label>
                                        <input type="text" name="applicant_phone" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile"
                                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                               class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Resume (PDF/DOC)</label>
                                        <div class="relative group/file">
                                            <input type="file" name="resume" accept=".pdf,.doc,.docx" id="resume-{{ $job->id }}"
                                                   onchange="showFileName(this, {{ $job->id }})"
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                            <div class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 border-dashed rounded-xl flex items-center gap-3 text-gray-400 font-medium group-hover/file:border-emerald-500 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                                <span id="resume-name-{{ $job->id }}">Choose file...</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="block text-sm font-bold text-gray-700">Cover Letter</label>
                                        <span id="char-count-{{ $job->id }}" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">0 / 500 Char</span>
                                    </div>
                                    <textarea name="cover_letter" rows="4" maxlength="500" placeholder="A short introduction..."
                                              oninput="updateCharCount(this, {{ $job->id }})"
                                              class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium resize-none"></textarea>
                                </div>
                                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-[#013912] text-white font-black rounded-xl hover:bg-emerald-700 transition-all hover:shadow-lg hover:-translate-y-0.5">
                                    Send Application →
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-20 reveal">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-5xl">💼</div>
                <h3 class="text-2xl font-black text-gray-900 mb-2">No Active Openings</h3>
                <p class="text-gray-500 font-medium mb-8">We're always looking for talent. Send your details anyway!</p>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-emerald-600 font-black hover:gap-3 transition-all">
                    Reach out to us <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function toggleJob(id) {
    const body = document.getElementById('job-body-' + id);
    const icon = document.getElementById('toggle-icon-' + id);
    if (!body || !icon) return;

    const isHidden = body.classList.contains('hidden');
    
    // Close others? (Optional UX choice)
    // document.querySelectorAll('[id^="job-body-"]').forEach(b => b.classList.add('hidden'));
    
    if (isHidden) {
        body.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
        icon.classList.add('bg-emerald-50', 'text-emerald-600');
    } else {
        body.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
        icon.classList.remove('bg-emerald-50', 'text-emerald-600');
    }
}

function showFileName(input, jobId) {
    const nameSpan = document.getElementById('resume-name-' + jobId);
    if (input.files && input.files[0]) {
        nameSpan.textContent = input.files[0].name;
        nameSpan.parentElement.classList.add('text-gray-900');
        nameSpan.parentElement.classList.replace('border-gray-200', 'border-emerald-500');
    } else {
        nameSpan.textContent = 'Choose file...';
        nameSpan.parentElement.classList.remove('text-gray-900');
        nameSpan.parentElement.classList.replace('border-emerald-500', 'border-gray-200');
    }
}

function updateCharCount(textarea, jobId) {
    const countSpan = document.getElementById('char-count-' + jobId);
    const current = textarea.value.length;
    countSpan.textContent = current + ' / 500 Char';
    if (current >= 480) {
        countSpan.classList.add('text-red-500');
    } else {
        countSpan.classList.remove('text-red-500');
    }
}
</script>
@endpush
