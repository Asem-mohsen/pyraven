{{-- Products list hero: the lead product's artwork (featured first), or the brand mark when there are none. Expects: $projects --}}
@php($lead = $projects->firstWhere('is_featured', true) ?? $projects->first())
@if ($lead)
    @include('partials.art-product', ['project' => $lead])
@else
    <div class="page-art page-art--product has-logo" aria-hidden="true">
        <div class="orbit orbit--sm"></div>
        <div class="art-mark"></div>
    </div>
@endif
