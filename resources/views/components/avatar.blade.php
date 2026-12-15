@props(['user', 'size' => 40])
@php($url = \App\Support\ImageStore::url($user->avatar_path))
@if($url)
    <img src="{{ $url }}" alt="" width="{{ $size }}" height="{{ $size }}" {{ $attributes->merge(['class' => 'avatar']) }} style="width:{{ $size }}px;height:{{ $size }}px">
@else
    <span {{ $attributes->merge(['class' => 'avatar']) }} style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ round($size * .4) }}px" aria-hidden="true">{{ mb_substr($user->first_name, 0, 1) }}{{ mb_substr($user->last_name, 0, 1) }}</span>
@endif
