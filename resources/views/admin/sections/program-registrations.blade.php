<div class="space-y-7">
    <section class="relative overflow-hidden rounded-[28px] bg-slate-950 p-7 text-white sm:p-9">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border-[42px] border-white/[.04]"></div>
        <div class="relative flex flex-col justify-between gap-7 lg:flex-row lg:items-end">
            <div>
                <span class="inline-flex rounded-full border border-orange/25 bg-orange/10 px-3 py-1 text-[9px] font-extrabold uppercase tracking-widest text-[#ffbd8d]">Private application records</span>
                <h2 class="mt-5 text-[clamp(32px,5vw,52px)] font-extrabold leading-[1.03] tracking-[-.05em]">Programme registrations</h2>
                <p class="mt-4 max-w-2xl text-[13px] leading-7 text-slate-400">Review applications, record follow-up status and export the filtered records for authorised administrative use.</p>
            </div>
            <a class="inline-flex items-center justify-center rounded-xl bg-orange px-5 py-3 text-[11px] font-extrabold text-slate-950" href="{{ route('admin.program-registrations.export', ['search' => $registrationSearch, 'status' => $registrationStatus, 'program_id' => $registrationProgramId ?: null, 'sort' => $registrationSort]) }}"><i class="fa-solid fa-file-csv mr-2" aria-hidden="true"></i>Export filtered CSV</a>
        </div>
        <div class="relative mt-8 grid grid-cols-2 gap-3 border-t border-white/10 pt-6 lg:grid-cols-5">
            @foreach([['Total', $registrationTotal], ['New', $registrationCounts['new']], ['Contacted', $registrationCounts['contacted']], ['Confirmed', $registrationCounts['confirmed']], ['Declined', $registrationCounts['declined']]] as [$label, $value])
                <div><p class="text-[25px] font-extrabold">{{ number_format($value) }}</p><p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ $label }}</p></div>
            @endforeach
        </div>
    </section>

    <section class="rounded-[26px] border border-slate-200 bg-white p-6 shadow-[0_10px_30px_rgba(15,23,42,.04)] sm:p-8">
        <form class="grid gap-4 lg:grid-cols-[minmax(220px,1fr)_180px_220px_150px_auto]" method="GET" action="{{ route('admin.section', ['section' => 'program-registrations']) }}">
            <label class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Search applicants<input class="mt-2 min-h-11 w-full rounded-xl border border-slate-300 px-4 text-[13px] font-normal normal-case tracking-normal text-slate-900" type="search" name="search" value="{{ $registrationSearch }}" placeholder="Name, email, phone or institution"></label>
            <label class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Status<select class="mt-2 min-h-11 w-full rounded-xl border border-slate-300 px-3 text-[13px] font-normal normal-case tracking-normal text-slate-900" name="registration_status"><option value="">All statuses</option>@foreach(\App\Models\ProgramRegistration::STATUSES as $status)<option value="{{ $status }}" @selected($registrationStatus === $status)>{{ Str::headline($status) }}</option>@endforeach</select></label>
            <label class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Programme / cohort<select class="mt-2 min-h-11 w-full rounded-xl border border-slate-300 px-3 text-[13px] font-normal normal-case tracking-normal text-slate-900" name="program_id"><option value="">All programmes</option>@foreach($registrationPrograms as $program)<option value="{{ $program->id }}" @selected($registrationProgramId === $program->id)>{{ $program->title }}{{ $program->cohort ? ' · '.$program->cohort : '' }}</option>@endforeach</select></label>
            <label class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Sort<select class="mt-2 min-h-11 w-full rounded-xl border border-slate-300 px-3 text-[13px] font-normal normal-case tracking-normal text-slate-900" name="sort"><option value="newest" @selected($registrationSort === 'newest')>Newest first</option><option value="oldest" @selected($registrationSort === 'oldest')>Oldest first</option></select></label>
            <button class="min-h-11 self-end rounded-xl bg-navy px-5 text-[11px] font-extrabold text-white" type="submit">Apply filters</button>
        </form>
    </section>

    <section class="rounded-[26px] border border-slate-200 bg-white p-6 shadow-[0_10px_30px_rgba(15,23,42,.04)] sm:p-8">
        <div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-[10px] font-extrabold uppercase tracking-widest text-orange">Application queue</p><h2 class="mt-2 text-[26px] font-extrabold tracking-[-.035em] text-slate-950">{{ $programRegistrations->total() }} matching registrations</h2></div><p class="text-[11px] text-slate-500">Applicant-supplied information is private.</p></div>
        <div class="mt-7 space-y-3">
            @forelse($programRegistrations as $registration)
                <details class="group overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 open:bg-white open:shadow-md">
                    <summary class="grid cursor-pointer list-none grid-cols-[minmax(0,1fr)_auto] items-center gap-4 p-5 [&::-webkit-details-marker]:hidden">
                        <span class="min-w-0"><span class="block truncate text-[15px] font-extrabold text-slate-950">{{ $registration->full_name }}</span><span class="mt-1 block truncate text-[11px] text-slate-500">{{ $registration->registration_reference }} · {{ $registration->program->title }}{{ $registration->program->cohort ? ' · '.$registration->program->cohort : '' }} · {{ $registration->created_at->format('j M Y, g:i A') }}</span></span>
                        <span class="flex items-center gap-2">@if($registration->payment_declared_at)<span class="rounded-full bg-emerald-100 px-3 py-1 text-[9px] font-extrabold uppercase tracking-wide text-emerald-800">Payment marked</span>@endif<span class="rounded-full px-3 py-1 text-[9px] font-extrabold uppercase tracking-wide {{ match($registration->status) {'new' => 'bg-orange-100 text-orange-800', 'contacted' => 'bg-blue-100 text-blue-800', 'confirmed' => 'bg-emerald-100 text-emerald-800', default => 'bg-slate-200 text-slate-700'} }}">{{ $registration->status }}</span><i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition group-open:rotate-180" aria-hidden="true"></i></span>
                    </summary>
                    <div class="border-t border-slate-200 p-5 sm:p-6">
                        <dl class="grid gap-4 text-[12px] sm:grid-cols-2 xl:grid-cols-3">
                            @foreach([['Reference', $registration->registration_reference], ['Email', $registration->email], ['Phone', $registration->phone], ['WhatsApp', $registration->whatsapp_number], ['Professional role', $registration->professional_role], ['School / institution', $registration->institution], ['State', $registration->state], ['Teaching experience', $registration->teaching_experience], ['Payment declaration', $registration->payment_declared_at?->format('Marked paid on j M Y, g:i A') ?? 'Not marked as paid'], ['Consent recorded', $registration->consent_at->format('j M Y, g:i A')]] as [$label, $value])
                                <div><dt class="font-extrabold text-slate-900">{{ $label }}</dt><dd class="mt-1 break-words text-slate-600">{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                        <div class="mt-5 grid gap-4 lg:grid-cols-2"><div class="rounded-xl bg-slate-50 p-4"><p class="text-[11px] font-extrabold text-slate-900">Reason for joining</p><p class="mt-2 whitespace-pre-line text-[12px] leading-6 text-slate-600">{{ $registration->motivation }}</p></div><div class="rounded-xl bg-slate-50 p-4"><p class="text-[11px] font-extrabold text-slate-900">Additional information</p><p class="mt-2 whitespace-pre-line text-[12px] leading-6 text-slate-600">{{ $registration->additional_information ?: 'None supplied.' }}</p></div></div>
                        <form class="mt-5 grid gap-4 border-t border-slate-200 pt-5 lg:grid-cols-[180px_minmax(240px,1fr)_auto] lg:items-end" method="POST" action="{{ route('admin.program-registrations.update', $registration) }}">@csrf @method('PATCH')
                            <label class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Application status<select class="mt-2 min-h-11 w-full rounded-xl border border-slate-300 px-3 text-[13px] font-normal normal-case tracking-normal text-slate-900" name="status">@foreach(\App\Models\ProgramRegistration::STATUSES as $status)<option value="{{ $status }}" @selected($registration->status === $status)>{{ Str::headline($status) }}</option>@endforeach</select></label>
                            <label class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Internal administrative notes<textarea class="mt-2 min-h-24 w-full rounded-xl border border-slate-300 p-3 text-[13px] font-normal normal-case tracking-normal text-slate-900" name="admin_notes" maxlength="5000">{{ $registration->admin_notes }}</textarea></label>
                            <button class="min-h-11 rounded-xl bg-teal px-5 text-[11px] font-extrabold text-white" type="submit">Save update</button>
                        </form>
                    </div>
                </details>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center"><p class="text-[16px] font-extrabold text-slate-900">No registrations match these filters.</p><p class="mt-2 text-[12px] text-slate-500">Adjust the search or filters to review other applications.</p></div>
            @endforelse
        </div>
        @if($programRegistrations->hasPages())<div class="mt-6">{{ $programRegistrations->links() }}</div>@endif
    </section>
</div>
