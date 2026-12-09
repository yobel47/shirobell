{{-- Centered crown ornament above names (viewBox 0 0 240 70). --}}
@php $family = $engine['ornament']; @endphp
<div class="flex justify-center" aria-hidden="true">
    <svg viewBox="0 0 240 70" class="{{ $class ?? 'h-14 w-48' }}">
        <g fill="none" class="stroke-t-accent" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
        @switch($family)
            @case('floral')
                <path d="M120 40 C96 30 70 34 40 50 C30 56 18 56 8 50 M120 40 C144 30 170 34 200 50 C210 56 222 56 232 50"/>
                @foreach ([[60, 38, -20], [86, 32, -10], [154, 32, 10], [180, 38, 20]] as [$x, $y, $r])
                    <path class="fill-t-accent/25" transform="rotate({{ $r }} {{ $x }} {{ $y }})" d="M{{ $x - 10 }} {{ $y }} C{{ $x - 4 }} {{ $y - 9 }} {{ $x + 6 }} {{ $y - 9 }} {{ $x + 10 }} {{ $y }} C{{ $x + 4 }} {{ $y + 6 }} {{ $x - 4 }} {{ $y + 6 }} {{ $x - 10 }} {{ $y }}Z"/>
                @endforeach
                <path class="fill-t-accent/30" d="M120 12 C132 12 140 22 138 30 C146 36 140 50 128 50 C124 58 112 58 108 50 C96 50 92 36 100 30 C98 22 108 12 120 12Z"/>
                <path d="M120 24 C127 24 129 31 124 35 C120 38 114 35 115 30 C116 27 120 27 121 29"/>
                <path d="M108 30 C106 40 112 46 122 46 C130 46 134 40 133 34"/>
                <circle class="fill-t-accent/30" cx="96" cy="44" r="6"/><circle class="fill-t-accent/30" cx="144" cy="44" r="6"/>
                <g class="fill-t-primary/60" stroke="none"><circle cx="40" cy="44" r="1.6"/><circle cx="200" cy="44" r="1.6"/><circle cx="74" cy="48" r="1.4"/><circle cx="166" cy="48" r="1.4"/></g>
                @break
            @case('leaf')
                <path d="M120 58 C120 40 100 22 70 16 C50 12 30 16 12 24 M120 58 C120 40 140 22 170 16 C190 12 210 16 228 24"/>
                @foreach ([[40, 16], [62, 14], [84, 18], [104, 30]] as $i => [$x, $y])
                    <ellipse class="fill-t-accent/30" cx="{{ $x }}" cy="{{ $y - 6 }}" rx="8" ry="4.5" transform="rotate({{ -20 + $i * 12 }} {{ $x }} {{ $y - 6 }})"/>
                    <ellipse class="fill-t-accent/30" cx="{{ 240 - $x }}" cy="{{ $y - 6 }}" rx="8" ry="4.5" transform="rotate({{ 20 - $i * 12 }} {{ 240 - $x }} {{ $y - 6 }})"/>
                    <ellipse class="fill-t-primary/10" cx="{{ $x + 4 }}" cy="{{ $y + 6 }}" rx="7" ry="4" transform="rotate({{ 15 + $i * 8 }} {{ $x + 4 }} {{ $y + 6 }})"/>
                    <ellipse class="fill-t-primary/10" cx="{{ 236 - $x }}" cy="{{ $y + 6 }}" rx="7" ry="4" transform="rotate({{ -15 - $i * 8 }} {{ 236 - $x }} {{ $y + 6 }})"/>
                @endforeach
                <circle class="fill-t-accent" stroke="none" cx="120" cy="60" r="3"/>
                @break
            @case('kawung')
                <path d="M10 35 H82 M158 35 H230" stroke-width="1.4"/><path d="M10 41 H82 M158 41 H230" stroke-width="0.6"/>
                <g transform="translate(120 36)">
                    <g class="fill-t-accent/25"><ellipse cx="0" cy="-15" rx="10" ry="15"/><ellipse cx="0" cy="15" rx="10" ry="15"/><ellipse cx="-15" cy="0" rx="15" ry="10"/><ellipse cx="15" cy="0" rx="15" ry="10"/></g>
                    <g class="fill-t-primary/70" stroke="none"><circle r="3.5"/><circle cy="-17" r="2"/><circle cy="17" r="2"/><circle cx="-17" r="2"/><circle cx="17" r="2"/></g>
                </g>
                @foreach ([94, 146] as $x)
                    <g transform="translate({{ $x }} 38) scale(.4)"><g class="fill-t-accent/30"><ellipse cy="-13" rx="8" ry="12"/><ellipse cy="13" rx="8" ry="12"/><ellipse cx="-13" rx="12" ry="8"/><ellipse cx="13" rx="12" ry="8"/></g></g>
                @endforeach
                @break
            @case('parang')
                <path d="M10 36 H70 M170 36 H230" stroke-width="1.2"/>
                @foreach ([0, 22, 44, 66] as $i => $dx)
                    <path class="{{ $i % 2 ? 'fill-t-primary/25' : 'fill-t-accent/30' }}" d="M{{ 78 + $dx }} 56 C{{ 82 + $dx }} 44 {{ 90 + $dx }} 40 {{ 94 + $dx }} 32 C{{ 98 + $dx }} 24 {{ 98 + $dx }} 18 {{ 100 + $dx }} 12 C{{ 92 + $dx }} 20 {{ 86 + $dx }} 26 {{ 84 + $dx }} 34 C{{ 82 + $dx }} 42 {{ 78 + $dx }} 48 {{ 78 + $dx }} 56Z"/>
                @endforeach
                <path class="fill-t-accent" stroke="none" d="M70 36 l4 -4 l4 4 l-4 4z M162 36 l4 -4 l4 4 l-4 4z"/>
                @break
            @case('cloud')
                <path class="fill-t-primary/15" d="M60 54 C56 40 72 32 82 40 C84 24 104 18 114 30 C122 16 146 18 148 34 C160 28 176 36 172 50 C184 50 186 60 178 62 H62 C52 62 52 54 60 54Z"/>
                <path class="stroke-t-accent/50" stroke-width="4" d="M74 56 C72 46 82 42 88 47 C90 36 104 32 110 40 C116 30 132 32 134 42 C142 38 152 44 150 54"/>
                <path d="M86 58 C86 52 92 50 96 54 C98 46 108 44 112 50 C116 44 126 46 128 52 C132 50 138 52 138 58"/>
                <path d="M10 56 C24 46 40 50 52 56 M230 56 C216 46 200 50 188 56"/>
                @break
            @case('lotus')
                <path class="fill-t-accent/30" d="M120 6 C130 18 130 38 120 54 C110 38 110 18 120 6Z"/>
                <path class="fill-t-accent/25" d="M120 54 C104 50 94 36 96 20 C110 24 118 38 120 54Z M120 54 C136 50 146 36 144 20 C130 24 122 38 120 54Z"/>
                <path class="fill-t-accent/25" d="M120 56 C98 60 82 50 78 36 C96 36 110 44 120 56Z M120 56 C142 60 158 50 162 36 C144 36 130 44 120 56Z"/>
                @foreach ([[60, 1], [180, -1]] as [$x, $d])
                    <path d="M{{ 120 - 46 * $d }} 58 C{{ $x }} 58 {{ $x - 20 * $d }} 48 {{ $x - 24 * $d }} 38 C{{ $x - 28 * $d }} 28 {{ $x - 40 * $d }} 30 {{ $x - 38 * $d }} 40 C{{ $x - 36 * $d }} 46 {{ $x - 28 * $d }} 44 {{ $x - 30 * $d }} 39"/>
                    <path d="M{{ $x - 30 * $d }} 58 C{{ $x - 46 * $d }} 58 {{ $x - 56 * $d }} 50 {{ $x - 50 * $d }} 42"/>
                @endforeach
                <path d="M120 16 V48"/>
                @break
            @case('tenun')
                <path d="M10 22 H230 M10 50 H230" stroke-width="1.4"/>
                @for ($x = 10; $x < 230; $x += 14)
                    <path class="{{ (($x - 10) / 14) % 2 ? 'fill-t-primary/35' : 'fill-t-accent/30' }}" d="M{{ $x }} 22 L{{ $x + 7 }} 36 L{{ $x + 14 }} 22Z"/>
                    <path class="{{ (($x - 10) / 14) % 2 ? 'fill-t-accent/30' : 'fill-t-primary/35' }}" d="M{{ $x }} 50 L{{ $x + 7 }} 36 L{{ $x + 14 }} 50Z"/>
                @endfor
                <rect x="106" y="22" width="28" height="28" class="fill-t-primary/40"/>
                <path d="M120 36 m-8 0 a8 8 0 1 0 16 0 a5 5 0 1 0 -10 0 a2 2 0 1 0 4 0" class="stroke-t-on"/>
                @break
            @case('songket')
                <path d="M10 10 H230" stroke-width="1.4"/>
                @for ($x = 10; $x < 230; $x += 20)
                    @php $big = abs($x + 10 - 120) < 30; @endphp
                    <path class="fill-t-accent/30" d="M{{ $x }} 12 L{{ $x + 10 }} {{ $big ? 62 : 40 }} L{{ $x + 20 }} 12Z"/>
                    <path class="fill-t-primary/30" stroke="none" d="M{{ $x + 5 }} 12 L{{ $x + 10 }} {{ $big ? 40 : 26 }} L{{ $x + 15 }} 12Z"/>
                @endfor
                @break
            @case('deco')
                <path d="M10 60 H230 M30 54 H210" stroke-width="1"/>
                <path class="fill-t-accent/25" d="M80 60 A40 40 0 0 1 160 60Z"/>
                <path d="M80 60 A40 40 0 0 1 160 60 M92 60 A28 28 0 0 1 148 60 M104 60 A16 16 0 0 1 136 60"/>
                @foreach ([-60, -30, 0, 30, 60] as $a)
                    <path d="M120 60 L{{ 120 + 40 * sin(deg2rad($a)) }} {{ 60 - 40 * cos(deg2rad($a)) }}" stroke-width="0.7"/>
                @endforeach
                <path d="M120 4 V16 M114 10 H126" stroke-width="0.8"/><path class="fill-t-accent" stroke="none" d="M120 0 l3 3 l-3 3 l-3 -3z"/>
                <path class="fill-t-accent" stroke="none" d="M30 54 l3 -3 l3 3 l-3 3z M204 54 l3 -3 l3 3 l-3 3z"/>
                @break
            @case('star')
                <path class="fill-t-accent/10" d="M86 66 V40 C86 22 102 8 120 4 C138 8 154 22 154 40 V66"/>
                <path d="M94 66 V42 C94 26 106 14 120 10 C134 14 146 26 146 42 V66"/>
                <g transform="translate(120 38)">
                    <rect x="-11" y="-11" width="22" height="22" class="fill-t-accent/30"/>
                    <rect x="-11" y="-11" width="22" height="22" transform="rotate(45)" class="fill-t-accent/30"/>
                    <circle r="4" class="fill-t-primary/70" stroke="none"/>
                </g>
                <path d="M10 60 C30 50 50 50 70 58 M230 60 C210 50 190 50 170 58"/>
                @foreach ([40, 200] as $x)
                    <path d="M{{ $x }} 52 V60" stroke-width="0.7"/><path class="fill-t-accent/40" d="M{{ $x - 4 }} 60 h8 l-1 8 h-6z"/>
                @endforeach
                @break
            @case('wave')
                @foreach ([96, 120, 144] as $i => $x)
                    <path class="fill-t-accent/30" d="M{{ $x - 24 }} 60 A24 24 0 0 1 {{ $x + 24 }} 60Z"/>
                    <path d="M{{ $x - 24 }} 60 A24 24 0 0 1 {{ $x + 24 }} 60 M{{ $x - 16 }} 60 A16 16 0 0 1 {{ $x + 16 }} 60 M{{ $x - 8 }} 60 A8 8 0 0 1 {{ $x + 8 }} 60"/>
                @endforeach
                <path d="M10 50 C22 42 34 42 46 50 S70 58 72 50 M230 50 C218 42 206 42 194 50 S170 58 168 50"/>
                @break
            @case('dayak')
                <path class="fill-t-accent/25" d="M120 6 L136 36 L120 66 L104 36 Z"/>
                <path class="fill-t-primary/60" stroke="none" d="M120 26 L126 36 L120 46 L114 36 Z"/>
                @foreach ([[1, 104], [-1, 136]] as [$d, $x])
                    <path d="M{{ $x }} 36 C{{ $x - 20 * $d }} 36 {{ $x - 30 * $d }} 26 {{ $x - 28 * $d }} 16 C{{ $x - 26 * $d }} 8 {{ $x - 16 * $d }} 8 {{ $x - 16 * $d }} 16 C{{ $x - 16 * $d }} 21 {{ $x - 21 * $d }} 22 {{ $x - 22 * $d }} 19"/>
                    <path d="M{{ $x - 28 * $d }} 30 C{{ $x - 50 * $d }} 40 {{ $x - 64 * $d }} 34 {{ $x - 70 * $d }} 24 C{{ $x - 74 * $d }} 16 {{ $x - 66 * $d }} 12 {{ $x - 62 * $d }} 18"/>
                    <path d="M{{ $x - 70 * $d }} 44 H{{ $x - 94 * $d }}" stroke-width="0.8"/>
                @endforeach
                @break
            @case('toraja')
                <path d="M10 60 H230 M10 66 H230" stroke-width="0.8"/>
                <path class="fill-t-primary/20" d="M60 60 C80 30 100 22 120 22 C140 22 160 30 180 60 Z"/>
                <path d="M44 34 C70 50 96 22 120 20 C144 22 170 50 196 34" stroke-width="1.6"/>
                <circle cx="120" cy="42" r="13" class="fill-t-accent/30"/>
                <circle cx="120" cy="42" r="4.5" class="fill-t-primary/70" stroke="none"/>
                @foreach (range(0, 315, 45) as $a)
                    <path d="M{{ 120 + 15 * cos(deg2rad($a)) }} {{ 42 + 15 * sin(deg2rad($a)) }} L{{ 120 + 19 * cos(deg2rad($a)) }} {{ 42 + 19 * sin(deg2rad($a)) }}"/>
                @endforeach
                @foreach ([30, 46, 186, 202] as $x)
                    <path class="fill-t-accent/40" d="M{{ $x }} 52 h8 v8 h-8z"/>
                @endforeach
                @break
            @case('celestial')
                <path class="fill-t-accent/30" d="M130 12 A26 26 0 1 0 130 60 A30 30 0 0 1 130 12 Z"/>
                <path class="fill-t-accent" stroke="none" d="M138 28 L140 34 L146 36 L140 38 L138 44 L136 38 L130 36 L136 34 Z"/>
                @foreach ([[20, 50, 1.6], [44, 30, 2], [70, 44, 1.4], [86, 20, 1.8], [154, 20, 1.8], [170, 44, 1.4], [196, 30, 2], [220, 50, 1.6]] as [$x, $y, $r])
                    <circle class="fill-t-primary/60" stroke="none" cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}"/>
                @endforeach
                <path d="M20 50 L44 30 L70 44 L86 20 M220 50 L196 30 L170 44 L154 20" stroke-width="0.6" stroke-dasharray="2 3"/>
                @break
            @case('boho')
                @foreach ([[44, 'fill-t-accent/30'], [34, 'fill-t-primary/20'], [24, 'fill-t-soft'], [14, 'fill-t-accent/40']] as [$r, $cls])
                    <path class="{{ $cls }}" d="M{{ 120 - $r }} 64 A{{ $r }} {{ $r }} 0 0 1 {{ 120 + $r }} 64 Z"/>
                @endforeach
                @foreach ([[1, 72], [-1, 168]] as [$d, $x])
                    <path d="M{{ $x }} 64 C{{ $x - 14 * $d }} 46 {{ $x - 30 * $d }} 30 {{ $x - 50 * $d }} 24"/>
                    @foreach (range(1, 6) as $i)
                        <path d="M{{ $x - (8 * $i) * $d }} {{ 64 - 6.5 * $i }} l{{ -2 * $d }} -7 M{{ $x - (8 * $i) * $d }} {{ 64 - 6.5 * $i }} l{{ -7 * $d }} 1" stroke-width="0.8"/>
                    @endforeach
                @endforeach
                @break
            @case('geometric')
                <path d="M10 36 H86 M154 36 H230" stroke-width="1"/>
                <path d="M120 4 L152 36 L120 68 L88 36 Z"/>
                <path class="fill-t-accent/20" d="M120 14 L142 36 L120 58 L98 36 Z"/>
                <rect x="110" y="26" width="20" height="20" class="fill-t-primary/30"/>
                <circle cx="120" cy="36" r="3.5" class="fill-t-accent" stroke="none"/>
                <path d="M60 28 L68 36 L60 44 M180 28 L172 36 L180 44 M44 28 L52 36 L44 44 M196 28 L188 36 L196 44" stroke-width="0.9"/>
                @break
            @case('ribbon')
                <path d="M10 22 C40 34 70 14 96 30 M230 22 C200 34 170 14 144 30"/>
                <path class="fill-t-accent/30" d="M120 32 C100 12 84 14 86 30 C84 46 100 48 120 32 Z M120 32 C140 12 156 14 154 30 C156 46 140 48 120 32 Z"/>
                <path d="M100 26 C96 30 96 34 100 38 M140 26 C144 30 144 34 140 38" stroke-width="0.8"/>
                <path class="fill-t-accent/30" d="M116 36 C110 48 104 58 96 66 L104 64 L106 70 C112 60 116 50 118 38 Z M124 36 C130 48 136 58 144 66 L136 64 L134 70 C128 60 124 50 122 38 Z"/>
                <rect x="114" y="26" width="12" height="12" rx="4" class="fill-t-primary/60"/>
                @break
            @case('lace')
                <path d="M10 18 H230" stroke-width="0.8"/>
                @for ($x = 10; $x < 230; $x += 20)
                    @php $deep = abs($x + 10 - 120) < 30; @endphp
                    <path class="fill-t-accent/15" d="M{{ $x }} 18 A10 {{ $deep ? 20 : 12 }} 0 0 0 {{ $x + 20 }} 18"/>
                    <circle cx="{{ $x + 10 }}" cy="{{ $deep ? 30 : 24 }}" r="3"/>
                    <circle class="fill-t-accent" stroke="none" cx="{{ $x + 10 }}" cy="{{ $deep ? 44 : 34 }}" r="1.2"/>
                @endfor
                <circle cx="120" cy="54" r="5" class="fill-t-primary/40"/>
                @break
            @case('vine')
                <path d="M120 60 C110 44 96 30 72 26 C52 22 32 28 14 40 M120 60 C130 44 144 30 168 26 C188 22 208 28 226 40"/>
                <path d="M72 26 C68 16 76 8 84 10 M168 26 C172 16 164 8 156 10" stroke-width="0.8"/>
                @foreach ([[96, 30, -30], [48, 26, -10], [144, 30, 30], [192, 26, 10]] as [$x, $y, $r])
                    <ellipse class="fill-t-accent/30" cx="{{ $x }}" cy="{{ $y - 7 }}" rx="9" ry="4.5" transform="rotate({{ $r }} {{ $x }} {{ $y - 7 }})"/>
                    <ellipse class="fill-t-primary/15" cx="{{ $x + 4 }}" cy="{{ $y + 7 }}" rx="8" ry="4" transform="rotate({{ -$r }} {{ $x + 4 }} {{ $y + 7 }})"/>
                @endforeach
                <circle class="fill-t-accent/40" cx="120" cy="54" r="8"/>
                <circle class="fill-t-primary/70" stroke="none" cx="120" cy="54" r="3"/>
                @break
            @default
                <path d="M20 40 H100 M140 40 H220" stroke-width="0.8"/>
                <path d="M100 40 C108 28 114 28 120 40 C126 28 132 28 140 40"/>
                <path d="M100 40 C108 52 114 52 120 40 C126 52 132 52 140 40" stroke-width="0.7"/>
                <path class="fill-t-accent" stroke="none" d="M120 30 l4 4 l-4 4 l-4 -4z M20 40 l-3 -3 l-3 3 l3 3z M226 40 l-3 -3 l-3 3 l3 3z"/>
        @endswitch
        </g>
    </svg>
</div>
