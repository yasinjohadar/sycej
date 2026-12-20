@extends('frontend.layouts.app')

@section('title', __('frontend.membership_apply.title'))
@section('description', __('frontend.membership_apply.meta'))

@php
    $copy = __('frontend.membership_apply');
    $categoryCopy = collect(__('frontend.membership.individual.categories'))->keyBy('key');
    $honeypot = \App\Http\Requests\Frontend\MembershipApplicationRequest::HONEYPOT;

    /* The plain text inputs of each fieldset, rendered by partials/apply-fields. */
    $textFields = [
        'personal' => [
            ['name' => 'full_name', 'icon' => 'user', 'type' => 'text', 'autocomplete' => 'name', 'max' => 150, 'wide' => true],
            ['name' => 'email', 'icon' => 'mail', 'type' => 'email', 'autocomplete' => 'email', 'max' => 190, 'ltr' => true],
            ['name' => 'phone', 'icon' => 'phone', 'type' => 'tel', 'autocomplete' => 'tel', 'max' => 40, 'ltr' => true],
            ['name' => 'country', 'icon' => 'globe', 'type' => 'text', 'autocomplete' => 'country-name', 'max' => 100],
            ['name' => 'city', 'icon' => 'location', 'type' => 'text', 'autocomplete' => 'address-level2', 'max' => 100],
        ],
        'membership' => [
            ['name' => 'qualification', 'icon' => 'knowledge', 'type' => 'text', 'max' => 150],
            ['name' => 'specialization', 'icon' => 'research', 'type' => 'text', 'max' => 150],
            ['name' => 'years_of_experience', 'icon' => 'clock', 'type' => 'number', 'min' => 0, 'max' => 60],
            ['name' => 'employer', 'icon' => 'partners', 'type' => 'text', 'autocomplete' => 'organization', 'max' => 190, 'optional' => true],
        ],
    ];
@endphp

