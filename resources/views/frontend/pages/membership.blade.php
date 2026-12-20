@extends('frontend.layouts.app')

@section('title', __('frontend.nav.membership'))
@section('description', __('frontend.membership.meta'))

@php
    $paths = __('frontend.membership.paths');
    $individual = __('frontend.membership.individual');
    $institutional = __('frontend.membership.institutional');
    $support = __('frontend.membership.support');
    $volunteer = __('frontend.membership.volunteer');
    $categoriesByKey = collect($individual['categories'])->keyBy('key');
@endphp

@section('content')
    <x-frontend::hero :title="__('frontend.nav.membership')" :lead="__('frontend.membership.tagline')" icon="badge">
        <x-slot:actions>
            <a class="fe-btn fe-btn--mint" href="{{ route('frontend.membership.apply') }}">
                <x-frontend::icon name="badge" :size="18" />
                <span>{{ $individual['cta']['button'] }}</span>
            </a>
            @foreach ($paths as $path)
                @continue($loop->first)
                <a class="fe-btn fe-btn--glass" href="#{{ $path['key'] }}">
                    <x-frontend::icon :name="$path['icon']" :size="18" />
                    <span>{{ $path['title'] }}</span>
                </a>
            @endforeach
        </x-slot:actions>
    </x-frontend::hero>

    {{-- The four paths, kept separate on purpose: members, institutions, supporters, volunteers. --}}
    <section class="fe-section">
        <div class="fe-shell">
            <x-frontend::section-head :title="__('frontend.membership.paths_title')" :lead="__('frontend.membership.paths_lead')" data-reveal />

            <div class="fe-mp-paths">
                @foreach ($paths as $path)
                    <a class="fe-mp-path" href="#{{ $path['key'] }}" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 110 }}ms; --tone: var(--fe-tone-{{ $loop->index % 3 + 1 }})">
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

    {{--
        Path one: membership. Ordered as the Center asked: categories, eligibility,
        benefits, rights & obligations, the application process, FAQ, then the apply button.
    --}}
    <section class="fe-section fe-band fe-mp-block" id="membership">
        <div class="fe-shell">
            <header class="fe-mp-block__head" data-reveal>
                <p class="fe-mp-block__kicker"><span>01</span>{{ $individual['kicker'] }}</p>
                <h2>{{ $individual['title'] }}</h2>
                <p>{{ $individual['lead'] }}</p>
            </header>

            <nav class="fe-mp-subnav" aria-label="{{ $individual['title'] }}" data-reveal>
                @foreach ($individual['nav'] as $anchor => $label)
                    <a href="#membership-{{ $anchor }}">{{ $label }}</a>
                @endforeach
            </nav>

            {{-- 1. Categories --}}
            <div class="fe-mp-part" id="membership-categories">
                <h3 class="fe-mp-subtitle" data-reveal>{{ $individual['categories_title'] }}</h3>
                <p class="fe-mp-sublead" data-reveal>{{ $individual['categories_lead'] }}</p>
                <ul class="fe-mp-cats fe-mp-cats--four">
                    @foreach ($individual['categories'] as $category)
                        <li class="fe-mp-cat" data-reveal data-spotlight style="--reveal-delay: {{ ($loop->index % 2) * 90 }}ms">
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
            </div>

            {{-- 2. Eligibility per category --}}
            <div class="fe-mp-part" id="membership-eligibility">
                <h3 class="fe-mp-subtitle" data-reveal>{{ $individual['eligibility_title'] }}</h3>
                <p class="fe-mp-sublead" data-reveal>{{ $individual['eligibility_lead'] }}</p>

                <article class="fe-mp-general" data-reveal>
                    <h4><x-frontend::icon name="check" :size="22" />{{ $individual['eligibility_general_title'] }}</h4>
                    <ul class="fe-mp-checks fe-mp-checks--two">
                        @foreach ($individual['eligibility_general'] as $condition)
                            <li>{{ $condition }}</li>
                        @endforeach
                    </ul>
                </article>

                <div class="fe-mp-elig">
                    @foreach ($individual['eligibility'] as $key => $conditions)
                        <article class="fe-mp-elig__card" id="eligibility-{{ $key }}" data-reveal style="--reveal-delay: {{ $loop->index * 90 }}ms; --tone: var(--fe-tone-{{ $loop->index % 3 + 1 }})">
                            <header>
                                <span class="fe-mp-tile__icon"><x-frontend::icon :name="$categoriesByKey[$key]['icon']" :size="24" /></span>
                                <h4>{{ $categoriesByKey[$key]['title'] }}</h4>
                            </header>
                            <ul>
                                @foreach ($conditions as $condition)
                                    <li>{{ $condition }}</li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- 3. Benefits --}}
            <div class="fe-mp-part" id="membership-benefits">
                <article class="fe-gov__card fe-mp-benefits" data-reveal data-spotlight>
                    <span class="fe-gov__badge"><x-frontend::icon name="star" :size="28" /></span>
                    <h3>{{ $individual['benefits_title'] }}</h3>
                    <ul class="fe-mp-checks fe-mp-checks--two">
                        @foreach ($individual['benefits'] as $benefit)
                            <li>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                    <p class="fe-mp-caveat">
                        <x-frontend::icon name="about" :size="18" />
                        <span>{{ $individual['benefits_note'] }}</span>
                    </p>
                </article>
            </div>

            {{-- 4. Rights and obligations --}}
            <div class="fe-mp-part fe-mp-split" id="membership-rights">
                @foreach (['rights' => 'justice', 'obligations' => 'governance'] as $list => $icon)
                    <article class="fe-gov__card fe-mp-duty fe-mp-duty--{{ $list }}" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 120 }}ms">
                        <span class="fe-gov__badge"><x-frontend::icon :name="$icon" :size="28" /></span>
                        <h3>{{ $individual[$list.'_title'] }}</h3>
                        <ol class="fe-mp-numbered">
                            @foreach ($individual[$list] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ol>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. How an application is submitted and decided. --}}
    <section class="fe-section fe-section--ink fe-mp-anchor" id="membership-process">
        @include('frontend.partials.contour', ['class' => 'fe-section__contour'])
        <div class="fe-shell">
            <x-frontend::section-head :title="$individual['process']['title']" :lead="$individual['process']['lead']" data-reveal />
            <ol class="fe-steps fe-mp-steps" data-reveal>
                @foreach ($individual['process']['steps'] as $step)
                    <li class="fe-steps__item" style="--step: {{ $loop->index }}">
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['body'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- 6. FAQ, then 7. the button to the application form. --}}
    <section class="fe-section fe-mp-anchor" id="membership-faq">
        <div class="fe-shell">
            <x-frontend::section-head :title="$individual['faq_title']" data-reveal />

            <div class="fe-mp-faq" data-reveal>
                @foreach ($individual['faq'] as $item)
                    <details class="fe-mp-faq__item" @if ($loop->first) open @endif>
                        <summary>
                            <span>{{ $item['q'] }}</span>
                            <svg class="fe-mp-faq__chevron" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                        </summary>
                        <p>{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>

            <article class="fe-mp-apply" data-reveal>
                @include('frontend.partials.contour', ['class' => 'fe-mp-apply__dots'])
                <span class="fe-mp-form__badge"><x-frontend::icon name="badge" :size="28" /></span>
                <div>
                    <h3>{{ $individual['cta']['title'] }}</h3>
                    <p>{{ $individual['cta']['body'] }}</p>
                </div>
                <a class="fe-btn fe-btn--mint fe-mp-apply__btn" href="{{ route('frontend.membership.apply') }}">
                    <span>{{ $individual['cta']['button'] }}</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </article>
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

    {{-- Path four: volunteering, deliberately kept apart from membership. --}}
    <section class="fe-section fe-band fe-mp-block" id="volunteer">
        <div class="fe-shell">
            <header class="fe-mp-block__head" data-reveal>
                <p class="fe-mp-block__kicker"><span>04</span>{{ $volunteer['kicker'] }}</p>
                <h2>{{ $volunteer['title'] }}</h2>
                <p>{{ $volunteer['lead'] }}</p>
            </header>

            <div class="fe-mp-split fe-mp-split--wide">
                <div>
                    <h3 class="fe-mp-subtitle" data-reveal>{{ $volunteer['areas_title'] }}</h3>
                    <ul class="fe-mp-tiles">
                        @foreach ($volunteer['areas'] as $area)
                            <li class="fe-mp-tile" data-reveal data-spotlight style="--reveal-delay: {{ $loop->index * 90 }}ms; --tone: var(--fe-tone-{{ $loop->index % 3 + 1 }})">
                                <span class="fe-mp-tile__icon"><x-frontend::icon :name="$area['icon']" :size="26" /></span>
                                <h4>{{ $area['title'] }}</h4>
                                <p>{{ $area['body'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <article class="fe-gov__card fe-mp-volunteer" data-reveal data-spotlight style="--reveal-delay: 140ms">
                    <span class="fe-gov__badge"><x-frontend::icon name="team" :size="28" /></span>
                    <h3>{{ $volunteer['points_title'] }}</h3>
                    <ul class="fe-mp-checks">
                        @foreach ($volunteer['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    <a class="fe-btn fe-btn--primary fe-mp-volunteer__btn" href="{{ route('frontend.contact', ['topic' => 'volunteer']) }}">
                        <span>{{ $volunteer['cta'] }}</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </article>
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
