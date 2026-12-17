@extends('layouts.site')

@section('title', __('site.meta.workplace_title'))
@section('description', __('site.meta.workplace_description'))

@section('content')
    @include('partials.page-hero', [
        'crumbs' => [[__('site.nav.about'), lroute('about')], [__('site.nav.workplace'), null]],
        'eyebrow' => __('site.workplace.eyebrow'),
        'title' => __('site.workplace.title_html'),
        'lead' => __('site.workplace.lead'),
        'art' => 'partials.art-workplace',
    ])

    <section class="section">
        <div class="container split">
            <div data-reveal>
                <p class="eyebrow">{{ __('site.workplace.means_eyebrow') }}</p>
                <h2 class="h2--sm">{{ __('site.workplace.means_title') }}</h2>
            </div>
            <div class="detail-list">
                @foreach (__('site.workplace.points') as [$title, $text])
                    <article class="detail" data-reveal style="--d: {{ $loop->index * 0.06 }}s">
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--tight" aria-labelledby="workplace-details">
        <div class="container">
            <h2 id="workplace-details" class="sr-only">{{ __('site.workplace.details') }}</h2>
            <dl class="facts" data-reveal>
                <div><dt>{{ __('site.workplace.fact_policy') }}</dt><dd>{{ __('site.workplace.fact_policy_value') }}</dd></div>
                <div><dt>{{ __('site.workplace.fact_base') }}</dt><dd>{{ __('site.city_country') }}</dd></div>
                <div><dt>{{ __('site.workplace.fact_questions') }}</dt><dd><a href="mailto:{{ config('app.email') }}" dir="ltr">{{ config('app.email') }}</a></dd></div>
            </dl>
        </div>
    </section>

    @include('partials.cta', ['eyebrow' => __('site.common.lets_collaborate')])
@endsection