@section('content')
    <x-frontend::hero :title="$copy['title']" :lead="$copy['lead']" icon="badge">
        <x-slot:actions>
            <a class="fe-btn fe-btn--glass" href="{{ route('frontend.membership') }}#membership">
                <x-frontend::icon name="badge" :size="18" />
                <span>{{ $copy['back'] }}</span>
            </a>
        </x-slot:actions>
    </x-frontend::hero>

    <section class="fe-section">
        <div class="fe-shell fe-apply">
            <aside class="fe-apply__aside" data-reveal>
                @include('frontend.partials.contour', ['class' => 'fe-mp-form__dots'])
                <span class="fe-mp-form__badge"><x-frontend::icon name="badge" :size="28" /></span>
                <h2>{{ $copy['aside']['title'] }}</h2>
                <p>{{ $copy['aside']['body'] }}</p>
                <ul>
                    @foreach ($copy['aside']['points'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('frontend.membership') }}#membership-eligibility">
                    {{ $copy['aside']['conditions'] }}
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
                </a>
            </aside>

            <div class="fe-apply__form" data-reveal style="--reveal-delay: 120ms">
                @if (session('membership_applied'))
                    <div class="fe-apply__sent" role="status">
                        <span class="fe-apply__sent-icon"><x-frontend::icon name="check" :size="38" /></span>
                        <h2>{{ $copy['sent_title'] }}</h2>
                        <p>{{ $copy['sent_body'] }}</p>
                        <a class="fe-btn fe-btn--primary" href="{{ route('frontend.membership') }}">{{ $copy['back'] }}</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('frontend.membership.apply.store') }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        @if ($errors->any())
                            <p class="fe-alert fe-alert--error" role="alert">{{ $copy['errors'] }}</p>
                        @endif

                        {{-- 1. Personal details --}}
                        <fieldset class="fe-apply__group">
                            <legend><span>1</span>{{ $copy['sections']['personal'] }}</legend>
                            @include('frontend.partials.apply-fields', ['fields' => $textFields['personal'], 'copy' => $copy])
                        </fieldset>

                        {{-- 2. Category and qualifications --}}
                        <fieldset class="fe-apply__group">
                            <legend><span>2</span>{{ $copy['sections']['membership'] }}</legend>

                            <div class="fe-field" role="radiogroup" aria-labelledby="apply-category-label" @error('category') aria-describedby="apply-category-error" @enderror>
                                <span class="fe-field__label" id="apply-category-label">{{ $copy['fields']['category']['label'] }} <span class="fe-field__req" aria-hidden="true">*</span></span>
                                <div class="fe-apply__cats">
                                    @foreach ($categories as $category)
                                        <label class="fe-apply__cat">
                                            <input type="radio" name="category" value="{{ $category }}" required @checked($selectedCategory === $category)>
                                            <span>
                                                <strong><x-frontend::icon :name="$categoryCopy[$category]['icon']" :size="20" />{{ $categoryCopy[$category]['title'] }}</strong>
                                                <small>{{ $categoryCopy[$category]['body'] }}</small>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('category')<p class="fe-field__error" id="apply-category-error">{{ $message }}</p>@enderror
                            </div>

                            @include('frontend.partials.apply-fields', ['fields' => $textFields['membership'], 'copy' => $copy])
                        </fieldset>

                        {{-- 3. Motivation, CV and consent --}}
                        <fieldset class="fe-apply__group">
                            <legend><span>3</span>{{ $copy['sections']['motivation'] }}</legend>

                            <div class="fe-field">
                                <label for="apply-motivation">{{ $copy['fields']['motivation']['label'] }} <span class="fe-field__req" aria-hidden="true">*</span></label>
                                <div class="fe-field__control fe-field__control--area">
                                    <x-frontend::icon name="message" :size="20" class="fe-field__icon" />
                                    <textarea id="apply-motivation" name="motivation" rows="6" required minlength="20" maxlength="3000"
                                              placeholder="{{ $copy['fields']['motivation']['placeholder'] }}"
                                              @error('motivation') aria-invalid="true" aria-describedby="apply-motivation-error" @enderror>{{ old('motivation') }}</textarea>
                                </div>
                                @error('motivation')<p class="fe-field__error" id="apply-motivation-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="fe-field">
                                <label for="apply-cv">{{ $copy['fields']['cv']['label'] }} <span class="fe-field__opt">({{ $copy['optional'] }})</span></label>
                                <div class="fe-apply__file" data-file-zone>
                                    <x-frontend::icon name="blog" :size="30" />
                                    <span>
                                        <span data-file-name>{{ $copy['fields']['cv']['placeholder'] }}</span>
                                        <small>{{ $copy['cv_hint'] }}</small>
                                    </span>
                                    <input id="apply-cv" name="cv" type="file" data-file-input accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                           @error('cv') aria-invalid="true" aria-describedby="apply-cv-error" @enderror>
                                </div>
                                @error('cv')<p class="fe-field__error" id="apply-cv-error">{{ $message }}</p>@enderror
                            </div>

                            <details class="fe-apply__privacy" id="privacy">
                                <summary><x-frontend::icon name="lock" :size="18" />{{ $copy['privacy']['title'] }}</summary>
                                <p>{{ $copy['privacy']['body'] }}</p>
                            </details>

                            <div class="fe-field">
                                <label class="fe-apply__consent">
                                    <input type="checkbox" name="terms" value="1" required @checked(old('terms'))
                                           @error('terms') aria-invalid="true" aria-describedby="apply-terms-error" @enderror>
                                    <span>{!! __('frontend.membership_apply.terms_text', [
                                        'terms' => '<a href="'.e(route('frontend.membership').'#membership-eligibility').'" target="_blank">'.e($copy['terms_link']).'</a>',
                                        'privacy' => '<a href="#privacy">'.e($copy['privacy_link']).'</a>',
                                    ]) !!}</span>
                                </label>
                                @error('terms')<p class="fe-field__error" id="apply-terms-error">{{ $message }}</p>@enderror
                            </div>
                        </fieldset>

                        {{-- Honeypot: hidden from people and assistive tech, filled in by bots. --}}
                        <div class="fe-hp" aria-hidden="true">
                            <label for="apply-{{ $honeypot }}">Website</label>
                            <input id="apply-{{ $honeypot }}" name="{{ $honeypot }}" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="fe-apply__submit">
                            <button class="fe-btn fe-btn--primary fe-contact__send" type="submit">
                                <span>{{ $copy['submit'] }}</span>
                                <x-frontend::icon name="send" :size="20" />
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
@endsection
