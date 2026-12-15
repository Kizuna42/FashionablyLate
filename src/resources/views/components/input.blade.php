@props(['name', 'label', 'type' => 'text', 'value' => '', 'optional' => false])
@php($filled = old($name, $value))
<div class="field">
    <label for="{{ $name }}">{{ $label }} @if($optional)<span class="optional">任意</span>@endif</label>
    <div>
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
            @if($type !== 'password') value="{{ is_scalar($filled) ? $filled : '' }}" @endif
            @required(!$optional)
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes }}>
        @error($name)<p class="error" id="{{ $name }}-error">{{ $message }}</p>@enderror
    </div>
</div>
