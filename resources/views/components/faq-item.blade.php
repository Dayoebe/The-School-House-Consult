@props(['faq'])
<details class="group border-b border-line first:border-t">
    <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-6 font-display text-[18px] font-semibold text-navy [&::-webkit-details-marker]:hidden">{{ $faq->question }}<span class="text-2xl font-normal text-orange transition group-open:rotate-45" aria-hidden="true">+</span></summary>
    <p class="max-w-3xl pb-7 pr-10 text-[15px] leading-7 text-muted">{{ $faq->answer }}</p>
</details>
