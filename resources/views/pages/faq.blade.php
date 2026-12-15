<x-page-hero eyebrow="Frequently asked questions" title="A little clarity before we connect." text="Find answers about our work and how to start a conversation." />
<section class="section-shell bg-white"><div class="site-container grid grid-cols-[1.5fr_.8fr] items-start gap-16 max-[900px]:grid-cols-1">
<div>
@forelse($faqs as $faq)<x-faq-item :faq="$faq" />
@empty<x-empty-state title="Have a question?" text="Contact our team for information about our services." />
@endforelse</div>
<aside class="sticky top-28 border-t-2 border-orange bg-cream p-8 max-[900px]:static"><h2 class="font-display text-[29px] font-semibold text-navy">Something else on your mind?</h2>
<p class="mt-4 text-[14px] leading-7 text-muted">Tell us what you would like to know about working with The School House Consult.</p>
<a class="button-primary mt-6" href="{{ route('contact') }}">Contact us →</a>
</aside>
</div>
</section>
