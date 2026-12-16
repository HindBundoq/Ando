@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null, 'required' => false, 'reveal' => false])
@php($id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name)))
<div class="mb-3">
    <label for="{{ $id }}" class="form-label">{{ $label }}@if($required) <span class="text-danger" aria-hidden="true">*</span>@endif</label>
    @if($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" {{ $attributes->except('id')->merge(['class' => 'form-control'.($errors->has($name) ? ' is-invalid' : ''), 'rows' => 4]) }} @required($required) @if($help) aria-describedby="{{ $id }}-help" @endif>{{ old($name, $value) }}</textarea>
    @elseif($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->except('id')->merge(['class' => 'form-select'.($errors->has($name) ? ' is-invalid' : '')]) }} @required($required)>{{ $slot }}</select>
    @elseif($type === 'password' && $reveal)
        <div class="password-field">
            <input id="{{ $id }}" type="password" name="{{ $name }}" {{ $attributes->except('id')->merge(['class' => 'form-control'.($errors->has($name) ? ' is-invalid' : '')]) }} @required($required) @if($help) aria-describedby="{{ $id }}-help" @endif>
            <button type="button" class="password-field__toggle" data-password-toggle
                    data-show-label="{{ __('Show password') }}" data-hide-label="{{ __('Hide password') }}"
                    aria-controls="{{ $id }}" aria-label="{{ __('Show password') }}" hidden>
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        </div>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" @if($type !== 'password' && $type !== 'file') value="{{ old($name, $value) }}" @endif {{ $attributes->except('id')->merge(['class' => 'form-control'.($errors->has($name) ? ' is-invalid' : '')]) }} @required($required) @if($help) aria-describedby="{{ $id }}-help" @endif>
    @endif
    @if($help)<div id="{{ $id }}-help" class="form-text">{{ $help }}</div>@endif
    @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
