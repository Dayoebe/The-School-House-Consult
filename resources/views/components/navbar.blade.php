<header class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur-xl">
    <div class="site-container flex min-h-[88px] items-center justify-between gap-8 max-[767px]:min-h-[74px] max-[350px]:gap-2">
        <x-brand />
        <nav id="main-navigation" class="flex items-center gap-6 max-[1279px]:hidden" aria-label="Main navigation">
            <x-desktop-navigation />
            <a href="{{ route('contact') }}" class="text-[12px] font-semibold text-slate-700 hover:text-navy">Contact</a>
            <a href="{{ route('contact') }}#consultation" class="button-primary">Request a consultation</a>
        </nav>
        <div class="flex items-center gap-2 min-[1280px]:hidden">
            <a class="grid h-11 w-11 place-items-center border border-line text-navy" href="{{ config('site.whatsapp') }}" aria-label="Contact us on WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
            <button class="grid h-11 w-11 place-items-center border border-line text-navy" type="button" data-open-menu aria-haspopup="dialog" aria-expanded="false" aria-controls="mobile-menu"><x-icon name="menu" /><span class="sr-only">Open navigation menu</span></button>
        </div>
    </div>
</header>
<dialog id="mobile-menu" class="m-auto max-h-[calc(100dvh-24px)] w-[min(520px,calc(100%-24px))] overflow-y-auto bg-white p-7 text-ink shadow-2xl backdrop:bg-[#142d3a]/75 max-[767px]:mb-0 max-[767px]:w-full max-[767px]:max-w-none" aria-labelledby="menu-title">
    <div class="mb-5 flex items-center justify-between border-b border-line pb-5">
        <div><p class="eyebrow">The School House Consult</p><h2 id="menu-title" class="mt-1 font-display text-3xl font-semibold text-navy">Explore</h2></div>
        <button type="button" class="grid h-11 w-11 place-items-center border border-line text-navy" data-close-menu aria-label="Close navigation menu"><x-icon name="close" /></button>
    </div>
    <nav aria-label="All pages"><x-navigation-links /></nav>
    <a class="button-primary mt-6 w-full" href="{{ route('contact') }}#consultation">Request a consultation</a>
    <div class="mt-6 flex flex-wrap gap-5 border-t border-line pt-5 text-[13px] text-navy">
        @php($primaryPhone = collect(config('site.phones'))->first())
        <a href="tel:{{ $primaryPhone }}">Call us</a><a href="{{ config('site.whatsapp') }}">WhatsApp</a>
        @auth @if(auth()->user()->isAdmin())<a class="font-semibold" href="{{ route('admin.dashboard') }}">Dashboard</a>@endif<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form>@else<a href="{{ route('login', ['redirect' => url()->current()]) }}">Log in</a>@endauth
    </div>
</dialog>
<noscript><div class="site-container flex flex-wrap gap-5 py-4 text-[14px]"><a href="{{ route('services.index') }}">Services</a><a href="{{ route('about') }}">About</a><a href="{{ route('team') }}">Team</a><a href="{{ route('resources.index') }}">Insights</a><a href="{{ route('contact') }}">Contact</a></div></noscript>
