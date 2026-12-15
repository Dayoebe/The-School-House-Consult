@props(['faq'])
<details class="group border-b border-line first:border-t">
    <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-6 font-display text-[21px] font-semibold text-navy [&::-webkit-details-marker]:hidden"><span class="flex items-start gap-3"><i class="fa-regular fa-circle-question mt-1 text-[15px] text-orange" aria-hidden="true"></i>{{ $faq->question }}</span><span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-orange/10 text-sm text-orange transition group-open:rotate-45" aria-hidden="true"><i class="fa-solid fa-plus"></i></span></summary>
    <p class="max-w-3xl pb-7 pr-10 text-[15px] leading-7 text-muted">{{ $faq->answer }}</p>
</details>
