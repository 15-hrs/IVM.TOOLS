@props(['href' => null, 'variant' => 'primary', 'type' => 'button'])
@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'button button-'.$variant]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => 'button button-'.$variant]) }}>{{ $slot }}</button>
@endif
