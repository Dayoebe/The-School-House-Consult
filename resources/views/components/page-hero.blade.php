@props(['eyebrow', 'title', 'text'])
<section id="top" class="public-hero py-20 max-[640px]:py-14">
    <div class="site-container">
        <p class="eyebrow text-[#d7b17c]">{{ $eyebrow }}</p>
        <h1 class="display-title mt-5 max-w-5xl text-white">{{ $title }}</h1>
        <p class="mt-6 max-w-3xl text-[17px] leading-8 text-slate-300 max-[640px]:text-[15px]">{{ $text }}</p>
    </div>
</section>
