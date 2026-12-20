{{--
    Text inputs of the membership application form, two to a row: label with a required
    star or "optional" tag, a leading icon, and the error message wired up with aria.
--}}
<div class="fe-apply__grid">
    @foreach ($fields as $field)
        @php
            $name = $field['name'];
            $id = 'apply-'.str_replace('_', '-', $name);
            $optional = $field['optional'] ?? false;
        @endphp
        <div @class(['fe-field', 'fe-apply__wide' => $field['wide'] ?? false])>
            <label for="{{ $id }}">
                {{ $copy['fields'][$name]['label'] }}
                @if ($optional)
                    <span class="fe-field__opt">({{ $copy['optional'] }})</span>
                @else
                    <span class="fe-field__req" aria-hidden="true">*</span>
                @endif
            </label>
            <div class="fe-field__control">
                <x-frontend::icon :name="$field['icon']" :size="20" class="fe-field__icon" />
                <input id="{{ $id }}" name="{{ $name }}" type="{{ $field['type'] }}" value="{{ old($name) }}"
                       @if (! $optional) required @endif
                       @isset($field['autocomplete']) autocomplete="{{ $field['autocomplete'] }}" @endisset
                       @if ($field['type'] === 'number') min="{{ $field['min'] }}" max="{{ $field['max'] }}" inputmode="numeric" @else maxlength="{{ $field['max'] }}" @endif
                       @if ($field['ltr'] ?? false) dir="ltr" @endif
                       placeholder="{{ $copy['fields'][$name]['placeholder'] }}"
                       @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
            </div>
            @error($name)<p class="fe-field__error" id="{{ $id }}-error">{{ $message }}</p>@enderror
        </div>
    @endforeach
</div>
