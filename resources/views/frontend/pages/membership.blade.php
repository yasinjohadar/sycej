@extends('frontend.layouts.app')

@section('title', __('frontend.nav.membership'))
@section('description', __('frontend.membership.meta'))

@php
    $paths = __('frontend.membership.paths');
    $individual = __('frontend.membership.individual');
    $institutional = __('frontend.membership.institutional');
    $support = __('frontend.membership.support');
@endphp

@section('content')
    <x-frontend::hero :title="__('frontend.nav.membership')" :lead="__('frontend.membership.tagline')" icon="badge">
        <x-slot:actions>
            @foreach ($paths as $path)
                <a @class(['fe-btn', 'fe-btn--mint' => $loop->first, 'fe-btn--glass' => ! $loop->first]) href="#{{ $path['key'] }}">
                    <x-frontend::icon :name="$path['icon']" :size="18" />
                    <span>{{ $path['title'] }}</span>
                </a>
            @endforeach
        </x-slot:actions>
    </x-frontend::hero>

    {{-- The three paths, kept separate on purpose: individuals, institutions, supporters. --}}
    <section class="fe-section">
        <div class="fe-shell">
            <x-frontend::section-head :title="__('frontend.membership.paths_title')" :lead="__('frontend.membership.paths_lead')" data-reveal />

            <div class="fe-mp-paths">
                @foreach ($paths as $path)
                    <a class="fe-mp-path" href="#{{ $path['key'] }}" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 110 }}ms; --tone: var(--fe-tone-{{ $loop->iteration }})">
                        <span class="fe-mp-path__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span class="fe-mp-path__icon"><x-frontend::icon :name="$path['icon']" :size="30" /></span>
                        <span class="fe-mp-path__card">{{ $path['card'] }}</span>
                        <span class="fe-mp-path__title">{{ $path['title'] }}</span>
                        <span class="fe-mp-path__body">{{ $path['body'] }}</span>
                        <span class="fe-mp-path__more">
                            {{ __('frontend.membership.more') }}
                            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>

            {{-- Who the network is for, beside what they can contribute to. --}}
            <div class="fe-mp-reach">
                @foreach (['network' => 'team', 'contribution' => 'programs'] as $group => $icon)
                    <article class="fe-mp-reach__card fe-mp-reach__card--{{ $group }}" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                        <header>
                            <span class="fe-mp-reach__icon"><x-frontend::icon :name="$icon" :size="24" /></span>
                            <div>
                                <h3>{{ __('frontend.membership.'.$group.'.title') }}</h3>
                                <p>{{ __('frontend.membership.'.$group.'.lead') }}</p>
                            </div>
                        </header>
                        <ul class="fe-mp-pills">
                            @foreach (__('frontend.membership.'.$group.'.items') as $item)
                                <li style="--i: {{ $loop->index }}">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="fe-section fe-section--ink">
        @include('frontend.partials.contour', ['class' => 'fe-section__contour'])
        <div class="fe-shell">
            <x-frontend::section-head :title="__('frontend.membership.process.title')" :lead="__('frontend.membership.process.lead')" data-reveal />
            <ol class="fe-steps fe-mp-steps" data-reveal>
                @foreach (__('frontend.membership.process.steps') as $step)
                    <li class="fe-steps__item" style="--step: {{ $loop->index }}">
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['body'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Path one: individual membership. --}}
    <section class="fe-section fe-mp-block" id="membership">
        <div class="fe-shell">
            <header class="fe-mp-block__head" data-reveal>
                <p class="fe-mp-block__kicker"><span>01</span>{{ $individual['kicker'] }}</p>
                <h2>{{ $individual['title'] }}</h2>
                <p>{{ $individual['lead'] }}</p>
            </header>

            <h3 class="fe-mp-subtitle" data-reveal>{{ $individual['categories_title'] }}</h3>
            <ul class="fe-mp-cats">
                @foreach ($individual['categories'] as $category)
                    <li class="fe-mp-cat" data-reveal data-spotlight style="--reveal-delay: {{ ($loop->index % 3) * 90 }}ms">
                        <span class="fe-mp-cat__icon"><x-frontend::icon :name="$category['icon']" :size="26" /></span>
                        <div class="fe-mp-cat__text">
                            <h4>
                                {{ $category['title'] }}
                                <span class="fe-mp-cat__alt">{{ $category['alt'] }}</span>
                            </h4>
                            <p>{{ $category['body'] }}</p>
                            @isset($category['badge'])
                                <span class="fe-mp-cat__badge">{{ $category['badge'] }}</span>
                            @endisset
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="fe-mp-split">
                <article class="fe-gov__card fe-mp-benefits" data-reveal data-spotlight>
                    <span class="fe-gov__badge"><x-frontend::icon name="check" :size="28" /></span>
                    <h3>{{ $individual['benefits_title'] }}</h3>
                    <ul class="fe-mp-checks">
                        @foreach ($individual['benefits'] as $benefit)
                            <li>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                    <p class="fe-mp-caveat">
                        <x-frontend::icon name="about" :size="18" />
                        <span>{{ $individual['benefits_note'] }}</span>
                    </p>
                </article>

                <x-frontend::form-outline :form="$individual['form']" :href="route('frontend.contact', ['topic' => 'membership'])" icon="badge" data-reveal style="--reveal-delay: 140ms" />
            </div>

            <x-frontend::notice data-reveal>{{ $individual['notice'] }}</x-frontend::notice>
        </div>
    </section>

    {{-- Path two: institutional partnerships. --}}
    <section class="fe-section fe-band fe-mp-block" id="partnerships">
        <div class="fe-shell">
            <header class="fe-mp-block__head" data-reveal>
                <p class="fe-mp-block__kicker"><span>02</span>{{ $institutional['kicker'] }}</p>
                <h2>{{ $institutional['title'] }}</h2>
                <p>{{ $institutional['lead'] }}</p>
            </header>

            <div class="fe-mp-split fe-mp-split--wide">
                <div>
                    <h3 class="fe-mp-subtitle" data-reveal>{{ $institutional['types_title'] }}</h3>
                    <ul class="fe-mp-tiles">
                        @foreach ($institutional['types'] as $type)
                            <li class="fe-mp-tile" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 90 }}ms; --tone: var(--fe-tone-{{ $loop->index % 3 + 1 }})">
                                <span class="fe-mp-tile__icon"><x-frontend::icon :name="$type['icon']" :size="26" /></span>
                                <h4>{{ $type['title'] }}</h4>
                                <p>{{ $type['body'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <x-frontend::form-outline :form="$institutional['form']" :href="route('frontend.contact', ['topic' => 'partnership'])" icon="partners" data-reveal style="--reveal-delay: 140ms" />
            </div>
        </div>
    </section>

    {{-- Path three: support and sponsorship. --}}
    <section class="fe-section fe-mp-block" id="support">
        <div class="fe-shell">
            <header class="fe-mp-block__head" data-reveal>
                <p class="fe-mp-block__kicker"><span>03</span>{{ $support['kicker'] }}</p>
                <h2>{{ $support['title'] }}</h2>
                <p>{{ $support['lead'] }}</p>
            </header>

            <div class="fe-mp-split fe-mp-split--wide">
                <div>
                    <h3 class="fe-mp-subtitle" data-reveal>{{ $support['tracks_title'] }}</h3>
                    <ul class="fe-mp-tiles">
                        @foreach ($support['tracks'] as $track)
                            <li class="fe-mp-tile" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 90 }}ms; --tone: var(--fe-tone-{{ $loop->index % 3 + 1 }})">
                                <span class="fe-mp-tile__icon"><x-frontend::icon :name="$track['icon']" :size="26" /></span>
                                <h4>{{ $track['title'] }}</h4>
                                <p>{{ $track['body'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <x-frontend::form-outline :form="$support['form']" :href="route('frontend.contact', ['topic' => 'support'])" icon="support" data-reveal style="--reveal-delay: 140ms" />
            </div>
        </div>
    </section>

    {{-- The rules that protect the Center's independence, and where approved partners will appear. --}}
    <section class="fe-section fe-section--ink">
        @include('frontend.partials.contour', ['class' => 'fe-section__contour'])
        <div class="fe-shell">
            <x-frontend::section-head :title="__('frontend.membership.safeguards.title')" :lead="__('frontend.membership.safeguards.lead')" data-reveal />

            <ul class="fe-mp-guards">
                @foreach (__('frontend.membership.safeguards.items') as $guard)
                    <li class="fe-mp-guard" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 100 }}ms">
                        <span class="fe-mp-guard__icon"><x-frontend::icon :name="$guard['icon']" :size="24" /></span>
                        <h3>{{ $guard['title'] }}</h3>
                        <p>{{ $guard['body'] }}</p>
                    </li>
                @endforeach
            </ul>

            <article class="fe-mp-approved" data-reveal>
                <span class="fe-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                <div>
                    <h3>{{ __('frontend.membership.approved.title') }}</h3>
                    <p>{{ __('frontend.membership.approved.body') }}</p>
                </div>
                <p class="fe-gov__status">{{ __('frontend.ui.in_preparation') }}</p>
            </article>
        </div>
    </section>

    <section class="fe-section">
        <div class="fe-shell fe-grid2">
            <x-frontend::link-card :href="route('frontend.governance')" :title="__('frontend.membership.links.governance.title')" :body="__('frontend.membership.links.governance.body')" icon="governance" data-reveal />
            <x-frontend::link-card :href="route('frontend.contact')" :title="__('frontend.membership.links.contact.title')" :body="__('frontend.membership.links.contact.body')" icon="contact" data-reveal style="--reveal-delay: 120ms" />
        </div>
    </section>
@endsection
