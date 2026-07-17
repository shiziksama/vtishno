@props(['name', 'label', 'type' => 'text', 'class' => '', 'required' => true])
<div class="field {{ $class }}">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @if($required) required @endif>
    @error($name)<span class="field-error">{{ $message }}</span>@enderror
</div>
