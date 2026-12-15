@props(['kpi', 'icon' => 'graph-up'])
@php($isMoney = $kpi['unit'] === 'JOD')
<div class="kpi" data-reveal>
    <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="kpi__label">{{ $kpi['label'] }}</span>
        <span class="kpi__icon"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
    </div>
    <div class="kpi__value">
        <span data-count="{{ $kpi['value'] }}" data-decimals="{{ $isMoney ? 3 : 0 }}">{{ $isMoney ? number_format((float) $kpi['value'], 3) : number_format((float) $kpi['value']) }}</span>
        @if($kpi['unit'])<small class="fs-6 text-secondary fw-semibold">{{ $kpi['unit'] }}</small>@endif
    </div>
    @if(!is_null($kpi['change']))
        <span class="kpi__change {{ $kpi['change'] >= 0 ? 'text-success' : 'text-danger' }}">
            <i class="bi bi-arrow-{{ $kpi['change'] >= 0 ? 'up' : 'down' }}-right" aria-hidden="true"></i>
            {{ abs($kpi['change']) }}% <span class="text-secondary fw-normal">vs previous period</span>
        </span>
    @endif
</div>
