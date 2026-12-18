{{-- Decorative: the cookie choice panel, with what we promise about data floating beside it. --}}
<div class="page-art page-art--privacy" aria-hidden="true">
    <div class="orbit orbit--sm"></div>
    <div class="panel art-compose art-consent">
        <div class="panel-top">
            <div class="lights"><i></i><i></i><i></i></div>
            <span>{{ __('site.consent.label') }}</span>
        </div>
        <div class="consent-row"><span>{{ __('site.privacy.art_needed') }}</span><i class="art-toggle is-on is-locked"></i></div>
        <div class="consent-row"><span>{{ __('site.privacy.art_analytics') }}</span><i class="art-toggle is-on"></i></div>
        <div class="consent-row"><span>{{ __('site.privacy.art_ads') }}</span><i class="art-toggle"></i></div>
        <div class="consent-actions">
            <span class="consent-btn">{{ __('site.consent.decline') }}</span>
            <span class="consent-btn consent-btn--primary">{{ __('site.consent.accept') }}</span>
        </div>
    </div>
    <div class="panel panel--float art-card art-card--sell">
        <small>{{ __('site.privacy.art_sell') }}</small>
        <b>{{ __('site.privacy.art_sell_value') }}</b>
    </div>
    <div class="panel panel--float art-card art-card--rights">
        <small>{{ __('site.privacy.art_rights') }}</small>
        <div class="art-row"><i class="art-dot"></i><span>{{ __('site.privacy.art_access') }}</span></div>
        <div class="art-row"><i class="art-dot art-dot--lilac"></i><span>{{ __('site.privacy.art_delete') }}</span></div>
    </div>
    <div class="art-pill art-pill--privacy"><i class="art-check"></i>{{ __('site.privacy.art_pill') }}</div>
</div>
