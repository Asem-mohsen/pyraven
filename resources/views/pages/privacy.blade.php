@extends('layouts.site')

@section('title', __('site.meta.privacy_title'))
@section('description', __('site.meta.privacy_description'))

@section('content')
    @include('partials.page-hero', [
        'crumbs' => [[__('site.privacy.nav'), null]],
        'eyebrow' => __('site.privacy.eyebrow'),
        'title' => __('site.privacy.title_html'),
        'lead' => __('site.privacy.lead'),
        'art' => 'partials.art-privacy',
    ])

    <section class="section section--tight">
        <div class="container split legal-split">
            <aside class="sticky-col">
                <nav class="aside-box legal-toc" aria-labelledby="privacy-toc">
                    <h2 id="privacy-toc">{{ __('site.privacy.toc') }}</h2>
                    <ol>
                        @foreach (__('site.privacy.sections') as $i => $section)
                            <li><a href="#privacy-{{ $i + 1 }}">{{ $section[0] }}</a></li>
                        @endforeach
                        <li><a href="#cookies">{{ __('site.privacy.cookies_title') }}</a></li>
                        <li><a href="#privacy-contact">{{ __('site.privacy.contact_title') }}</a></li>
                    </ol>
                    <p class="legal__updated">{{ __('site.privacy.updated') }}</p>
                </nav>
            </aside>

            <div class="legal prose">

            @foreach (__('site.privacy.sections') as $i => $section)
                <h2 id="privacy-{{ $i + 1 }}">{{ $section[0] }}</h2>
                @foreach ($section[1] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
                @if (! empty($section[2]))
                    <ul>
                        @foreach ($section[2] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif
            @endforeach

            <h2 id="cookies">{{ __('site.privacy.cookies_title') }}</h2>
            <div class="legal__table">
                <table>
                    <thead>
                        <tr>
                            @foreach (__('site.privacy.cookies_head') as $head)
                                <th scope="col">{{ $head }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (__('site.privacy.cookies') as $row)
                            <tr>
                                <th scope="row" dir="auto">{{ $row[0] }}</th>
                                <td>{{ $row[1] }}</td>
                                <td>{{ $row[2] }}</td>
                                <td>{{ $row[3] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if (\App\Support\Analytics::enabled())
                <p><button type="button" class="btn btn--secondary btn--sm" data-consent-open>{{ __('site.consent.settings') }}</button></p>
            @endif

            <h2 id="privacy-contact">{{ __('site.privacy.contact_title') }}</h2>
            <p>
                {{ __('site.privacy.contact_text') }}
                <a href="mailto:{{ config('app.email') }}" dir="ltr">{{ config('app.email') }}</a><br>
                {{ __('site.legal_name') }} · {{ __('site.city_country') }}
            </p>
            </div>
        </div>
    </section>
@endsection
