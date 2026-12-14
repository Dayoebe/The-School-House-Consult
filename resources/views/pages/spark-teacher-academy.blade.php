<section class="public-hero relative overflow-hidden bg-slate-50 text-slate-950">
    <div class="relative mx-auto grid min-h-[650px] w-[calc(100%-48px)] max-w-7xl grid-cols-[1.05fr_.95fr] items-center gap-14 py-16 max-[900px]:grid-cols-1 max-[640px]:w-[calc(100%-32px)] max-[640px]:py-12">
        <div>
            <a class="inline-flex items-center gap-2 text-[11px] font-bold text-orange" href="{{ route('programs.index') }}">← All programmes</a>
            <p class="mt-7 inline-flex rounded-full border border-orange/30 bg-orange/10 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[.15em] text-orange">{{ $record->cohort }} · Presented by The School House Consult</p>
            <h1 class="mt-6 max-w-[760px] text-[clamp(44px,6.5vw,78px)] font-extrabold leading-[.98] tracking-[-.055em]">{{ $record->title }}</h1>
            <p class="mt-6 max-w-[680px] text-[18px] leading-8 text-slate-600">A {{ strtolower($record->duration) }} {{ strtolower($record->delivery_mode) }} professional-development programme created for teachers who want to strengthen their practice with advanced teaching tools.</p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a class="inline-flex min-h-[52px] items-center justify-center rounded-xl bg-orange px-6 py-3 text-[13px] font-extrabold text-slate-950" href="#registration">Enrol Now <span class="ml-2" aria-hidden="true">↓</span></a>
                <span class="rounded-xl border border-slate-300 bg-white/75 px-5 py-3 text-[13px] font-extrabold text-slate-950">Investment · ₦{{ number_format($record->investment_amount) }}</span>
            </div>
            <div class="mt-8 grid max-w-2xl grid-cols-3 gap-3 max-[560px]:grid-cols-1">
                @foreach([[$record->duration, 'Programme length'], [$record->delivery_mode, 'Delivery'], [$record->session_schedule, 'Weekly sessions']] as [$value, $label])
                    <div class="rounded-xl border border-slate-200 bg-white/75 p-4"><p class="text-[13px] font-extrabold text-slate-950">{{ $value }}</p><p class="mt-1 text-[10px] uppercase tracking-wider text-slate-500">{{ $label }}</p></div>
                @endforeach
            </div>
        </div>
        <div class="relative mx-auto w-full max-w-[540px]">
            <div class="absolute -bottom-5 -right-5 h-full w-full rounded-3xl bg-teal/15"></div>
            <img class="relative aspect-[.86] w-full rounded-3xl border border-white object-cover object-top shadow-2xl" src="{{ asset($record->featured_image ?: 'images/adedamola-ogidan.jpeg') }}" alt="{{ $record->facilitator_name }}, {{ $record->facilitator_title }}" width="864" height="1080" fetchpriority="high">
            <div class="absolute bottom-5 left-5 right-5 rounded-2xl bg-slate-950/95 p-5 text-white shadow-xl"><p class="text-[10px] font-extrabold uppercase tracking-widest text-[#ffb47d]">Lead facilitator</p><p class="mt-2 text-[18px] font-extrabold">{{ $record->facilitator_name }}</p><p class="mt-1 text-[11px] text-slate-300">{{ $record->facilitator_title }}</p></div>
        </div>
    </div>
</section>

<nav class="sticky top-[76px] z-20 border-b border-slate-200 bg-white/95 py-3 backdrop-blur" aria-label="Academy page sections"><div class="mx-auto flex w-[calc(100%-48px)] max-w-7xl gap-2 overflow-x-auto max-[640px]:w-[calc(100%-32px)]">@foreach(['about-academy' => 'About', 'schedule' => 'Schedule', 'benefits' => 'What you receive', 'facilitator' => 'Facilitator', 'faq-academy' => 'FAQs', 'registration' => 'Registration'] as $anchor => $label)<a class="whitespace-nowrap rounded-full bg-slate-100 px-4 py-2 text-[11px] font-bold text-slate-700 transition hover:bg-orange hover:text-slate-950" href="#{{ $anchor }}">{{ $label }}</a>@endforeach</div></nav>

