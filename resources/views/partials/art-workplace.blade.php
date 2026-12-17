{{-- Decorative: a remote team working in writing, with the workplace policy floating beside it. --}}
@php($points = __('site.workplace.points'))
<div class="page-art page-art--workplace" aria-hidden="true">
    <div class="orbit orbit--sm"></div>
    <div class="panel art-compose art-thread">
        <div class="panel-top">
            <div class="lights"><i></i><i></i><i></i></div>
            <span>{{ __('site.workplace.art_thread') }}</span>
        </div>
        <div class="thread-msg"><span class="thread-avatar"></span><div><i class="w-70"></i><i class="w-90"></i></div></div>
        <div class="thread-msg"><span class="thread-avatar thread-avatar--b"></span><div><i class="w-45"></i></div></div>
        <div class="thread-msg"><span class="thread-avatar thread-avatar--c"></span><div><i class="w-90"></i><i class="w-60"></i></div></div>
    </div>
    <div class="panel panel--float art-card art-card--remote">
        <small>{{ __('site.workplace.fact_policy') }}</small>
        <b>{{ __('site.workplace.fact_policy_value') }}</b>
    </div>
    <div class="panel panel--float art-card art-card--ways">
        <small>{{ __('site.workplace.means_eyebrow') }}</small>
        <div class="art-row"><i class="art-dot"></i><span>{{ $points[1][0] }}</span></div>
        <div class="art-row"><i class="art-dot art-dot--lilac"></i><span>{{ $points[2][0] }}</span></div>
    </div>
    <div class="art-pill art-pill--workplace"><i class="art-check"></i>{{ $points[0][0] }}</div>
</div>
