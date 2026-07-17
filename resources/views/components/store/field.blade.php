@props(['name', 'label', 'type' => 'text', 'class' => '', 'required' => true])
<div class="field {{ $class }}">
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>
    <input class="field__control" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @if($required) required @endif>
    @error($name)<span class="field__error">{{ $message }}</span>@enderror
</div>
