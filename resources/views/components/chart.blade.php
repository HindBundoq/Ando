@props(['type' => 'line', 'labels', 'datasets', 'label', 'unit' => null, 'size' => null])
{{-- Data travels as JSON; resources/js/dashboard.js draws it. The table is the accessible fallback. --}}
<div class="chart-box {{ $size }}">
    <canvas data-chart="{{ $type }}" data-unit="{{ $unit }}" role="img" aria-label="{{ $label }}"
        data-chart-data='@json(['labels' => array_values($labels), 'datasets' => $datasets])'></canvas>
</div>
<details class="mt-2 small text-secondary">
    <summary>Show data as a table</summary>
    <div class="table-responsive mt-2">
        <table class="table table-sm">
            <thead><tr><th scope="col">Label</th>@foreach($datasets as $ds)<th scope="col">{{ $ds['label'] }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach(array_values($labels) as $i => $l)
                    <tr><th scope="row" class="fw-normal">{{ $l }}</th>@foreach($datasets as $ds)<td>{{ $ds['data'][$i] ?? 0 }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    </div>
</details>
