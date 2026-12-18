{{--
    Google tag with Consent Mode v2. Production only (App\Support\Analytics).
    Order matters: consent defaults → stored choice → tag load.
    Events go through window.pyTrack(name, params): a dataLayer event under GTM, gtag('event') otherwise.
--}}
@php
    use App\Support\Analytics;
    $gaId = Analytics::gaId();
    $gtmId = Analytics::gtmId();
    $lead = session('analytics_lead');
    $pageParams = array_filter([
        'site_language' => app()->getLocale(),
        'traffic_type' => Analytics::internal() ? 'internal' : null,
    ]);
@endphp
@if (Analytics::enabled())
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}

        // Denied worldwide until the visitor chooses. Cookieless pings still model conversions.
        gtag('consent', 'default', {
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied',
            analytics_storage: 'denied',
            functionality_storage: 'granted',
            security_storage: 'granted',
            wait_for_update: 500
        });
        gtag('set', 'ads_data_redaction', true);
        gtag('set', 'url_passthrough', true); // keeps gclid/UTMs across pages while cookies are denied

        window.pyConsent = {
            key: 'py_consent',
            maxAge: 395 * 864e5, // ask again after ~13 months
            get: function () {
                try {
                    var c = JSON.parse(localStorage.getItem(this.key));
                    return c && Date.now() - c.at < this.maxAge ? c.choice : null;
                } catch (e) { return null; }
            },
            apply: function (choice) {
                var v = choice === 'granted' ? 'granted' : 'denied';
                gtag('consent', 'update', { ad_storage: v, ad_user_data: v, ad_personalization: v, analytics_storage: v });
            },
            set: function (choice) {
                try { localStorage.setItem(this.key, JSON.stringify({ choice: choice, at: Date.now() })); } catch (e) {}
                this.apply(choice);
                dataLayer.push({ event: 'consent_update', consent_choice: choice });
            }
        };
        (function (c) { if (c) pyConsent.apply(c); })(pyConsent.get());

        @if ($gtmId)
            dataLayer.push(@json($pageParams));
            window.pyTrack = function (name, params) {
                dataLayer.push(Object.assign({ event: name }, params || {}));
            };
        @else
            window.pyTrack = function (name, params) { gtag('event', name, params || {}); };
        @endif
    </script>

    @if ($gtmId)
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtmId));</script>
    @else
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            gtag('js', new Date());
            gtag('config', @json($gaId), @json((object) $pageParams));
        </script>
    @endif

    @if (is_array($lead) && filled($lead['form_name'] ?? null))
        <script>
            @if (Analytics::enhancedConversions() && filled($lead['email'] ?? null))
                @if ($gtmId)
                    dataLayer.push({ user_data: { email: @json($lead['email']) } });
                @else
                    gtag('set', 'user_data', { email: @json($lead['email']) });
                @endif
            @endif
            pyTrack('generate_lead', { form_name: @json($lead['form_name']), page_language: @json(app()->getLocale()) });
        </script>
    @endif
@endif
