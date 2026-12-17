@php
    use App\Models\Project;
    $name = $project->t('name');
    $url = $project->localizedUrl();
    $category = $project->t('category');
    $specs = $project->localizedSpecs();
    $sections = $project->localizedSections();
    $description = $project->descriptionHtml();
    $cover = $project->getFirstMedia(Project::COVER);
    $gallery = $project->getMedia(Project::GALLERY);
    $whyParagraphs = array_values(array_filter(array_map('trim', preg_split("/\R{2,}/", $project->t('why_body')))));
    $metaTitle = $project->t('meta_title') ?: $name.($category ? " — $category" : '').' | '.__('site.brand');
    $metaDescription = $project->t('meta_description') ?: $project->t('tagline');
@endphp
@extends('layouts.site')

@section('title', $metaTitle)
@section('description', $metaDescription)

@if ($cover)
    @section('og_image', Project::imageUrl($cover))
@endif

@section('content')
    @include('partials.page-hero', [
        'crumbs' => [[__('site.nav.products'), lroute('products.index')], [$name, null]],
        'eyebrow' => ($project->t('badge') ?: __('site.products_page.badge')).($category ? ' · '.$category : ''),
        'title' => e($name).'<span class="accent">.</span>',
        'lead' => $project->t('tagline'),
        'art' => 'partials.art-product',
    ])

    <section class="section">
        <div class="container">
            @if ($specs)
                <dl class="facts" data-reveal>
                    @foreach ($specs as [$key, $value])
                        <div><dt>{{ $key }}</dt><dd>{{ $value }}</dd></div>
                    @endforeach
                </dl>
            @endif

            @if ($cover)
                <figure class="project-cover mt-36" data-reveal>
                    <img src="{{ Project::imageUrl($cover) }}" alt="{{ __('site.products_page.shot_alt', ['name' => $name, 'n' => 1]) }}" decoding="async"
                         @if ($cover->getCustomProperty('width')) width="{{ $cover->getCustomProperty('width') }}" height="{{ $cover->getCustomProperty('height') }}" @endif>
                </figure>
            @endif

            @if ($description)
                <div class="split mt-36">
                    <div class="sticky-col overview-head" data-reveal>
                        <p class="eyebrow">{{ __('site.products_page.overview') }}</p>
                        <h2 class="h2--sm">{{ __('site.products_page.overview_title', ['name' => $name]) }}</h2>
                        @if ($logo = $project->getFirstMedia(Project::LOGO))
                            <div class="overview-brand">
                                <img src="{{ $logo->getUrl() }}" alt="{{ $name }}" width="64" height="64" loading="lazy">
                                <div>
                                    <b>{{ $name }}</b>
                                    @if ($category)<span>{{ $category }}</span>@endif
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="prose" data-reveal style="--d:.1s">{!! $description !!}</div>
                </div>
            @endif

            @if ($sections)
                <div class="{{ count($sections) % 3 === 0 ? 'grid-3' : 'grid-2' }} mt-36">
                    @foreach ($sections as $section)
                        <article class="card" data-reveal style="--d: {{ $loop->index * 0.08 }}s">
                            @if ($section['label'])<span class="num">{{ $section['label'] }}</span>@endif
                            <h2 class="card-title">{{ $section['title'] }}</h2>
                            @if ($section['text'])<p>{{ $section['text'] }}</p>@endif
                            @if ($section['points'])
                                <ul class="check-list">
                                    @foreach ($section['points'] as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="btn-row mt-36" data-reveal>
                @if ($url)
                    <a class="btn btn--primary" href="{{ $url }}" target="_blank" rel="noopener">{{ $project->t('url_label') ?: __('site.products_page.visit') }} <x-arrow /><span class="sr-only">{{ __('site.common.new_tab') }}</span></a>
                @endif
                <a class="btn {{ $url ? 'btn--secondary' : 'btn--primary' }}" href="{{ lroute('contact', ['product' => $project->slug]) }}">{{ $project->t('cta_label') ?: __('site.products_page.similar') }} <x-arrow /></a>
            </div>
        </div>
    </section>

    @php($images = $gallery->filter(fn ($m) => str_starts_with($m->mime_type, 'image/') || str_starts_with($m->mime_type, 'video/')))
    @if ($images->isNotEmpty())
        <section class="section section--tight" aria-labelledby="gallery-title">
            <div class="container">
                <div class="section-head" data-reveal>
                    <div>
                        <p class="eyebrow">{{ __('site.products_page.gallery_eyebrow') }}</p>
                        <h2 id="gallery-title" class="h2--sm">{{ __('site.products_page.gallery_title') }}</h2>
                    </div>
                </div>
                <div class="gallery">
                    @foreach ($images as $media)
                        @php($portrait = $media->getCustomProperty('height', 0) > $media->getCustomProperty('width', 0))
                        <figure class="gallery-item {{ $portrait ? 'gallery-item--portrait' : '' }}" data-reveal style="--d: {{ ($loop->index % 2) * 0.08 }}s">
                            @if (str_starts_with($media->mime_type, 'video/'))
                                <video src="{{ $media->getUrl() }}" controls preload="metadata" playsinline></video>
                            @else
                                <a href="{{ Project::imageUrl($media) }}" target="_blank" rel="noopener">
                                    <img src="{{ Project::imageUrl($media, 'thumb') }}" alt="{{ __('site.products_page.shot_alt', ['name' => $name, 'n' => $loop->iteration + ($cover ? 1 : 0)]) }}" loading="lazy" decoding="async"
                                         @if ($media->getCustomProperty('width')) width="{{ $media->getCustomProperty('width') }}" height="{{ $media->getCustomProperty('height') }}" @endif>
                                </a>
                            @endif
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($project->t('why_title'))
        <section class="section section--light" aria-labelledby="why-title">
            <div class="container split">
                <div data-reveal>
                    @if ($project->t('why_eyebrow'))<p class="eyebrow">{{ $project->t('why_eyebrow') }}</p>@endif
                    <h2 id="why-title" class="h2--sm">{{ $project->t('why_title') }}</h2>
                </div>
                <div data-reveal style="--d:.1s">
                    @foreach ($whyParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta', ['eyebrow' => __('site.common.lets_collaborate')])
@endsection
