@foreach(['home' => 'Home', 'about' => 'About us', 'services.index' => 'Our expertise'] as $route => $label)
    <a class="group flex items-center justify-between border-b border-line py-3.5 text-[15px] font-semibold text-navy" href="{{ route($route) }}" @if(request()->routeIs(explode('.', $route)[0].'*')) aria-current="page" @endif><span>{{ $label }}</span><span class="text-orange" aria-hidden="true">→</span></a>
@endforeach

<div class="border-b border-line py-4">
    <p class="text-[12px] font-bold uppercase tracking-[.14em] text-orange">Programmes</p>
    <div class="mt-2 border-l-2 border-orange pl-4">
        <a class="block py-2 text-[14px] font-semibold text-navy" href="{{ route('programs.index') }}">All programmes</a>
        @if($navigationSparkTeacherAcademy)<a class="block py-2 text-[14px] font-semibold text-navy" href="{{ $navigationSparkTeacherAcademy->publicUrl() }}">The Spark Teacher Academy</a>@endif
        <a class="block py-2 text-[14px] font-semibold text-navy" href="{{ route('summer-spark') }}">My Summer Spark</a>
    </div>
</div>

@foreach(['team' => 'Our people', 'resources.index' => 'Insights', 'case-studies.index' => 'Case studies', 'faq' => 'FAQs', 'contact' => 'Contact'] as $route => $label)
    <a class="group flex items-center justify-between border-b border-line py-3.5 text-[15px] font-semibold text-navy" href="{{ route($route) }}" @if(request()->routeIs(explode('.', $route)[0].'*')) aria-current="page" @endif><span>{{ $label }}</span><span class="text-orange" aria-hidden="true">→</span></a>
@endforeach
