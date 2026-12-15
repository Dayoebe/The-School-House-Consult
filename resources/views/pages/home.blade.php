@php
    $serviceGroups = collect(config('site.service_groups'));
    $leader = $team->first();
@endphp

<section id="top" class="public-hero">
    <div class="site-container grid min-h-[690px] grid-cols-[1.08fr_.92fr] items-center gap-16 py-20 max-[900px]:grid-cols-1 max-[640px]:min-h-0 max-[640px]:py-14">
        <div>
            <p class="eyebrow text-[#d7b17c]">Strategic education consultancy</p>
            <h1 class="display-title mt-6 max-w-4xl text-white">Stronger institutions shape better education.</h1>
            <p class="mt-7 max-w-2xl text-[18px] leading-8 text-slate-300">The School House Consult helps school owners, boards, leaders and education stakeholders turn important priorities into clear strategy, stronger practice and sustainable progress.</p>
            <div class="mt-9 flex flex-wrap gap-3"><a class="button-primary" href="{{ route('contact') }}#consultation">Request a consultation →</a><a class="button-secondary border-white/30 text-white hover:bg-white/10" href="{{ route('services.index') }}">Explore our expertise</a></div>
            <p class="mt-10 border-l border-orange pl-4 text-[13px] italic text-slate-300">{{ config('site.tagline') }}</p>
        </div>
        <div class="relative max-[900px]:mx-auto max-[900px]:max-w-2xl">
            <img class="aspect-[1.08] w-full object-cover" src="{{ asset('images/illustrations/education-collaboration-1536.webp') }}" alt="Education professionals collaborating around a table" width="1536" height="1536" fetchpriority="high">
            <div class="hero-mission-card absolute -bottom-7 -left-7 max-w-xs border-l-4 border-orange bg-white p-6 shadow-xl max-[520px]:left-4"><p class="eyebrow">Our mission</p><p class="mt-2 text-[15px] font-semibold leading-7">{{ config('site.mission') }}</p></div>
        </div>
    </div>
</section>

<section class="section-shell overflow-hidden bg-white">
    <div class="site-container grid grid-cols-[.78fr_1.22fr] items-start gap-16 max-[850px]:grid-cols-1 max-[850px]:gap-10">
        <div class="relative border-t border-orange/60 pt-7">
            <p class="eyebrow flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-full bg-orange/10 text-orange"><i class="fa-solid fa-compass" aria-hidden="true"></i></span>Why we exist</p>
            <h2 class="font-editorial mt-5 max-w-[560px] text-[clamp(44px,5vw,66px)] font-semibold leading-[.96] tracking-[-.035em] text-navy">Educational excellence is built <em class="font-medium text-orange">deliberately.</em></h2>
        </div>
        <div class="relative border-l border-line pl-12 max-[850px]:border-l-0 max-[850px]:border-t max-[850px]:pl-0 max-[850px]:pt-10">
            <span class="mb-5 grid h-11 w-11 place-items-center rounded-full bg-orange/10 text-lg text-orange" aria-hidden="true"><i class="fa-solid fa-quote-left"></i></span>
            <p class="font-editorial relative text-[clamp(28px,3vw,39px)] font-semibold italic leading-[1.2] tracking-[-.018em] text-navy">We partner with institutions ready to examine what they do, clarify where they are going and strengthen how they get there.</p>
            <div class="mt-7 flex max-w-3xl items-start gap-4"><span class="mt-1 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-navy/5 text-[13px] text-navy" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span><p class="text-[15px] leading-8 text-muted">Our work begins with context: the institution, the people it serves and the priorities that matter most. We bring structure to complex questions and help leadership teams move towards practical, reviewable action.</p></div>
            <a class="mt-8 inline-flex items-center gap-3 border-b border-orange pb-2 text-[13px] font-bold text-navy transition hover:text-orange" href="{{ route('about') }}">Learn about our approach <i class="fa-solid fa-arrow-right-long text-[11px]" aria-hidden="true"></i></a>
        </div>
    </div>
</section>

