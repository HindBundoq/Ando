@props(['user', 'size' => 40])
@php($url = \App\Support\ImageStore::url($user->avatar_path))
@if($url)
    <img src="{{ $url }}" alt="" width="{{ $size }}" height="{{ $size }}" {{ $attributes->merge(['class' => 'avatar']) }} style="width:{{ $size }}px;height:{{ $size }}px">
@else
    <span {{ $attributes->merge(['class' => 'avatar']) }} style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ round($size * .4) }}px" aria-hidden="true">@if($user->isPersonal())<svg width="58%" height="58%" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2z"/></svg>@else{{ mb_substr($user->first_name, 0, 1) }}{{ mb_substr($user->last_name, 0, 1) }}@endif</span>
@endif
