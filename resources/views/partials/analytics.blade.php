@php($gaId = config('services.google_analytics.measurement_id'))
@if ($gaId && app()->isProduction())
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($gaId), {
            site_language: @json(app()->getLocale())
        });
        @if (session('success') && request()->routeIs('contact', 'ar.contact'))
            gtag('event', 'generate_lead', { form_name: 'contact', page_language: @json(app()->getLocale()) });
        @endif
    </script>
@endif