<section class="section-shell bg-cream">
    <div class="site-container">
        <div class="flex items-end justify-between gap-10 max-[720px]:block"><div><p class="eyebrow flex items-center gap-3"><span class="icon-disc"><i class="fa-solid fa-compass-drafting" aria-hidden="true"></i></span>Our expertise</p><h2 class="section-title mt-4 max-w-3xl">Connected support for the whole institution.</h2></div><a class="button-secondary gap-2 border-navy text-navy hover:bg-navy hover:text-white max-[720px]:mt-6" href="{{ route('services.index') }}">View {{ $services->count() }} {{ Str::plural('service', $services->count()) }} <i class="fa-solid fa-arrow-right-long text-[11px]" aria-hidden="true"></i></a></div>
        <div class="mt-12 grid grid-cols-4 border-l border-t border-line max-[960px]:grid-cols-2 max-[560px]:grid-cols-1">
            @foreach($serviceGroups as $title => $group)
                @php($groupIcon = match($loop->iteration) { 1 => 'fa-building-columns', 2 => 'fa-book-open', 3 => 'fa-people-roof', default => 'fa-people-group' })
                <article class="group border-b border-r border-line bg-white p-7"><div class="flex items-center justify-between"><span class="icon-disc"><i class="fa-solid {{ $groupIcon }}" aria-hidden="true"></i></span><p class="text-[12px] font-bold text-orange">0{{ $loop->iteration }}</p></div><h3 class="mt-7 font-display text-[25px] font-semibold leading-tight text-navy">{{ $title }}</h3><p class="mt-4 text-[14px] leading-7 text-muted">{{ $group['introduction'] }}</p><a class="mt-7 inline-flex items-center gap-2 text-[13px] font-bold text-navy group-hover:text-orange" href="{{ route('services.index') }}#pillar-{{ $loop->iteration }}">Explore this area <i class="fa-solid fa-arrow-right-long text-[11px]" aria-hidden="true"></i></a></article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-shell bg-navy text-white">
    <div class="site-container grid grid-cols-[.7fr_1.3fr] gap-16 max-[850px]:grid-cols-1">
        <div><p class="eyebrow flex items-center gap-3 text-[#d7b17c]"><span class="grid h-9 w-9 place-items-center rounded-full bg-white/10"><i class="fa-solid fa-route" aria-hidden="true"></i></span>How we work</p><h2 class="mt-4 font-display text-[clamp(32px,4vw,52px)] font-semibold leading-[1.08] tracking-[-.04em]">A thoughtful pathway from question to action.</h2><p class="mt-5 text-[14px] leading-7 text-slate-300">Each engagement is shaped around your context, not a generic template.</p></div>
        <ol class="grid grid-cols-2 gap-px bg-white/15 max-[600px]:grid-cols-1">@foreach([['Listen and understand','We examine the institution, its priorities and the perspectives of key stakeholders.','fa-ear-listen'],['Build shared clarity','We distinguish immediate symptoms from the strategic questions requiring attention.','fa-people-arrows'],['Design the pathway','We connect priorities to appropriate planning, professional learning and action.','fa-route'],['Support progress','We encourage reflection, review and learning as the institution moves forward.','fa-chart-line']] as [$title,$copy,$stepIcon])<li class="bg-navy p-7"><div class="flex items-center justify-between"><span class="grid h-9 w-9 place-items-center rounded-full bg-white/10 text-[#d7b17c]"><i class="fa-solid {{ $stepIcon }}" aria-hidden="true"></i></span><span class="text-[12px] font-bold text-[#d7b17c]">0{{ $loop->iteration }}</span></div><h3 class="mt-4 font-display text-[23px] font-semibold">{{ $title }}</h3><p class="mt-3 text-[13px] leading-6 text-slate-300">{{ $copy }}</p></li>@endforeach</ol>
    </div>
</section>

<section class="section-shell bg-white">
    <div class="site-container grid grid-cols-[.9fr_1.1fr] items-center gap-16 max-[850px]:grid-cols-1">
        <div class="grid grid-cols-2 gap-4"><img class="mt-10 aspect-[4/5] w-full object-cover" src="{{ asset('image/WhatsApp Image 2026-09-17 at 12.52.39.jpeg') }}" alt="My Summer Spark activity book cover" width="1024" height="1280" loading="lazy"><img class="aspect-[4/5] w-full object-cover" src="{{ asset(config('site.summer_spark.age_groups.4.image')) }}" alt="My Summer Spark activity book for an older age group" width="1024" height="1280" loading="lazy"></div>
        <div><p class="eyebrow flex items-center gap-3"><span class="icon-disc"><i class="fa-solid fa-sun" aria-hidden="true"></i></span>Featured initiative · Ages 2–15</p><h2 class="section-title mt-4">Curiosity has a place in every summer.</h2><p class="mt-6 text-[15px] leading-8 text-muted">My Summer Spark is an age-appropriate activity-book series spanning early learning, literacy, numeracy, world discovery and practical life skills.</p><div class="mt-8 flex flex-wrap gap-3"><a class="button-primary gap-2" href="{{ route('summer-spark') }}">Explore the series <i class="fa-solid fa-arrow-right-long text-[11px]" aria-hidden="true"></i></a><a class="button-secondary gap-2 border-navy text-navy" href="{{ route('contact') }}"><i class="fa-regular fa-comment-dots" aria-hidden="true"></i>Ask about availability</a></div></div>
    </div>
