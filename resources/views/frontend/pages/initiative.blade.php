@extends('frontend.layouts.app')

@php
    /** @var \App\Models\Initiative $initiative */
    $title = $initiative->localized('title');
    $summary = $initiative->localized('summary');
    $description = $initiative->localized('description');
@endphp

@section('title', $title)
@section('description', $summary ?: __('frontend.programs.meta'))

@section('content')
    <x-frontend::hero :title="$title" :lead="$summary" icon="programs">
        <x-slot:actions>
            <a class="fe-btn fe-btn--glass" href="{{ route('frontend.programs') }}">
                <x-frontend::icon name="programs" :size="18" />
                <span>{{ __('frontend.initiative.back') }}</span>
            </a>
        </x-slot:actions>
    </x-frontend::hero>

    <section class="fe-section">
        <div class="fe-shell fe-initpage">
            <div class="fe-initpage__main" data-reveal>
                @if ($initiative->image_url)
                    <img class="fe-initpage__image" src="{{ $initiative->image_url }}" alt="">
                @endif
                @if ($description)
                    <div class="fe-initpage__text">
                        @foreach (preg_split('/\R{2,}/', trim($description)) as $paragraph)
                            <p>{!! nl2br(e($paragraph)) !!}</p>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="fe-initpage__facts" data-reveal style="--reveal-delay: 120ms">
                <dl>
                    <div>
                        <dt><x-frontend::icon name="location" :size="20" />{{ __('frontend.initiative.location') }}</dt>
                        <dd>{{ $initiative->localized('location') }}</dd>
                    </div>
                    <div>
                        <dt><x-frontend::icon name="clock" :size="20" />{{ __('frontend.initiative.status') }}</dt>
                        <dd><span class="fe-init__status fe-init__status--{{ $initiative->status }} fe-initpage__status">{{ __('frontend.home_next.programs.statuses.'.$initiative->status) }}</span></dd>
                    </div>
                </dl>
            </aside>
        </div>
    </section>

    @if ($others->isNotEmpty())
        <section class="fe-section fe-band">
            <div class="fe-shell">
                <x-frontend::section-head :title="__('frontend.initiative.list_title')" data-reveal />
                <div class="fe-hn-inits">
                    @foreach ($others as $other)
                        <x-frontend::initiative-card :initiative="$other" data-reveal style="--reveal-delay: {{ $loop->index * 110 }}ms" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