<section id="about-academy" class="scroll-mt-32 bg-white py-16 max-[640px]:py-12"><div class="mx-auto grid w-[calc(100%-48px)] max-w-7xl grid-cols-[.72fr_1.28fr] gap-14 max-[850px]:grid-cols-1 max-[640px]:w-[calc(100%-32px)]">
    <div><p class="text-[10px] font-extrabold uppercase tracking-widest text-orange">About the programme</p><h2 class="mt-3 text-[clamp(31px,4vw,48px)] font-extrabold leading-tight tracking-[-.045em] text-slate-950">Professional learning built around stronger teaching practice.</h2></div>
    <div><div class="program-rich-text text-[16px] leading-8 text-slate-600">{!! \App\Support\RichText::sanitize($record->description) !!}</div><div class="mt-7 rounded-2xl border border-teal/20 bg-emerald-50 p-6"><h3 class="text-[18px] font-extrabold text-slate-950">Who should participate?</h3><p class="mt-3 text-[14px] leading-7 text-slate-600">{{ $record->target_audience }}</p></div></div>
</div></section>

<section id="schedule" class="scroll-mt-32 bg-slate-950 py-16 text-white max-[640px]:py-12"><div class="mx-auto w-[calc(100%-48px)] max-w-7xl max-[640px]:w-[calc(100%-32px)]">
    <div class="max-w-3xl"><p class="text-[10px] font-extrabold uppercase tracking-widest text-[#ffb47d]">Duration & delivery</p><h2 class="mt-3 text-[clamp(31px,4vw,48px)] font-extrabold tracking-[-.045em]">Twelve focused weeks, delivered online.</h2></div>
    <div class="mt-9 grid grid-cols-4 gap-4 max-[900px]:grid-cols-2 max-[540px]:grid-cols-1">
        @foreach([['Duration', $record->duration, 'fa-calendar-days'], ['Delivery', $record->delivery_mode, 'fa-laptop'], ['Programme dates', $record->starts_on->format('l, j F').' – '.$record->ends_on->format('l, j F'), 'fa-calendar-check'], ['Sessions', $record->session_schedule, 'fa-clock']] as [$label, $value, $icon])
            <article class="rounded-2xl border border-white/10 bg-white/[.06] p-6"><span class="grid h-11 w-11 place-items-center rounded-xl bg-white/10 text-[#7bd7c4]"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span><p class="mt-5 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">{{ $label }}</p><p class="mt-2 text-[16px] font-extrabold leading-7">{{ $value }}</p></article>
        @endforeach
    </div>
    <div class="mt-6 rounded-2xl border border-orange/20 bg-orange/10 p-6"><p class="text-[10px] font-extrabold uppercase tracking-widest text-[#ffb47d]">Programme investment</p><p class="mt-2 text-[34px] font-extrabold">₦{{ number_format($record->investment_amount) }}</p></div>
</div></section>

<section id="benefits" class="scroll-mt-32 bg-[#fff7ed] py-16 max-[640px]:py-12"><div class="mx-auto w-[calc(100%-48px)] max-w-7xl max-[640px]:w-[calc(100%-32px)]">
    <div class="grid grid-cols-[.7fr_1.3fr] gap-14 max-[850px]:grid-cols-1"><div><p class="text-[10px] font-extrabold uppercase tracking-widest text-orange">What participants receive</p><h2 class="mt-3 text-[clamp(31px,4vw,48px)] font-extrabold leading-tight tracking-[-.045em] text-slate-950">Practical resources for the work beyond the programme.</h2></div><div class="grid grid-cols-3 gap-4 max-[700px]:grid-cols-1">@foreach([['Certificate of completion', 'fa-certificate'], ['Updated, advanced teaching tools', 'fa-toolbox'], ["The Spark Teacher's Manual", 'fa-book-open']] as [$benefit, $icon])<article class="rounded-2xl border border-orange-200 bg-white p-6"><span class="grid h-11 w-11 place-items-center rounded-xl bg-orange-100 text-orange-700"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span><h3 class="mt-5 text-[17px] font-extrabold leading-7 text-slate-950">{{ $benefit }}</h3></article>@endforeach</div></div>
    <div class="mt-10 text-center"><a class="inline-flex min-h-[52px] items-center justify-center rounded-xl bg-navy px-7 py-3 text-[13px] font-extrabold text-white" href="#registration">Enrol Now <span class="ml-2" aria-hidden="true">↓</span></a></div>
</div></section>