</section>

@if($sparkTeacherAcademy)
<section class="section-shell bg-cream">
    <div class="site-container grid grid-cols-[1.15fr_.85fr] items-stretch overflow-hidden bg-navy text-white max-[820px]:grid-cols-1">
        <div class="flex min-h-[420px] flex-col justify-center p-10 max-[640px]:min-h-0 max-[640px]:p-7"><p class="eyebrow text-[#d7b17c]">Professional learning · {{ $sparkTeacherAcademy->cohort }}</p><h2 class="mt-5 max-w-2xl font-display text-[clamp(36px,4.5vw,54px)] font-semibold leading-[1.05] tracking-[-.03em]">{{ $sparkTeacherAcademy->title }}</h2><p class="mt-5 max-w-2xl text-[16px] leading-8 text-slate-300">A focused professional-development programme for teachers who want to strengthen their practice with advanced teaching tools.</p><dl class="mt-7 grid grid-cols-3 border-l border-t border-white/15 max-[540px]:grid-cols-1">@foreach([['Duration', $sparkTeacherAcademy->duration], ['Delivery', $sparkTeacherAcademy->delivery_mode], ['Sessions', $sparkTeacherAcademy->session_schedule]] as [$label, $value])<div class="border-b border-r border-white/15 p-4"><dt class="text-[12px] font-bold uppercase tracking-wider text-[#d7b17c]">{{ $label }}</dt><dd class="mt-2 text-[13px] font-semibold text-white">{{ $value }}</dd></div>@endforeach</dl><div class="mt-7 flex flex-wrap items-center gap-5"><a class="button-primary" href="{{ $sparkTeacherAcademy->publicUrl() }}">View programme & enrol →</a><span class="text-[15px] font-semibold">₦{{ number_format($sparkTeacherAcademy->investment_amount) }}</span></div></div>
        <a class="flex min-h-[420px] items-center justify-center border-l border-white/10 bg-white/[.04] p-7 max-[820px]:min-h-0 max-[820px]:border-l-0 max-[820px]:border-t" href="{{ $sparkTeacherAcademy->publicUrl() }}" aria-label="View {{ $sparkTeacherAcademy->title }}"><img class="h-[360px] w-full max-w-[300px] object-cover object-top max-[640px]:h-auto max-[640px]:aspect-[.86]" src="{{ asset($sparkTeacherAcademy->featured_image ?: 'images/adedamola-ogidan.jpeg') }}" alt="{{ $sparkTeacherAcademy->facilitator_name }}, facilitator for {{ $sparkTeacherAcademy->title }}" width="864" height="1080" loading="lazy"></a>
    </div>
</section>
@endif

@if($leader)
<section class="section-shell bg-white">
    <div class="site-container grid grid-cols-[.62fr_1.38fr] items-center gap-16 max-[800px]:grid-cols-1">
        <img class="aspect-[.86] w-full max-w-[440px] object-cover object-top" src="{{ asset($leader->photograph) }}" alt="{{ $leader->name }}, {{ $leader->role }}" width="864" height="1080" loading="lazy">
        <div><p class="eyebrow">Consulting leadership</p><h2 class="section-title mt-4">{{ $leader->name }}</h2><p class="mt-2 text-[14px] font-semibold text-teal">{{ $leader->role }}</p><p class="mt-6 max-w-3xl whitespace-pre-line text-[15px] leading-8 text-muted">{{ $leader->biography }}</p><a class="mt-7 inline-flex border-b border-orange pb-1 text-[13px] font-bold text-navy" href="{{ route('team') }}">Meet our leadership →</a></div>
    </div>
</section>
@endif

@if($articles->isNotEmpty())
<section class="section-shell bg-cream"><div class="site-container"><div class="flex items-end justify-between gap-8 max-[650px]:block"><div><p class="eyebrow">Latest insights</p><h2 class="section-title mt-4">Ideas for people shaping education.</h2></div><a class="text-[13px] font-bold text-navy max-[650px]:mt-5 max-[650px]:inline-flex" href="{{ route('resources.index') }}">Browse all insights →</a></div><div class="mt-10 grid grid-cols-3 gap-6 max-[900px]:grid-cols-2 max-[640px]:grid-cols-1">@foreach($articles as $article)<x-article-card :article="$article" />@endforeach</div></div></section>
@endif

<x-cta />
