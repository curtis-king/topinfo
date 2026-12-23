@props(['items', 'colors' => [], 'center' => '', 'caption' => '', 'unit' => 'pages vues'])
{{--
  Anneau de répartition. $items : ['Mobile' => 474, ...] ; $colors : ['Mobile' => '#2563EB', ...]
  La couleur suit l'élément (pas son rang) ; ce qui n'a pas de couleur va en gris.
--}}
@php
    $total = max(1, array_sum($items));
    $gap = count(array_filter($items)) > 1 ? 1.2 : 0;
    $offset = 25; // départ en haut
    $segments = [];
    foreach ($items as $label => $value) {
        $pct = $value / $total * 100;
        $segments[] = [
            'label' => $label, 'value' => $value, 'pct' => $pct,
            'color' => $colors[$label] ?? '#94A3B8',
            'dash' => max(0, $pct - $gap), 'offset' => $offset,
        ];
        $offset -= $pct;
    }
@endphp
<div class="ch-donut" data-adm-donut>
    <div class="ch-donut-ring">
        <svg viewBox="0 0 42 42" aria-hidden="true">
            <circle cx="21" cy="21" r="15.915" fill="none" stroke="#EEF2F7" stroke-width="5"/>
            @foreach($segments as $i => $s)
                <circle class="ch-seg" data-i="{{ $i }}" cx="21" cy="21" r="15.915" fill="none" stroke="{{ $s['color'] }}" stroke-width="5"
                        stroke-dasharray="{{ round($s['dash'], 3) }} {{ round(100 - $s['dash'], 3) }}" stroke-dashoffset="{{ round($s['offset'] - $gap / 2, 3) }}"
                        style="--d: {{ $i * 120 }}ms"/>
            @endforeach
        </svg>
        <div class="ch-donut-center">
            <strong>{{ $center }}</strong>
            <small>{{ $caption }}</small>
        </div>
    </div>
    <ul class="ch-legend">
        @foreach($segments as $i => $s)
            <li data-i="{{ $i }}" tabindex="0">
                <i style="background: {{ $s['color'] }}"></i>
                <span class="ch-legend-label">{{ $s['label'] }}</span>
                <span class="ch-legend-val">{{ number_format($s['value'], 0, ',', ' ') }}</span>
                <span class="ch-legend-pct">{{ round($s['pct']) }} %</span>
            </li>
        @endforeach
    </ul>
</div>