<section id="facilitator" class="scroll-mt-32 bg-white py-16 max-[640px]:py-12"><div class="mx-auto grid w-[calc(100%-48px)] max-w-7xl grid-cols-[.6fr_1.4fr] items-center gap-14 max-[800px]:grid-cols-1 max-[640px]:w-[calc(100%-32px)]">
    <img class="aspect-[.9] w-full max-w-[430px] rounded-3xl bg-slate-100 object-cover object-top" src="{{ asset($record->featured_image ?: 'images/adedamola-ogidan.jpeg') }}" alt="{{ $record->facilitator_name }}" width="864" height="1080" loading="lazy">
    <div><p class="text-[10px] font-extrabold uppercase tracking-widest text-orange">Facilitator profile</p><h2 class="mt-3 text-[clamp(34px,4vw,52px)] font-extrabold tracking-[-.045em] text-slate-950">{{ $record->facilitator_name }}</h2><p class="mt-2 text-[13px] font-extrabold text-teal">{{ $record->facilitator_title }}</p><p class="mt-6 max-w-2xl text-[16px] leading-8 text-slate-600">{{ $record->facilitator_name }} leads {{ $record->title }} as Principal Consultant and Lead Facilitator for The School House Consult.</p></div>
</div></section>

<section id="faq-academy" class="scroll-mt-32 bg-slate-100 py-16 max-[640px]:py-12"><div class="mx-auto grid w-[calc(100%-48px)] max-w-7xl grid-cols-[.65fr_1.35fr] gap-14 max-[850px]:grid-cols-1 max-[640px]:w-[calc(100%-32px)]"><div><p class="text-[10px] font-extrabold uppercase tracking-widest text-orange">Frequently asked questions</p><h2 class="mt-3 text-[clamp(31px,4vw,46px)] font-extrabold leading-tight tracking-[-.045em] text-slate-950">Clear details before you apply.</h2></div><div class="space-y-3">@foreach($programFaqs as $faq)<details class="group rounded-2xl border border-slate-200 bg-white p-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-[15px] font-extrabold text-slate-950 [&::-webkit-details-marker]:hidden">{{ $faq->question }}<i class="fa-solid fa-plus text-[11px] text-teal transition group-open:rotate-45" aria-hidden="true"></i></summary><p class="mt-4 border-t border-slate-100 pt-4 text-[13px] leading-7 text-slate-600">{{ $faq->answer }}</p></details>@endforeach</div></div></section>

<section id="registration" class="scroll-mt-28 bg-white py-16 max-[640px]:py-12"><div class="mx-auto grid w-[calc(100%-48px)] max-w-7xl grid-cols-[.7fr_1.3fr] items-start gap-12 max-[900px]:grid-cols-1 max-[640px]:w-[calc(100%-32px)]">
    <div class="sticky top-32 max-[900px]:static"><p class="text-[10px] font-extrabold uppercase tracking-widest text-orange">Registration form</p><h2 class="mt-3 text-[clamp(32px,4vw,48px)] font-extrabold leading-tight tracking-[-.045em] text-slate-950">Apply for {{ $record->cohort }}.</h2><p class="mt-5 text-[14px] leading-7 text-slate-600">Your information will be used only to process this application and contact you about the programme. Please do not include sensitive identity documents or passwords.</p><div class="mt-6 rounded-2xl bg-slate-950 p-6 text-white"><p class="text-[10px] font-extrabold uppercase tracking-widest text-[#ffb47d]">At a glance</p><p class="mt-3 text-[24px] font-extrabold">₦{{ number_format($record->investment_amount) }}</p><p class="mt-2 text-[12px] leading-6 text-slate-300">{{ $record->duration }} · {{ $record->delivery_mode }} · {{ $record->session_schedule }}</p></div></div>
    <livewire:program-registration-form :program-id="$record->getKey()" :key="'registration-'.$record->getKey()" />
</div></section>

<section class="bg-navy py-12 text-white"><div class="mx-auto flex w-[calc(100%-48px)] max-w-7xl items-center justify-between gap-8 max-[700px]:block max-[640px]:w-[calc(100%-32px)]"><div><p class="text-[10px] font-extrabold uppercase tracking-widest text-[#ffb47d]">Ready to take the next step?</p><h2 class="mt-3 text-[clamp(28px,4vw,42px)] font-extrabold tracking-[-.04em]">Apply for The Spark Teacher Academy.</h2></div><a class="inline-flex min-h-[52px] items-center justify-center rounded-xl bg-orange px-7 py-3 text-[13px] font-extrabold text-slate-950 max-[700px]:mt-6" href="#registration">Enrol Now <span class="ml-2" aria-hidden="true">↑</span></a></div></section>
