{{-- Decorative: one service's building blocks as a checklist, with its deliverables floating beside it. Expects: $service, $number --}}
<div class="page-art page-art--service" aria-hidden="true">
    <div class="orbit orbit--sm"></div>
    <div class="panel art-compose art-stack">
        <div class="panel-top">
            <div class="lights"><i></i><i></i><i></i></div>
            <span>{{ $service['title'] }}</span>
        </div>
        @foreach (array_slice($service['blocks'], 0, 4) as [$block])
            <div class="stack-row stack-row--check">
                <i class="art-check"></i>
                <b>{{ $block }}</b>
            </div>
        @endforeach
    </div>
    <div class="panel panel--float art-card art-card--verb">
        <small>{{ $number }}</small>
        <b>{{ $service['verb'] }}</b>
    </div>
    <div class="panel panel--float art-card art-card--deliver">
        <small>{{ __('site.services_page.what_you_get') }}</small>
        @foreach (array_slice($service['deliverables'], 0, 2) as $item)
            <div class="art-row"><i class="art-dot @if ($loop->odd) @else art-dot--lilac @endif"></i><span>{{ $item }}</span></div>
        @endforeach
    </div>
</div>
