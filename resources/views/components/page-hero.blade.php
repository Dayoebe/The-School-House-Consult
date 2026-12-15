@props(['eyebrow', 'title', 'text', 'icon' => null])
@php
    $heroIcon = $icon ?: match (true) {
        str_contains(strtolower($eyebrow), 'people'), str_contains(strtolower($eyebrow), 'team') => 'fa-people-group',
        str_contains(strtolower($eyebrow), 'program'), str_contains(strtolower($eyebrow), 'learning') => 'fa-graduation-cap',
        str_contains(strtolower($eyebrow), 'resource'), str_contains(strtolower($eyebrow), 'insight') => 'fa-lightbulb',
        str_contains(strtolower($eyebrow), 'case') => 'fa-chart-line',
        str_contains(strtolower($eyebrow), 'question'), str_contains(strtolower($eyebrow), 'faq') => 'fa-circle-question',
        str_contains(strtolower($eyebrow), 'contact') => 'fa-comments',
        default => 'fa-compass',
    };
@endphp
<section id="top" class="public-hero py-20 max-[640px]:py-14">
    <div class="site-container">
        <p class="eyebrow flex items-center gap-3 text-[#d7b17c]"><span class="grid h-9 w-9 place-items-center rounded-full bg-white/10"><i class="fa-solid {{ $heroIcon }}" aria-hidden="true"></i></span>{{ $eyebrow }}</p>
        <h1 class="display-title mt-5 max-w-5xl text-white">{{ $title }}</h1>
        <p class="mt-6 max-w-3xl text-[17px] leading-8 text-slate-300 max-[640px]:text-[15px]">{{ $text }}</p>
    </div>
</section>
