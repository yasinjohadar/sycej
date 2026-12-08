@props(['form', 'href', 'icon' => 'message'])

{{--
    What an application form will ask for, shown before the form itself goes live:
    field groups as check lists, an optional consent line and the call to action.
--}}
<article {{ $attributes->class('fe-mp-form') }}>
    @include('frontend.partials.contour', ['class' => 'fe-mp-form__dots'])

    <header class="fe-mp-form__head">
        <span class="fe-mp-form__badge"><x-frontend::icon :name="$icon" :size="28" /></span>
        <div>
            <h3>{{ $form['title'] }}</h3>
            <p>{{ $form['lead'] }}</p>
        </div>
    </header>

    <div class="fe-mp-form__groups">
        @foreach ($form['groups'] as $group)
            <div class="fe-mp-form__group">
                <h4>{{ $group['title'] }}</h4>
                <ul>
                    @foreach ($group['items'] as $field)
                        <li>{{ $field }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    @isset($form['consent'])
        <p class="fe-mp-form__consent">
            <x-frontend::icon name="lock" :size="18" />
            <span>{{ $form['consent'] }}</span>
        </p>
    @endisset

    <a class="fe-btn fe-btn--mint fe-mp-form__cta" href="{{ $href }}">
        <span>{{ $form['cta'] }}</span>
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
</article>
