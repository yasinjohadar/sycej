@extends('frontend.layouts.app')

@section('description', __('frontend.home_next.meta'))

{{-- A draft under review: kept out of search results until it replaces the home page. --}}
@push('head')
    <meta name="robots" content="noindex, nofollow">
@endpush

@php
    $copy = __('frontend.home_next');
    $hero = $copy['hero'];
@endphp

@section('content')
    <x-frontend::home-hero
        :logo-url="$logoUrl"
        :title="$hero['title']"
        :mark="$hero['mark']"
        :lead="$hero['lead']"
        :actions="[
            ['href' => route('frontend.about'), 'label' => $hero['about']],
            ['href' => '#home-areas', 'label' => $hero['areas']],
        ]"
    />

    <p class="fe-hn-preview" role="status">
        <span class="fe-dots" aria-hidden="true"><i></i><i></i><i></i></span>
        {{ $copy['preview'] }}
    </p>

    {{-- 02 · Who we are: the statement, then vision and mission, then the problem-to-solution path. --}}
    <section class="fe-section fe-intro" id="home-intro">
        <div class="fe-shell">
            <div class="fe-intro__grid">
                <div class="fe-intro__card" data-reveal>
                    <span class="fe-glow fe-glow--sea" aria-hidden="true"></span>
                    <span class="fe-glow fe-glow--mint" aria-hidden="true"></span>
                    @include('frontend.partials.contour', ['class' => 'fe-intro__contour'])
                    <p class="fe-kicker">
                        <span class="fe-hn-num">02</span>
                        {{ $copy['about']['title'] }}
                    </p>
                    <h2>{{ $copy['about']['statement'] }}</h2>
                    <a class="fe-btn fe-btn--glass" href="{{ route('frontend.about') }}">{{ $hero['about'] }}</a>
                </div>

                <div class="fe-intro__body">
                    @foreach ($copy['about']['paragraphs'] as $paragraph)
                        <p @class(['fe-intro__lead' => $loop->first]) data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">{{ $paragraph }}</p>
                    @endforeach

                    <div class="fe-hn-vm">
                        @foreach (['vision' => 'eye', 'mission' => 'programs'] as $key => $icon)
                            <article class="fe-hn-vm__card" data-reveal data-spotlight style="--reveal-delay: {{ 240 + $loop->index * 120 }}ms">
                                <span class="fe-hn-vm__icon"><x-frontend::icon :name="$icon" :size="24" /></span>
                                <h3>{{ $copy['about'][$key.'_title'] }}</h3>
                                <p>{{ $copy['about'][$key] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Six steps in two rows: understanding the problem, then acting on it. --}}
            <div class="fe-hn-path" data-reveal>
                @include('frontend.partials.contour', ['class' => 'fe-hn-path__dots'])
                <header class="fe-hn-path__head">
                    <span class="fe-hn-path__badge"><x-frontend::icon name="areas" :size="30" /></span>
                    <h3>{{ $copy['about']['path_title'] }}</h3>
                    <p>{{ $copy['about']['path_lead'] }}</p>
                </header>
                <ol class="fe-hn-path__list">
                    @foreach ($copy['about']['path'] as $step)
                        <li class="fe-hn-step" style="--step: {{ $loop->index }}">
                            <span class="fe-hn-step__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <span class="fe-hn-step__icon"><x-frontend::icon :name="$step['icon']" :size="24" /></span>
                            <span class="fe-hn-step__title">{{ $step['title'] }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- 03 · Areas of work: three pillars, six numbered areas. --}}
    <section class="fe-section fe-section--ink fe-hn-anchor" id="home-areas">
        @include('frontend.partials.contour', ['class' => 'fe-section__contour'])
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">03</span>{{ $copy['areas']['title'] }}</p>
                <ul class="fe-hn-pillars">
                    @foreach ($copy['areas']['pillars'] as $pillar)
                        <li>{{ $pillar }}</li>
                    @endforeach
                </ul>
            </header>

            <ol class="fe-hn-areas">
                @foreach ($copy['areas']['items'] as $area)
                    <li class="fe-hn-area" data-reveal data-spotlight style="--reveal-delay: {{ ($loop->index % 3) * 110 }}ms">
                        <span class="fe-hn-area__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span class="fe-hn-area__icon"><x-frontend::icon :name="$area['icon']" :size="28" /></span>
                        <h3>{{ $area['title'] }}</h3>
                        @foreach ($area['points'] as $point)
                            <p>{{ $point }}</p>
                        @endforeach
                    </li>
                @endforeach
            </ol>

            <a class="fe-btn fe-btn--glass" href="{{ route('frontend.areas') }}">{{ __('frontend.ui.explore_areas') }}</a>
        </div>
    </section>

    {{-- 04 · Environmental issues in Syria. --}}
    <section class="fe-section">
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">04</span>{{ $copy['issues']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['issues']['lead'] }}</p>
            </header>

            <div class="fe-hn-issues">
                @foreach ($copy['issues']['items'] as $issue)
                    <article class="fe-hn-issue fe-hn-issue--{{ $issue['tone'] }}" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 100 }}ms">
                        <x-frontend::icon :name="$issue['icon']" :size="150" class="fe-hn-issue__ghost" />
                        <span class="fe-hn-issue__icon"><x-frontend::icon :name="$issue['icon']" :size="28" /></span>
                        <h3>{{ $issue['title'] }}</h3>
                        <p>{{ $issue['body'] }}</p>
                    </article>
                @endforeach
            </div>

            <a class="fe-btn fe-btn--primary fe-hn-cta" href="{{ route('frontend.areas') }}">{{ $copy['issues']['cta'] }}</a>
        </div>
    </section>

    {{-- 05 · Knowledge, beside 06 · Programs. --}}
    <section class="fe-section fe-band">
        <div class="fe-shell fe-hn-duo">
            <article class="fe-hn-know" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">05</span>{{ $copy['knowledge']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['knowledge']['lead'] }}</p>
                <ul class="fe-hn-know__list">
                    @foreach ($copy['knowledge']['items'] as $item)
                        <li>
                            <a href="{{ route('frontend.knowledge') }}" data-spotlight>
                                <span class="fe-hn-know__icon"><x-frontend::icon :name="$item['icon']" :size="24" /></span>
                                <span>{{ $item['title'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </article>

            <article class="fe-hn-programs" data-reveal style="--reveal-delay: 140ms">
                @include('frontend.partials.contour', ['class' => 'fe-hn-programs__dots'])
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">06</span>{{ $copy['programs']['title'] }}</p>
                <span class="fe-hn-programs__icon"><x-frontend::icon name="programs" :size="34" /></span>
                <p>{{ $copy['programs']['lead'] }}</p>
                <a class="fe-btn fe-btn--mint" href="{{ route('frontend.programs') }}">{{ $copy['programs']['cta'] }}</a>
            </article>
        </div>
    </section>

    {{-- 07 · The Center in the media: videos and interviews, articles and news. --}}
    <section class="fe-section">
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">07</span>{{ $copy['media']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['media']['lead'] }}</p>
            </header>

            <div class="fe-grid2 fe-hn-medialinks">
                <x-frontend::link-card :href="route('frontend.media')" :title="$copy['media']['videos']" icon="media" data-reveal />
                <x-frontend::link-card :href="route('frontend.blog')" :title="$copy['media']['articles']" icon="blog" data-reveal style="--reveal-delay: 120ms" />
            </div>

            @if (count($mediaItems))
                <x-frontend::notice data-reveal>{{ __('frontend.ui.founder_media') }}</x-frontend::notice>
                <div class="fe-mediagrid fe-mediagrid--three">
                    @foreach (array_slice($mediaItems, 0, 3) as $item)
                        <x-frontend::media-card :item="$item" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms" />
                    @endforeach
                </div>
            @endif

            @if ($latestPosts->isNotEmpty())
                <div class="fe-hn-posts">
                    @foreach ($latestPosts as $post)
                        <x-frontend::post-card :post="$post" variant="row" data-reveal style="--reveal-delay: {{ $loop->index * 110 }}ms" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 08 · Get involved: the three paths of the membership & partnerships section. --}}
    <section class="fe-section fe-section--ink">
        @include('frontend.partials.contour', ['class' => 'fe-section__contour'])
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">08</span>{{ $copy['join']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['join']['lead'] }}</p>
            </header>

            <div class="fe-mp-paths">
                @foreach ($copy['join']['items'] as $path)
                    <a class="fe-mp-path" href="{{ route('frontend.membership') }}#{{ $path['key'] }}" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 110 }}ms; --tone: var(--fe-tone-{{ $loop->iteration }})">
                        <span class="fe-mp-path__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span class="fe-mp-path__icon"><x-frontend::icon :name="$path['icon']" :size="30" /></span>
                        <span class="fe-mp-path__title">{{ $path['title'] }}</span>
                        <span class="fe-mp-path__body">{{ $path['body'] }}</span>
                        <span class="fe-mp-path__more">
                            {{ $path['cta'] }}
                            <svg class="fe-hn-arrow" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

@endsection
