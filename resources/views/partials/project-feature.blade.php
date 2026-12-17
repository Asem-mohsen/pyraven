{{-- Product card. Expects: $project; optional $detailLink (default true), $headingTag (default h3) --}}
@php
    use App\Models\Project;
    $name = $project->t('name');
    $url = $project->localizedUrl();
    $cover = $project->getFirstMedia(Project::COVER);
    $logo = $project->getFirstMedia(Project::LOGO);
    $art = 'partials.project-art.'.$project->slug;
    $tag = $headingTag ?? 'h3';
@endphp
<div class="feature" data-reveal>
    <div class="feature-copy">
        <span class="pill">{{ $project->t('badge') ?: __('site.products_page.badge') }}@if ($project->t('category')) · {{ $project->t('category') }}@endif</span>
        <{{ $tag }} class="product-name">{{ $name }}<span class="accent">.</span></{{ $tag }}>
        <p>{{ $project->t('tagline') }}</p>
        @if ($project->t('tags'))
            <p class="feature-tags">{{ $project->t('tags') }}</p>
        @endif
        <div class="btn-row">
            @if ($detailLink ?? true)
                <a class="btn btn--secondary" href="{{ lroute('products.show', $project->slug) }}">{{ __('site.products_page.explore', ['name' => $name]) }} <x-arrow /></a>
            @endif
            @if ($url)
                <a class="btn btn--secondary" href="{{ $url }}" target="_blank" rel="noopener">{{ $project->t('url_label') ?: __('site.products_page.visit') }} <x-arrow /><span class="sr-only">{{ __('site.common.new_tab') }}</span></a>
            @endif
        </div>
    </div>
    <div class="feature-visual @if ($cover) feature-visual--shot @endif" @unless ($cover) aria-hidden="true" @endunless>
        @if ($cover)
            <img class="feature-shot" src="{{ Project::imageUrl($cover, 'thumb') }}" alt="{{ __('site.products_page.shot_alt', ['name' => $name, 'n' => 1]) }}" loading="lazy" decoding="async"
                 @if ($cover->getCustomProperty('width')) width="{{ $cover->getCustomProperty('width') }}" height="{{ $cover->getCustomProperty('height') }}" @endif>
        @elseif (view()->exists($art))
            @include($art)
        @elseif ($logo)
            <img class="feature-logo" src="{{ $logo->getUrl() }}" alt="" loading="lazy">
        @endif
    </div>
</div>
