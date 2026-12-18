{{-- Decorative: the three services as a stack, with the working process floating beside it. --}}
@php($steps = __('site.process.steps'))
<div class="page-art page-art--services" aria-hidden="true">
    <div class="orbit orbit--sm"></div>
    <div class="panel art-compose art-stack">
        <div class="panel-top">
            <div class="lights"><i></i><i></i><i></i></div>
            <span>{{ __('site.services_page.eyebrow') }}</span>
        </div>
        @foreach (config('site.services') as $slug)
            <div class="stack-row">
                <span class="stack-num">{{ sprintf('%02d', $loop->iteration) }}</span>
                <b>{{ __("site.services.$slug.title") }}</b>
                <small>{{ __("site.services.$slug.verb") }}</small>
            </div>
        @endforeach
    </div>
    <div class="panel panel--float art-card art-card--process">
        <small>{{ __('site.services_page.how_we_work') }}</small>
        <div class="art-steps">
            @foreach ($steps as [$step])
                <span>{{ $step }}</span>
            @endforeach
        </div>
    </div>
    <div class="art-pill art-pill--services"><i class="art-check"></i>{{ __('site.services_page.art_pill') }}</div>
</div>
