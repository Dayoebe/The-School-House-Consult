@foreach(['about' => 'About us', 'services.index' => 'Our expertise'] as $route => $label)
    <a class="relative py-3 text-[13px] font-semibold text-slate-700 transition hover:text-navy after:absolute after:inset-x-0 after:bottom-1 after:h-px after:origin-left after:scale-x-0 after:bg-orange after:transition-transform hover:after:scale-x-100 aria-[current=page]:text-navy aria-[current=page]:after:scale-x-100" href="{{ route($route) }}" @if(request()->routeIs(explode('.', $route)[0].'*')) aria-current="page" @endif>{{ $label }}</a>
@endforeach

<details class="group relative">
    <summary class="flex cursor-pointer list-none items-center gap-1.5 py-3 text-[13px] font-semibold text-slate-700 transition hover:text-navy [&::-webkit-details-marker]:hidden">
        Programmes <i class="fa-solid fa-chevron-down text-[12px] text-orange transition group-open:rotate-180" aria-hidden="true"></i>
    </summary>
    <div class="absolute left-1/2 top-[calc(100%+14px)] z-50 w-72 -translate-x-1/2 border border-line bg-white p-2 shadow-[0_18px_50px_rgba(20,45,58,.16)]">
        <a class="block border-b border-line px-4 py-3.5 hover:bg-cream" href="{{ route('programs.index') }}"><span class="block text-[13px] font-bold text-navy">All programmes</span><span class="mt-1 block text-[12px] leading-5 text-muted">Professional learning and current opportunities</span></a>
        @if($navigationSparkTeacherAcademy)
            <a class="block border-b border-line px-4 py-3.5 hover:bg-cream" href="{{ $navigationSparkTeacherAcademy->publicUrl() }}"><span class="block text-[13px] font-bold text-navy">The Spark Teacher Academy</span><span class="mt-1 block text-[12px] leading-5 text-muted">Teacher professional development</span></a>
        @endif
        <a class="block px-4 py-3.5 hover:bg-cream" href="{{ route('summer-spark') }}"><span class="block text-[13px] font-bold text-navy">My Summer Spark</span><span class="mt-1 block text-[12px] leading-5 text-muted">Activity books for ages 2–15</span></a>
    </div>
</details>

@foreach(['team' => 'Our people', 'resources.index' => 'Insights'] as $route => $label)
    <a class="relative py-3 text-[13px] font-semibold text-slate-700 transition hover:text-navy after:absolute after:inset-x-0 after:bottom-1 after:h-px after:origin-left after:scale-x-0 after:bg-orange after:transition-transform hover:after:scale-x-100 aria-[current=page]:text-navy aria-[current=page]:after:scale-x-100" href="{{ route($route) }}" @if(request()->routeIs(explode('.', $route)[0].'*')) aria-current="page" @endif>{{ $label }}</a>
@endforeach

@auth @if(auth()->user()->isAdmin())<a class="py-3 text-[13px] font-semibold text-teal" href="{{ route('admin.dashboard') }}">Dashboard</a>@endif @endauth
