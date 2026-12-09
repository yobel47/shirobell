{{-- Janur kuning: a palm-leaf garland with hanging strips. Stretches to its box. --}}
<svg viewBox="0 0 240 46" preserveAspectRatio="none" class="{{ $class ?? '' }}" aria-hidden="true">
    @for ($x = 0; $x < 240; $x += 20)
        <path d="M{{ $x }} 4 Q{{ $x + 10 }} 26 {{ $x + 20 }} 4" fill="none" stroke="#d8b64a" stroke-width="3.2"/>
        <path d="M{{ $x }} 4 Q{{ $x + 10 }} 20 {{ $x + 20 }} 4" fill="none" stroke="#f1d675" stroke-width="1.4"/>
        <path d="M{{ $x + 9 }} 15 L{{ $x + 7 }} {{ $x % 40 ? 42 : 36 }} L{{ $x + 10 }} {{ $x % 40 ? 38 : 33 }} L{{ $x + 13 }} {{ $x % 40 ? 42 : 36 }} L{{ $x + 11 }} 15Z" fill="#e4c55e"/>
    @endfor
    <path d="M0 3 H240" stroke="#9c7a2c" stroke-width="3"/>
</svg>
