@props(['amount'])
<span {{ $attributes->merge(['class' => 'money']) }}><bdi>{{ str_replace(' JOD', ' '.__('JOD'), \App\Support\Money::format($amount)) }}</bdi></span>
