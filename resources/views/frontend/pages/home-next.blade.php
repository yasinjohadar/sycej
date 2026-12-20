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
            ['href' => '#home-join', 'label' => $hero['join']],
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

    {{-- 03 · Areas of work: three main areas, each listing the fields it covers and opening its own section. --}}
    <section class="fe-section fe-section--ink fe-hn-anchor" id="home-areas">
        @include('frontend.partials.contour', ['class' => 'fe-section__contour'])
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">03</span>{{ $copy['areas']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['areas']['lead'] }}</p>
            </header>

            <ol class="fe-hn-areas">
                @foreach ($copy['areas']['groups'] as $group)
                    <li class="fe-hn-area" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 110 }}ms">
                        <span class="fe-hn-area__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span class="fe-hn-area__icon"><x-frontend::icon :name="$group['icon']" :size="28" /></span>
                        <h3>{{ $group['title'] }}</h3>
                        <ul class="fe-hn-area__list">
                            @foreach ($group['items'] as $item)
                                <li><x-frontend::icon :name="$item['icon']" :size="18" /><span>{{ $item['title'] }}</span></li>
                            @endforeach
                        </ul>
                        <a class="fe-hn-area__more" href="{{ route('frontend.areas') }}#{{ $group['key'] }}">
                            {{ $copy['areas']['more'] }}
                            <svg class="fe-hn-arrow" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- 04 · Environmental issues in Syria: the four cards, each with its picture and its articles and studies. --}}
    <section class="fe-section">
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">04</span>{{ $copy['issues']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['issues']['lead'] }}</p>
            </header>

            <div class="fe-hn-issues">
                @foreach ($copy['issues']['items'] as $issue)
                    @php $link = $issueLinks[$issue['key']] ?? ['image' => null, 'url' => route('frontend.areas'), 'linked' => false]; @endphp
                    <article class="fe-hn-issue fe-hn-issue--{{ $issue['tone'] }}" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 100 }}ms">
                        <div @class(['fe-hn-issue__visual', 'has-image' => $link['image']])>
                            @if ($link['image'])
                                <img src="{{ $link['image'] }}" alt="" loading="lazy">
                            @else
                                <x-frontend::icon :name="$issue['icon']" :size="150" class="fe-hn-issue__ghost" />
                            @endif
                            <span class="fe-hn-issue__icon"><x-frontend::icon :name="$issue['icon']" :size="26" /></span>
                        </div>
                        <div class="fe-hn-issue__body">
                            <h3>{{ $issue['title'] }}</h3>
                            <p>{{ $issue['body'] }}</p>
                            <a class="fe-hn-issue__more" href="{{ $link['url'] }}">
                                {{ $copy['issues']['more'] }}
                                <svg class="fe-hn-arrow" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <a class="fe-btn fe-btn--primary fe-hn-cta" href="{{ route('frontend.areas') }}">{{ $copy['issues']['cta'] }}</a>
        </div>
    </section>

    {{-- 05 · Knowledge & publications: the four categories, then the three newest publications when there are any. --}}
    <section class="fe-section fe-band">
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">05</span>{{ $copy['knowledge']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['knowledge']['lead'] }}</p>
            </header>

            <ul class="fe-hn-know__list fe-hn-know__list--row" data-reveal>
                @foreach ($copy['knowledge']['items'] as $item)
                    <li>
                        <a href="{{ route('frontend.knowledge') }}" data-spotlight>
                            <span class="fe-hn-know__icon"><x-frontend::icon :name="$item['icon']" :size="24" /></span>
                            <span>{{ $item['title'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            @if ($publications->isNotEmpty())
                <div class="fe-hn-latest" id="home-publications">
                    <div class="fe-hn-latest__head" data-reveal>
                        <h3>{{ $copy['knowledge']['latest_title'] }}</h3>
                        <a class="fe-textlink" href="{{ route('frontend.knowledge') }}">{{ $copy['knowledge']['all'] }}</a>
                    </div>
                    <div class="fe-hn-pubs">
                        @foreach ($publications as $publication)
                            <x-frontend::publication-card :publication="$publication" data-reveal style="--reveal-delay: {{ $loop->index * 110 }}ms" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 06 · Programs & initiatives: the introduction, then up to three approved initiatives. --}}
    <section class="fe-section">
        <div class="fe-shell">
            <article class="fe-hn-programs fe-hn-programs--wide" data-reveal>
                @include('frontend.partials.contour', ['class' => 'fe-hn-programs__dots'])
                <span class="fe-hn-programs__icon"><x-frontend::icon name="programs" :size="34" /></span>
                <div>
                    <p class="fe-hn-head__kicker"><span class="fe-hn-num">06</span>{{ $copy['programs']['title'] }}</p>
                    <p>{{ $copy['programs']['lead'] }}</p>
                </div>
                <a class="fe-btn fe-btn--mint" href="{{ route('frontend.programs') }}">{{ $copy['programs']['cta'] }}</a>
            </article>

            @if ($initiatives->isNotEmpty())
                <div class="fe-hn-latest">
                    <div class="fe-hn-latest__head" data-reveal>
                        <h3>{{ $copy['programs']['latest_title'] }}</h3>
                    </div>
                    <div class="fe-hn-inits">
                        @foreach ($initiatives as $initiative)
                            <x-frontend::initiative-card :initiative="$initiative" data-reveal style="--reveal-delay: {{ $loop->index * 110 }}ms" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 07 · Media: the founder's TV interviews kept visibly apart from the Center's own news and activities. --}}
    <section class="fe-section fe-band">
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">07</span>{{ $copy['media']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['media']['lead'] }}</p>
            </header>

            @if (count($videos))
                <div class="fe-hn-founder" data-reveal>
                    @include('frontend.partials.contour', ['class' => 'fe-hn-founder__dots'])
                    <div class="fe-hn-latest__head">
                        <div>
                            <h3><x-frontend::icon name="media" :size="24" />{{ $copy['media']['founder_title'] }}</h3>
                            <p>{{ $copy['media']['founder_lead'] }}</p>
                        </div>
                        <a class="fe-btn fe-btn--glass" href="{{ route('frontend.media') }}">{{ $copy['media']['all_videos'] }}</a>
                    </div>
                    <div class="fe-mediagrid fe-mediagrid--three">
                        @foreach ($videos as $item)
                            <x-frontend::media-card :item="$item" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms" />
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($latestPosts->isNotEmpty())
                <div class="fe-hn-center" data-reveal>
                    <div class="fe-hn-latest__head">
                        <div>
                            <h3><x-frontend::icon name="blog" :size="24" />{{ $copy['media']['center_title'] }}</h3>
                            <p>{{ $copy['media']['center_lead'] }}</p>
                        </div>
                        <a class="fe-btn fe-btn--primary" href="{{ route('frontend.blog') }}">{{ $copy['media']['all_posts'] }}</a>
                    </div>
                    <div class="fe-hn-posts">
                        @foreach ($latestPosts as $post)
                            <x-frontend::post-card :post="$post" data-reveal style="--reveal-delay: {{ $loop->index * 110 }}ms" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 08 · Get involved: each path has its own button straight to its section of the membership page. --}}
    <section class="fe-section fe-section--ink fe-hn-anchor" id="home-join">
        @include('frontend.partials.contour', ['class' => 'fe-section__contour'])
        <div class="fe-shell">
            <header class="fe-hn-head" data-reveal>
                <p class="fe-hn-head__kicker"><span class="fe-hn-num">08</span>{{ $copy['join']['title'] }}</p>
                <p class="fe-hn-head__lead">{{ $copy['join']['lead'] }}</p>
            </header>

            <div class="fe-hn-join">
                @foreach ($copy['join']['items'] as $path)
                    <article class="fe-mp-path fe-hn-joincard" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 110 }}ms; --tone: var(--fe-tone-{{ $loop->iteration }})">
                        <span class="fe-mp-path__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span class="fe-mp-path__icon"><x-frontend::icon :name="$path['icon']" :size="30" /></span>
                        <h3 class="fe-mp-path__title">{{ $path['title'] }}</h3>
                        <p class="fe-mp-path__body">{{ $path['body'] }}</p>
                        <a class="fe-btn fe-btn--mint fe-hn-joincard__btn" href="{{ route('frontend.membership') }}#{{ $path['key'] }}">
                            <span>{{ $path['cta'] }}</span>
                            <svg class="fe-hn-arrow" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

@endsection
