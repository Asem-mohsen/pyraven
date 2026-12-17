{{-- Product hero artwork, built from the product's own data: cover screenshot (or logo) in orbit, brand card and one real spec. Expects: $project --}}
@php
    use App\Models\Project;
    $cover = $project->getFirstMedia(Project::COVER);
    $logo = $project->getFirstMedia(Project::LOGO);
    $host = $project->localizedUrl() ? preg_replace('/^www\./', '', parse_url($project->localizedUrl(), PHP_URL_HOST)) : null;
    $specs = collect($project->specifications ?? []);
    $spec = $specs->first(fn ($s) => ($s['key']['en'] ?? '') === 'Languages') ?? $specs->first();
@endphp
<div class="page-art page-art--product {{ $cover ? 'has-shot' : 'has-logo' }}" aria-hidden="true">
    <div class="orbit orbit--sm"></div>
    @if ($cover)
        <div class="panel art-shot">
            <div class="panel-top">
                <div class="lights"><i></i><i></i><i></i></div>
                @if ($host)<span dir="ltr">{{ $host }}</span>@endif
            </div>
            <img src="{{ Project::imageUrl($cover, 'thumb') }}" alt="" decoding="async">
        </div>
    @elseif ($logo)
        <img class="art-logo" src="{{ $logo->getUrl() }}" alt="" decoding="async">
    @else
        <div class="art-mark"></div>
    @endif

    <div class="panel panel--float art-card art-card--brand">
        @if ($logo && $cover)<img src="{{ $logo->getUrl() }}" alt="">@endif
        <div>
            @if ($project->t('category'))<small>{{ $project->t('category') }}</small>@endif
            <b>{{ $project->t('name') }}</b>
        </div>
    </div>
    @if ($spec && tr($spec['value'] ?? null) !== '')
        <div class="panel panel--float art-card art-card--spec">
            <small>{{ tr($spec['key'] ?? null) }}</small>
            <b>{{ tr($spec['value']) }}</b>
        </div>
    @endif
</div>
