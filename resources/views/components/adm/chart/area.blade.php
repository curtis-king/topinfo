@props(['points', 'height' => 240, 'labelEvery' => 1, 'id' => 'area'])
{{--
  Courbe des visites (surface bleue) et des pages vues (ligne turquoise), une seule échelle.
  $points : liste de ['label' => 'Lun. 21/12', 'short' => '21/12', 'visits' => int, 'views' => int]
--}}
@php
    $n = count($points);
    $peak = max(1, max(array_column($points, 'views') ?: [0]), max(array_column($points, 'visits') ?: [0]));
    // Pas « rond » (1, 2, 5, 10, 20, 50…) pour 4 lignes de repère
    $step = 1;
    foreach ([1, 2, 5, 10, 15, 20, 25, 50, 100, 200, 250, 500, 1000, 2000, 5000, 10000] as $s) {
        $step = $s;
        if ($s * 4 >= $peak) break;
    }
    $yMax = $step * 4;
    $W = 1000; $H = 300;
    $x = fn ($i) => $n > 1 ? round($i / ($n - 1) * $W, 2) : $W / 2;
    $y = fn ($v) => round($H - $v / $yMax * $H, 2);
    $line = fn ($key) => collect($points)->map(fn ($p, $i) => ($i ? 'L' : 'M').$x($i).' '.$y($p[$key]))->implode(' ');
    $area = $line('visits').' L'.$x($n - 1).' '.$H.' L'.$x(0).' '.$H.' Z';
@endphp
<div class="ch-area" data-adm-area data-points='@json($points)' data-ymax="{{ $yMax }}" style="--h: {{ $height }}px">
    <div class="ch-area-plot" tabindex="0" role="img"
         aria-label="Visites et pages vues par jour. Utilisez les flèches gauche et droite pour parcourir les jours.">
        @for($g = 4; $g >= 0; $g--)
            <span class="ch-grid" style="bottom: {{ $g * 25 }}%"><i>{{ number_format($g * $step, 0, ',', ' ') }}</i></span>
        @endfor
        <svg viewBox="0 0 {{ $W }} {{ $H }}" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="{{ $id }}-fill" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#2563EB" stop-opacity=".28"/>
                    <stop offset="1" stop-color="#2563EB" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <path class="ch-area-fill" d="{{ $area }}" fill="url(#{{ $id }}-fill)"/>
            <path class="ch-line ch-line--visits" d="{{ $line('visits') }}"/>
            <path class="ch-line ch-line--views" d="{{ $line('views') }}"/>
        </svg>
        <span class="ch-cross" hidden></span>
        <span class="ch-dot ch-dot--visits" hidden></span>
        <span class="ch-dot ch-dot--views" hidden></span>
        <div class="ch-tip" hidden></div>
    </div>
    <div class="ch-xaxis" aria-hidden="true">
        @php
            // Étiquettes de dates : on évite qu'elles se chevauchent (et sur mobile, une sur deux)
            $ticks = collect(range(0, $n - 1))->filter(fn ($i) => $i % $labelEvery === 0 || $i === $n - 1)
                ->reject(fn ($i) => $i !== $n - 1 && ($n - 1 - $i) < $labelEvery * 0.6)->values();
        @endphp
        @foreach($ticks as $k => $i)
            <span @class(['is-minor' => $k % 2 === 1 && $i !== $n - 1]) style="left: {{ $n > 1 ? $i / ($n - 1) * 100 : 50 }}%">{{ $points[$i]['short'] }}</span>
        @endforeach
    </div>
</div>
