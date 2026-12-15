<x-page-hero eyebrow="Case study" :title="$record->title" :text="$record->summary" />
<section class="section-shell bg-white"><article class="site-container max-w-4xl break-words text-[15px] leading-8 text-muted [&_h2]:mb-5 [&_h2]:mt-10 [&_h2]:font-display [&_h2]:text-[30px] [&_h2]:font-semibold [&_h2]:text-navy [&_h2:first-of-type]:mt-0"><a class="mb-6 inline-flex border-b border-orange pb-1 text-[13px] font-bold text-navy" href="{{ route('case-studies.index') }}">← All case studies</a>
@if($record->client_name)<p class="mb-5 text-[12px] font-bold uppercase tracking-[.17em] text-orange">{{ $record->client_name }}</p>
@endif @if($record->featured_image)<img class="mb-12 max-h-[600px] w-full object-cover" src="{{ asset($record->featured_image) }}" alt="{{ $record->title }}">
@endif @foreach(['challenge'=>'The challenge', 'approach'=>'Our approach', 'outcome'=>'The outcome'] as $field=>$heading)<h2>{{ $heading }}</h2><div class="whitespace-pre-line">{{ $record->$field }}</div>
@endforeach</article>
</section>
<x-cta />
