@props(['amount'])
<span {{ $attributes->merge(['class' => 'money']) }}>{{ \App\Support\Money::format($amount) }}</span>
