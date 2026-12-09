{{-- Section divider. Original line art; color follows the accent token. --}}
<div class="flex justify-center py-4 text-t-accent" aria-hidden="true">
    <svg class="h-8 w-56" viewBox="0 0 224 32" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
        @switch($engine['ornament'])
            @case('floral')
                <path d="M8 16 H84 M140 16 H216"/>
                <path d="M84 16 C 90 8 98 8 100 12 M140 16 C 134 24 126 24 124 20"/>
                <circle cx="112" cy="16" r="3" fill="currentColor"/>
                <path d="M112 9 C 116 3 122 9 112 13 C 102 9 108 3 112 9 Z M112 23 C 116 29 122 23 112 19 C 102 23 108 29 112 23 Z"/>
                <path d="M105 16 C 99 12 99 20 105 16 Z M119 16 C 125 12 125 20 119 16 Z"/>
                <path d="M60 16 C 64 10 70 10 72 14 M164 16 C 160 22 154 22 152 18"/>
                @break
            @case('leaf')
                <path d="M16 16 H208"/>
                @foreach ([52, 76, 148, 172] as $x)
                    <path d="M{{ $x }} 16 C {{ $x + 4 }} 7 {{ $x + 12 }} 6 {{ $x + 14 }} 8 C {{ $x + 12 }} 14 {{ $x + 6 }} 16 {{ $x }} 16 Z"/>
                    <path d="M{{ $x }} 16 C {{ $x + 4 }} 25 {{ $x + 12 }} 26 {{ $x + 14 }} 24 C {{ $x + 12 }} 18 {{ $x + 6 }} 16 {{ $x }} 16 Z"/>
                @endforeach
                <circle cx="112" cy="16" r="3" fill="currentColor"/>
                @break
            @case('kawung')
                <path d="M8 16 H88 M136 16 H216"/>
                <ellipse cx="112" cy="8" rx="4" ry="6"/><ellipse cx="112" cy="24" rx="4" ry="6"/>
                <ellipse cx="104" cy="16" rx="6" ry="4"/><ellipse cx="120" cy="16" rx="6" ry="4"/>
                <circle cx="112" cy="16" r="1.5" fill="currentColor"/>
                <circle cx="80" cy="16" r="2" fill="currentColor"/><circle cx="144" cy="16" r="2" fill="currentColor"/>
                @break
            @case('parang')
                <path d="M8 16 H80 M144 16 H216"/>
                <path d="M84 26 C 92 26 92 16 100 16 S 108 6 116 6"/>
                <path d="M108 26 C 116 26 116 16 124 16 S 132 6 140 6"/>
                <circle cx="96" cy="8" r="1.6" fill="currentColor"/><circle cx="128" cy="24" r="1.6" fill="currentColor"/>
                @break
            @case('cloud')
                <path d="M8 22 H70 M154 22 H216"/>
                <path d="M70 22 C 70 12 84 12 84 19 C 84 8 104 8 104 19 C 104 10 120 10 120 19 C 120 8 140 8 140 19 C 140 12 154 12 154 22"/>
                <path d="M90 22 C 90 16 98 16 98 20 M126 22 C 126 16 134 16 134 20"/>
                @break
            @case('lotus')
                <path d="M8 24 H80 M144 24 H216"/>
                <path d="M112 24 C 104 16 106 8 112 4 C 118 8 120 16 112 24 Z"/>
                <path d="M112 24 C 100 22 94 14 96 8 C 104 10 110 16 112 24 Z M112 24 C 124 22 130 14 128 8 C 120 10 114 16 112 24 Z"/>
                <path d="M112 24 C 96 26 86 20 84 14 M112 24 C 128 26 138 20 140 14"/>
                @break
            @case('tenun')
                <path d="M8 6 H216 M8 26 H216"/>
                <path d="M8 16 L16 10 L24 16 L32 10 L40 16 L48 10 L56 16 L64 10 L72 16 L80 10 L88 16 L96 10 L104 16 L112 10 L120 16 L128 10 L136 16 L144 10 L152 16 L160 10 L168 16 L176 10 L184 16 L192 10 L200 16 L208 10 L216 16"/>
                @break
            @case('songket')
                <path d="M8 16 H64 M160 16 H216"/>
                @foreach ([72, 92, 112, 132, 152] as $x)
                    <path d="M{{ $x }} 8 L{{ $x + 8 }} 16 L{{ $x }} 24 L{{ $x - 8 }} 16 Z" @if ($x === 112) fill="currentColor" @endif/>
                @endforeach
                @break
            @case('deco')
                <path d="M8 16 H84 M140 16 H216 M8 20 H76 M148 20 H216"/>
                <path d="M88 26 A24 24 0 0 1 136 26 M96 26 A16 16 0 0 1 128 26 M104 26 A8 8 0 0 1 120 26"/>
                <path d="M112 2 V26"/>
                @break
            @case('star')
                <path d="M8 16 H88 M136 16 H216"/>
                <rect x="104" y="8" width="16" height="16"/>
                <rect x="104" y="8" width="16" height="16" transform="rotate(45 112 16)"/>
                <circle cx="112" cy="16" r="2.5" fill="currentColor"/>
                <circle cx="80" cy="16" r="1.6" fill="currentColor"/><circle cx="144" cy="16" r="1.6" fill="currentColor"/>
                @break
            @case('wave')
                <path d="M8 14 C 22 6 36 6 50 14 S 78 22 92 14 S 120 6 134 14 S 162 22 176 14 S 204 6 216 14"/>
                <path d="M40 22 C 54 16 68 16 82 22 M142 22 C 156 16 170 16 184 22" stroke-width="0.8"/>
                @break
            @case('dayak')
                <path d="M8 16 H72 M152 16 H216"/>
                <path d="M112 4 L122 16 L112 28 L102 16 Z"/>
                <path d="M102 16 C 92 16 86 10 88 4 C 90 0 96 1 96 5 C 96 8 93 9 92 7 M122 16 C 132 16 138 22 136 28 C 134 32 128 31 128 27 C 128 24 131 23 132 25"/>
                <path d="M72 16 C 78 10 84 12 84 16 M152 16 C 146 22 140 20 140 16"/>
                <circle cx="112" cy="16" r="2" fill="currentColor"/>
                @break
            @case('toraja')
                <path d="M8 16 H84 M140 16 H216"/>
                <circle cx="112" cy="16" r="8"/>
                <circle cx="112" cy="16" r="3" fill="currentColor"/>
                <path d="M112 2 V6 M112 26 V30 M98 16 H102 M122 16 H126 M102 6 L105 9 M122 6 L119 9 M102 26 L105 23 M122 26 L119 23"/>
                @foreach ([64, 76, 148, 160] as $x)
                    <path d="M{{ $x }} 12 h6 v8 h-6z" @if ($loop->even) fill="currentColor" @endif/>
                @endforeach
                @break
            @case('celestial')
                <path d="M8 16 H80 M144 16 H216" stroke-width="0.8"/>
                <path d="M118 6 A11 11 0 1 0 118 26 A8 8 0 1 1 118 6 Z" fill="currentColor" fill-opacity="0.25"/>
                <path d="M128 12 L129 15 L132 16 L129 17 L128 20 L127 17 L124 16 L127 15 Z" fill="currentColor"/>
                @foreach ([[88, 12], [94, 22], [140, 10], [62, 16], [162, 16]] as [$x, $y])
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="1.3" fill="currentColor" stroke="none"/>
                @endforeach
                <path d="M62 16 L88 12 L94 22 M140 10 L162 16" stroke-width="0.5" stroke-dasharray="2 2"/>
                @break
            @case('boho')
                <path d="M8 26 H80 M144 26 H216"/>
                <path d="M88 26 A24 24 0 0 1 136 26 M96 26 A16 16 0 0 1 128 26 M104 26 A8 8 0 0 1 120 26"/>
                <path d="M80 26 C 74 16 66 10 56 8 M80 26 C 72 22 64 22 58 24 M144 26 C 150 16 158 10 168 8 M144 26 C 152 22 160 22 166 24"/>
                @foreach ([[60, 10], [64, 13], [68, 16], [164, 10], [160, 13], [156, 16]] as [$x, $y])
                    <path d="M{{ $x }} {{ $y }} l3 -4" stroke-width="0.8"/>
                @endforeach
                @break
            @case('geometric')
                <path d="M8 16 H86 M138 16 H216"/>
                <path d="M112 4 L124 16 L112 28 L100 16 Z"/>
                <rect x="106" y="10" width="12" height="12"/>
                <circle cx="112" cy="16" r="2" fill="currentColor"/>
                <path d="M70 10 L78 16 L70 22 M154 10 L146 16 L154 22" stroke-width="0.9"/>
                @break
            @case('ribbon')
                <path d="M8 16 H92 M132 16 H216"/>
                <path d="M112 16 C 100 6 90 8 92 16 C 90 24 100 26 112 16 Z M112 16 C 124 6 134 8 132 16 C 134 24 124 26 112 16 Z"/>
                <path d="M110 18 C 106 24 102 28 98 30 M114 18 C 118 24 122 28 126 30"/>
                <circle cx="112" cy="16" r="2.4" fill="currentColor"/>
                @break
            @case('lace')
                <path d="M8 12 H216" stroke-width="0.7"/>
                @for ($x = 8; $x < 216; $x += 12)
                    <path d="M{{ $x }} 12 A6 6 0 0 0 {{ $x + 12 }} 12"/>
                    <circle cx="{{ $x + 6 }}" cy="22" r="1" fill="currentColor" stroke="none"/>
                @endfor
                <circle cx="112" cy="12" r="4" fill="currentColor" fill-opacity="0.3"/>
                @break
            @case('vine')
                <path d="M8 16 C 30 6 50 26 72 16 S 100 8 112 16 S 140 26 152 16 S 194 6 216 16"/>
                @foreach ([[36, 12, -1], [84, 12, -1], [140, 20, 1], [188, 20, 1]] as [$x, $y, $d])
                    <path d="M{{ $x }} {{ $y }} C {{ $x + 2 }} {{ $y - 8 * -$d }} {{ $x + 10 }} {{ $y - 9 * -$d }} {{ $x + 12 }} {{ $y - 6 * -$d }} C {{ $x + 9 }} {{ $y - 1 * -$d }} {{ $x + 4 }} {{ $y }} {{ $x }} {{ $y }} Z" fill="currentColor" fill-opacity="0.3"/>
                @endforeach
                <circle cx="112" cy="16" r="2.4" fill="currentColor"/>
                @break
            @default
                <path d="M24 16 H100 M124 16 H200"/>
                <path d="M112 10 L118 16 L112 22 L106 16 Z" fill="currentColor"/>
        @endswitch
    </svg>
</div>
