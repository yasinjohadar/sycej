@props(['initiative'])

@php
    /** @var \App\Models\Initiative $initiative */
    $url = route('frontend.programs.show', ['initiative' => $initiative->id]);
    $summary = $initiative->localized('summary');
@endphp

{{-- One approved initiative: picture, status, name, location and a link to its details. --}}
<article {{ $attributes->class('fe-init') }} data-spotlight>
    <div class="fe-init__media">
        @if ($initiative->image_url)
            <img src="{{ $initiative->image_url }}" alt="" loading="lazy">
        @else
            <span class="fe-init__placeholder" aria-hidden="true">
                @include('frontend.partials.contour', ['class' => 'fe-init__contour'])
                <x-frontend::icon name="programs" :size="46" />
            </span>
        @endif
        <span class="fe-init__status fe-init__status--{{ $initiative->status }}">{{ __('frontend.home_next.programs.statuses.'.$initiative->status) }}</span>
    </div>
    <div class="fe-init__body">
        <h3 class="fe-init__title">{{ $initiative->localized('title') }}</h3>
        <p class="fe-init__location">
            <x-frontend::icon name="location" :size="17" />
            <span class="fe-sr">{{ __('frontend.home_next.programs.location') }}:</span>
            {{ $initiative->localized('location') }}
        </p>
        @if ($summary)
            <p class="fe-init__summary">{{ $summary }}</p>
        @endif
        <a class="fe-btn fe-btn--primary fe-init__more" href="{{ $url }}">
            <span>{{ __('frontend.home_next.programs.details') }}<span class="fe-sr">: {{ $initiative->localized('title') }}</span></span>
            <svg class="fe-hn-arrow" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </div>
</article>
