{{-- Cookie consent. Hidden until site.js finds no stored choice; reopened from the footer. --}}
@if (\App\Support\Analytics::enabled())
    <section class="consent" id="consent" role="dialog" aria-live="polite" aria-label="{{ __('site.consent.label') }}" hidden>
        <p>
            {{ __('site.consent.text') }}
            <a href="{{ lroute('privacy') }}">{{ __('site.consent.privacy') }}</a>
        </p>
        <div class="consent__actions">
            <button type="button" class="btn btn--secondary btn--sm" data-consent="denied">{{ __('site.consent.decline') }}</button>
            <button type="button" class="btn btn--primary btn--sm" data-consent="granted">{{ __('site.consent.accept') }}</button>
        </div>
    </section>
@endif
