<div>
    @if($page === 'programs.show' && $slug === 'spark-teacher-academy')
        @include('pages.spark-teacher-academy')
    @else
        @include('pages.'.str_replace('.', '-', $page))
    @endif
</div>
