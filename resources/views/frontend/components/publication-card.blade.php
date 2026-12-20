@props(['publication'])

@php
    /** @var \App\Models\Publication $publication */
    $date = $publication->published_on->locale(app()->getLocale())->translatedFormat('j F Y');
    $external = str_starts_with($publication->url, 'http');
@endphp

{{-- One publication: cover, title, type, date and a link to read it. --}}
<article {{ $attributes->class('fe-pub') }} data-spotlight>
    <div class="fe-pub__cover">
        @if ($publication->cover_url)
            <img src="{{ $publication->cover_url }}" alt="" loading="lazy">
        @else
            <span class="fe-pub__placeholder" aria-hidden="true">
                @include('frontend.partials.contour', ['class' => 'fe-pub__contour'])
                <x-frontend::icon name="knowledge" :size="44" />
            </span>
        @endif
        <span class="fe-pub__type">{{ __('frontend.home_next.knowledge.types.'.$publication->type) }}</span>
    </div>
    <div class="fe-pub__body">
        <time class="fe-pub__date" datetime="{{ $publication->published_on->toDateString() }}">
            <x-frontend::icon name="calendar" :size="16" />
            {{ $date }}
        </time>
        <h3 class="fe-pub__title">{{ $publication->title() }}</h3>
        <a class="fe-pub__link" href="{{ $publication->url }}" @if ($external) target="_blank" rel="noopener noreferrer" @endif>
            {{ __('frontend.home_next.knowledge.view') }}
            <svg class="fe-hn-arrow" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </div>
</article>
