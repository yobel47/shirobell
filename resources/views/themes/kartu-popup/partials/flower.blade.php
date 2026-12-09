{{-- One five-petal paper flower as an SVG group: $x, $y, $r, $fill. --}}
<g>
    @for ($k = 0; $k < 5; $k++)
        <circle cx="{{ round($x + $r * cos(deg2rad($k * 72 - 90)), 2) }}" cy="{{ round($y + $r * sin(deg2rad($k * 72 - 90)), 2) }}" r="{{ round($r * 0.78, 2) }}" fill="{{ $fill }}"/>
    @endfor
    <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ round($r * 0.55, 2) }}" fill="var(--color-pu-gold)"/>
</g>
