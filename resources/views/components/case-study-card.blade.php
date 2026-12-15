@props(['caseStudy'])<article class="group overflow-hidden rounded-[24px] border border-[#e7ded1] bg-white/80 shadow-[0_10px_30px_rgba(11,42,91,.05)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_45px_rgba(11,42,91,.12)]">
@if($caseStudy->featured_image)<img class="aspect-[1.6] w-full object-cover" src="{{ asset($caseStudy->featured_image) }}" alt="" width="640" height="400" loading="lazy">
@endif<div class="p-7">
<p class="mb-3 flex items-center gap-2 text-[12px] font-bold uppercase tracking-[.17em] text-teal"><i class="fa-solid fa-chart-line text-orange" aria-hidden="true"></i>Case study</p>
<h3 class="mb-[15px] font-display text-[25px] font-semibold leading-[1.1] tracking-[-.02em] text-navy">{{ $caseStudy->title }}</h3>
<p class="text-[14px] text-muted">{{ $caseStudy->summary }}</p>
<a class="mt-[15px] inline-flex items-center gap-[22px] py-2 text-[13px] font-bold text-navy hover:text-orange" href="{{ route('case-studies.show', $caseStudy) }}">Read case study <i class="fa-solid fa-arrow-up-right-from-square text-[11px]" aria-hidden="true"></i>
</a>
</div>
</article>
