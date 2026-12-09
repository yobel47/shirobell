{{-- Pressed-botanical divider: two sprigs meeting at a small bloom. --}}
<svg class="{{ $class }}" @if ($style ?? '') style="{{ $style }}" @endif viewBox="0 0 160 40" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" aria-hidden="true">
    <path d="M80 20C64 20 46 14 10 20M80 20c16 0 34-6 70 0"/>
    @foreach ([[22, 18, -30], [36, 16, -25], [50, 16, -20], [64, 18, -15]] as [$x, $y, $r])
        <ellipse cx="{{ $x }}" cy="{{ $y - 4 }}" rx="5" ry="2.2" transform="rotate({{ $r }} {{ $x }} {{ $y - 4 }})" fill="currentColor" fill-opacity=".25"/>
        <ellipse cx="{{ $x + 4 }}" cy="{{ $y + 5 }}" rx="5" ry="2.2" transform="rotate({{ -$r }} {{ $x + 4 }} {{ $y + 5 }})" fill="currentColor" fill-opacity=".15"/>
        <ellipse cx="{{ 160 - $x }}" cy="{{ $y - 4 }}" rx="5" ry="2.2" transform="rotate({{ -$r }} {{ 160 - $x }} {{ $y - 4 }})" fill="currentColor" fill-opacity=".25"/>
        <ellipse cx="{{ 156 - $x }}" cy="{{ $y + 5 }}" rx="5" ry="2.2" transform="rotate({{ $r }} {{ 156 - $x }} {{ $y + 5 }})" fill="currentColor" fill-opacity=".15"/>
    @endforeach
    <circle cx="80" cy="20" r="3.2" fill="currentColor" fill-opacity=".5"/>
    <circle cx="80" cy="20" r="6.5"/>
</svg>
