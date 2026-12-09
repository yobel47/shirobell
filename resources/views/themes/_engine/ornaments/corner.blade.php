{{--
    Top-left corner ornament (viewBox 0 0 120 120), drawn for each ornament
    family. corners.blade.php mirrors it into the other three corners.
    Colors come from the theme tokens, so every variant recolors it.
--}}
<g fill="none" class="stroke-t-accent" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
@switch($family)
    @case('floral')
        <path d="M44 19 C68 13 94 9 118 7"/>
        <path d="M19 44 C13 68 9 94 7 118"/>
        <path class="fill-t-accent/25" d="M60 14 C67 4 80 3 87 6 C80 13 70 16 60 14Z"/>
        <path class="fill-t-accent/25" d="M88 10 C96 17 105 17 112 13 C105 6 95 5 88 10Z"/>
        <path class="fill-t-accent/25" d="M74 12 C79 20 88 23 95 21 C90 14 82 11 74 12Z"/>
        <path class="fill-t-accent/25" d="M14 60 C4 67 3 80 6 87 C13 80 16 70 14 60Z"/>
        <path class="fill-t-accent/25" d="M10 88 C17 96 17 105 13 112 C6 105 5 95 10 88Z"/>
        <path class="fill-t-accent/25" d="M12 74 C20 79 23 88 21 95 C14 90 11 82 12 74Z"/>
        <path class="fill-t-accent/30" d="M27 6 C40 4 51 14 49 25 C58 31 52 47 39 47 C33 56 16 52 14 39 C3 35 5 18 17 15 C19 9 23 6 27 6Z"/>
        <path d="M30 18 C38 17 41 25 36 30 C32 34 25 31 26 25 C27 21 31 21 32 24"/>
        <path d="M21 21 C17 30 21 41 32 42 C41 43 46 36 45 29"/>
        <path d="M25 13 C34 11 43 15 45 22"/>
        <path d="M16 27 C14 34 16 41 21 44"/>
        <circle class="fill-t-accent/30" cx="57" cy="23" r="7.5"/>
        <path d="M54 22 C56 18 61 19 61 23 C61 26 56 27 55 24"/>
        <circle class="fill-t-accent/30" cx="23" cy="57" r="7.5"/>
        <path d="M22 54 C18 56 19 61 23 61 C26 61 27 56 24 55"/>
        <g class="fill-t-primary/60" stroke="none">
            <circle cx="100" cy="20" r="1.8"/><circle cx="105" cy="23" r="1.3"/><circle cx="96" cy="24" r="1.2"/>
            <circle cx="20" cy="100" r="1.8"/><circle cx="23" cy="105" r="1.3"/><circle cx="24" cy="96" r="1.2"/>
            <circle cx="47" cy="47" r="1.6"/>
        </g>
        @break
    @case('leaf')
        <path d="M4 4 C34 9 70 8 117 4"/>
        <path d="M4 4 C9 34 8 70 4 117"/>
        @foreach ([[26, 11, -24], [44, 1, 22], [62, 11, -18], [80, 2, 20], [98, 9, -14]] as [$x, $y, $r])
            <ellipse class="fill-t-accent/30" cx="{{ $x }}" cy="{{ $y + 2 }}" rx="8" ry="4.6" transform="rotate({{ $r }} {{ $x }} {{ $y + 2 }})"/>
            <ellipse class="fill-t-accent/30" cx="{{ $y + 2 }}" cy="{{ $x }}" rx="4.6" ry="8" transform="rotate({{ -$r }} {{ $y + 2 }} {{ $x }})"/>
        @endforeach
        <path class="fill-t-primary/15" d="M6 6 C27 10 40 23 42 42 C23 40 10 27 6 6Z"/>
        <path d="M6 6 L42 42 M16 16 L26 12 M24 24 L36 22 M16 16 L12 26 M24 24 L22 36"/>
        <path class="fill-t-accent/30" d="M9 6 C26 2 43 6 53 17 C38 19 21 15 9 6Z"/>
        <path class="fill-t-accent/30" d="M6 9 C2 26 6 43 17 53 C19 38 15 21 6 9Z"/>
        @break
    @case('kawung')
        <path d="M2 2 H118 M2 2 V118" stroke-width="1.6"/>
        <path d="M8 8 H118 M8 8 V118" stroke-width="0.6"/>
        @foreach ([[32, 32, 1], [72, 18, 0.45], [100, 18, 0.45], [18, 72, 0.45], [18, 100, 0.45]] as [$cx, $cy, $s])
            <g transform="translate({{ $cx }} {{ $cy }}) scale({{ $s }})">
                <g class="fill-t-accent/25">
                    <ellipse cx="0" cy="-13" rx="8" ry="12"/><ellipse cx="0" cy="13" rx="8" ry="12"/>
                    <ellipse cx="-13" cy="0" rx="12" ry="8"/><ellipse cx="13" cy="0" rx="12" ry="8"/>
                </g>
                <g class="fill-t-primary/70" stroke="none">
                    <circle cx="0" cy="0" r="3"/><circle cx="0" cy="-14" r="1.8"/><circle cx="0" cy="14" r="1.8"/><circle cx="-14" cy="0" r="1.8"/><circle cx="14" cy="0" r="1.8"/>
                </g>
            </g>
        @endforeach
        <path d="M50 50 l5 -5 l5 5 l-5 5z" class="fill-t-accent/40"/>
        @break
    @case('parang')
        <path d="M2 2 H118 M2 2 V118" stroke-width="1.6"/>
        <path d="M2 74 L74 2 M2 44 L44 2"/>
        @foreach ([[0, 0], [16, -16], [32, -32]] as [$dx, $dy])
            <g transform="translate({{ $dx }} {{ $dy }})">
                <path class="fill-t-accent/30" d="M8 64 C16 50 30 50 36 38 C27 43 17 43 8 64Z"/>
                <path class="fill-t-primary/20" d="M14 70 C22 58 34 58 40 46"/>
                <circle class="fill-t-primary/70" stroke="none" cx="26" cy="62" r="2"/>
            </g>
        @endforeach
        <path class="fill-t-accent/30" d="M56 56 l4 -4 l4 4 l-4 4z M86 26 l3 -3 l3 3 l-3 3z M26 86 l3 -3 l3 3 l-3 3z"/>
        <path d="M84 10 C92 4 104 6 116 4 M10 84 C4 92 6 104 4 116" stroke-width="0.7"/>
        @break
    @case('cloud')
        <path class="fill-t-primary/10" stroke="none" d="M0 0 H70 C66 12 56 14 50 20 C44 28 34 26 28 32 C22 40 14 38 8 46 C4 54 0 58 0 70Z"/>
        @foreach ([[62, 'stroke-t-primary/25', 7], [50, 'stroke-t-accent/40', 5], [38, 'stroke-t-primary/20', 4]] as [$r, $cls, $w])
            @php $k = $r / 62; @endphp
            <path class="{{ $cls }}" stroke-width="{{ $w }}" d="M2 {{ 62 * $k }} C6 {{ 50 * $k }} {{ 18 * $k }} {{ 50 * $k }} {{ 20 * $k }} {{ 57 * $k }} C20 {{ 42 * $k }} {{ 34 * $k }} {{ 38 * $k }} {{ 38 * $k }} {{ 46 * $k }} C38 {{ 32 * $k }} {{ 52 * $k }} {{ 26 * $k }} {{ 56 * $k }} {{ 36 * $k }} C56 {{ 20 * $k }} {{ 64 * $k }} {{ 14 * $k }} {{ 64 * $k }} 2"/>
        @endforeach
        <path d="M2 62 C6 50 18 50 20 57 C20 42 34 38 38 46 C38 32 52 26 56 36 C56 20 64 14 64 2"/>
        <path d="M2 38 C5 31 11 31 12 35 C12 26 21 23 23 28 C23 20 32 16 34 22 C35 12 39 9 40 2"/>
        <path class="fill-t-accent/30" d="M78 14 C74 6 84 2 90 8 C96 2 106 6 102 14 C108 18 102 26 96 22 C90 26 80 24 82 18 C76 18 74 16 78 14Z"/>
        <path d="M84 14 C84 10 90 10 90 14 C90 17 86 17 86 15"/>
        <path class="fill-t-accent/30" d="M14 78 C6 74 2 84 8 90 C2 96 6 106 14 102 C18 108 26 102 22 96 C26 90 24 80 18 82 C18 76 16 74 14 78Z"/>
        <path d="M14 84 C10 84 10 90 14 90 C17 90 17 86 15 86"/>
        @break
    @case('lotus')
        <path d="M2 2 H118 M2 2 V118" stroke-width="0.8"/>
        <g transform="rotate(45 30 30)">
            <path class="fill-t-accent/30" d="M30 6 C38 16 38 32 30 44 C22 32 22 16 30 6Z"/>
            <path class="fill-t-accent/25" d="M30 44 C18 40 10 28 12 16 C22 20 28 32 30 44Z M30 44 C42 40 50 28 48 16 C38 20 32 32 30 44Z"/>
            <path class="fill-t-accent/25" d="M30 46 C14 48 4 40 2 30 C14 30 24 36 30 46Z M30 46 C46 48 56 40 58 30 C46 30 36 36 30 46Z"/>
            <path d="M30 14 V40"/>
        </g>
        @foreach ([56, 84] as $x)
            <path d="M{{ $x }} 8 C{{ $x + 10 }} 0 {{ $x + 22 }} 6 {{ $x + 20 }} 14 C{{ $x + 18 }} 20 {{ $x + 10 }} 18 {{ $x + 12 }} 13"/>
            <path d="M8 {{ $x }} C0 {{ $x + 10 }} 6 {{ $x + 22 }} 14 {{ $x + 20 }} C20 {{ $x + 18 }} 18 {{ $x + 10 }} 13 {{ $x + 12 }}"/>
            <circle class="fill-t-primary/60" stroke="none" cx="{{ $x + 15 }}" cy="14" r="1.6"/>
            <circle class="fill-t-primary/60" stroke="none" cx="14" cy="{{ $x + 15 }}" r="1.6"/>
        @endforeach
        @break
    @case('tenun')
        <rect x="2" y="2" width="22" height="22" class="fill-t-primary/30"/>
        <path d="M13 13 m-6 0 a6 6 0 1 0 12 0 a4 4 0 1 0 -8 0 a2 2 0 1 0 4 0" class="stroke-t-on"/>
        @for ($x = 24; $x < 118; $x += 12)
            <path class="{{ ($x / 12) % 2 ? 'fill-t-primary/35' : 'fill-t-accent/30' }}" d="M{{ $x }} 2 L{{ $x + 6 }} 13 L{{ $x + 12 }} 2Z"/>
            <path class="{{ ($x / 12) % 2 ? 'fill-t-primary/35' : 'fill-t-accent/30' }}" d="M2 {{ $x }} L13 {{ $x + 6 }} L2 {{ $x + 12 }}Z"/>
        @endfor
        <path d="M24 13 H118 M13 24 V118" stroke-width="0.7"/>
        @for ($x = 30; $x < 118; $x += 8)
            <circle class="fill-t-accent/70" stroke="none" cx="{{ $x }}" cy="19" r="1"/>
            <circle class="fill-t-accent/70" stroke="none" cx="19" cy="{{ $x }}" r="1"/>
        @endfor
        <path d="M2 24 H24 V2" stroke-width="1.6"/>
        @break
    @case('songket')
        <path d="M2 2 H118 M2 2 V118" stroke-width="1.6"/>
        @for ($x = 28; $x < 112; $x += 16)
            <path class="fill-t-accent/30" d="M{{ $x }} 4 L{{ $x + 8 }} 26 L{{ $x + 16 }} 4Z"/>
            <path class="fill-t-primary/30" stroke="none" d="M{{ $x + 4 }} 4 L{{ $x + 8 }} 15 L{{ $x + 12 }} 4Z"/>
            <path class="fill-t-accent/30" d="M4 {{ $x }} L26 {{ $x + 8 }} L4 {{ $x + 16 }}Z"/>
            <path class="fill-t-primary/30" stroke="none" d="M4 {{ $x + 4 }} L15 {{ $x + 8 }} L4 {{ $x + 12 }}Z"/>
        @endfor
        <path class="fill-t-accent/30" d="M16 2 L30 16 L16 30 L2 16Z"/>
        <path class="fill-t-primary/50" stroke="none" d="M16 9 L23 16 L16 23 L9 16Z"/>
        <path d="M28 28 L40 40 M40 40 l4 -4 l4 4 l-4 4z" class="fill-t-accent/40"/>
        @break
    @case('deco')
        <path d="M2 2 H118 M2 2 V118" stroke-width="1.6"/>
        <path d="M10 10 H96 M10 10 V96"/>
        <path d="M18 18 H64 M18 18 V64" stroke-width="0.7"/>
        <path d="M2 40 A38 38 0 0 0 40 2"/>
        <path d="M2 30 A28 28 0 0 0 30 2" class="fill-t-accent/25"/>
        <path d="M2 2 L28 28 M2 2 L14 30 M2 2 L30 14" stroke-width="0.7"/>
        <path d="M64 18 V26 H72 V34 M18 64 H26 V72 H34" stroke-width="0.8"/>
        <path class="fill-t-accent" stroke="none" d="M96 10 l3 -3 l3 3 l-3 3z M10 96 l-3 3 l3 3 l3 -3z"/>
        <path class="fill-t-accent/60" stroke="none" d="M72 34 l2 -2 l2 2 l-2 2z M34 72 l-2 2 l2 2 l2 -2z"/>
        @break
    @case('star')
        <path d="M2 2 H118 M2 2 V118" stroke-width="1.4"/>
        <path d="M8 8 H118 M8 8 V118" stroke-width="0.6"/>
        <g transform="translate(30 30)">
            <rect x="-14" y="-14" width="28" height="28" class="fill-t-accent/30"/>
            <rect x="-14" y="-14" width="28" height="28" transform="rotate(45)" class="fill-t-accent/30"/>
            <circle r="7" class="fill-t-accent/30"/>
            <circle r="2.5" class="fill-t-primary/70" stroke="none"/>
        </g>
        @foreach ([60, 90] as $x)
            <path d="M{{ $x - 12 }} 8 C{{ $x - 12 }} 18 {{ $x - 6 }} 22 {{ $x }} 22 C{{ $x + 6 }} 22 {{ $x + 12 }} 18 {{ $x + 12 }} 8"/>
            <path d="M8 {{ $x - 12 }} C18 {{ $x - 12 }} 22 {{ $x - 6 }} 22 {{ $x }} C22 {{ $x + 6 }} 18 {{ $x + 12 }} 8 {{ $x + 12 }}"/>
            <g transform="translate({{ $x }} 14) scale(.25)"><rect x="-12" y="-12" width="24" height="24" class="fill-t-accent/40"/><rect x="-12" y="-12" width="24" height="24" transform="rotate(45)" class="fill-t-accent/40"/></g>
            <g transform="translate(14 {{ $x }}) scale(.25)"><rect x="-12" y="-12" width="24" height="24" class="fill-t-accent/40"/><rect x="-12" y="-12" width="24" height="24" transform="rotate(45)" class="fill-t-accent/40"/></g>
        @endforeach
        @break
    @case('wave')
        @foreach ([[0, 0], [24, 0], [0, 24]] as [$dx, $dy])
            <g transform="translate({{ $dx }} {{ $dy }})">
                <path class="fill-t-accent/30" d="M0 24 A24 24 0 0 1 48 24 Z"/>
                <path d="M0 24 A24 24 0 0 1 48 24 M6 24 A18 18 0 0 1 42 24 M12 24 A12 12 0 0 1 36 24 M18 24 A6 6 0 0 1 30 24"/>
            </g>
        @endforeach
        <path d="M72 8 C80 2 88 2 96 8 S112 14 118 8 M8 72 C2 80 2 88 8 96 S14 112 8 118"/>
        <path d="M76 16 C82 12 88 12 94 16 M16 76 C12 82 12 88 16 94" stroke-width="0.7"/>
        <circle class="fill-t-primary/50" stroke="none" cx="62" cy="40" r="2"/><circle class="fill-t-primary/50" stroke="none" cx="40" cy="62" r="2"/>
        @break
    @case('dayak')
        <path d="M2 2 H118 M2 2 V118" stroke-width="1.6"/>
        <path class="fill-t-accent/25" d="M6 6 L40 14 L30 30 L14 40 Z"/>
        <path d="M30 30 C44 44 58 40 60 28 C62 18 52 14 46 20 C42 25 46 31 51 28"/>
        <path d="M30 30 C44 44 40 58 28 60 C18 62 14 52 20 46 C25 42 31 46 28 51"/>
        <path d="M40 14 C58 10 76 16 84 8 C88 4 96 6 94 12 C92 16 87 15 88 12"/>
        <path d="M14 40 C10 58 16 76 8 84 C4 88 6 96 12 94 C16 92 15 87 12 88"/>
        <path class="fill-t-primary/60" stroke="none" d="M22 22 l4 -4 l4 4 l-4 4z"/>
        @foreach ([104, 112] as $x)
            <path class="fill-t-accent/50" stroke="none" d="M{{ $x }} 8 l3 3 l-3 3 l-3 -3z"/>
            <path class="fill-t-accent/50" stroke="none" d="M8 {{ $x }} l3 3 l-3 3 l-3 -3z"/>
        @endforeach
        @break
    @case('toraja')
        <path d="M2 2 H118 M2 2 V118" stroke-width="1.6"/>
        <path d="M8 8 H118 M8 8 V118" stroke-width="0.6"/>
        <rect x="8" y="8" width="44" height="44" class="fill-t-primary/15"/>
        <circle cx="30" cy="30" r="13" class="fill-t-accent/25"/>
        <circle cx="30" cy="30" r="4.5" class="fill-t-primary/70" stroke="none"/>
        @foreach (range(0, 315, 45) as $a)
            <path d="M{{ 30 + 15 * cos(deg2rad($a)) }} {{ 30 + 15 * sin(deg2rad($a)) }} L{{ 30 + 20 * cos(deg2rad($a)) }} {{ 30 + 20 * sin(deg2rad($a)) }}"/>
        @endforeach
        @for ($x = 58; $x < 118; $x += 12)
            <path class="{{ intdiv($x - 58, 12) % 2 ? 'fill-t-accent/40' : 'fill-t-primary/30' }}" d="M{{ $x }} 12 h8 v8 h-8z M12 {{ $x }} h8 v8 h-8z"/>
        @endfor
        @break
    @case('celestial')
        <path d="M4 4 C30 6 70 4 116 2 M4 4 C6 30 4 70 2 116" stroke-width="0.8"/>
        <path class="fill-t-accent/30" d="M42 12 A22 22 0 1 0 42 52 A16 16 0 1 1 42 12 Z"/>
        <path class="fill-t-accent" stroke="none" d="M54 26 L56 32 L62 34 L56 36 L54 42 L52 36 L46 34 L52 32 Z"/>
        <g class="fill-t-primary/60" stroke="none">
            @foreach ([[78, 14, 1.8], [96, 22, 1.2], [110, 10, 1.5], [14, 78, 1.8], [22, 96, 1.2], [10, 110, 1.5], [64, 60, 1.2]] as [$x, $y, $r])
                <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}"/>
            @endforeach
        </g>
        <path d="M78 14 L96 22 L110 10 M14 78 L22 96 L10 110" stroke-width="0.5" stroke-dasharray="2 2"/>
        <path class="fill-t-accent/60" stroke="none" d="M86 40 L87 43 L90 44 L87 45 L86 48 L85 45 L82 44 L85 43 Z"/>
        @break
    @case('boho')
        @foreach ([[0, 'fill-t-accent/30'], [10, 'fill-t-primary/20'], [20, 'fill-t-soft']] as [$i, $cls])
            <path class="{{ $cls }}" d="M2 {{ 58 - $i }} A{{ 56 - $i }} {{ 56 - $i }} 0 0 0 {{ 58 - $i }} 2 L2 2 Z"/>
        @endforeach
        <path d="M2 58 A56 56 0 0 0 58 2 M2 48 A46 46 0 0 0 48 2 M2 38 A36 36 0 0 0 38 2"/>
        @foreach ([[58, 2, 96, 18], [2, 58, 18, 96]] as [$x1, $y1, $x2, $y2])
            <path d="M{{ $x1 }} {{ $y1 + 8 }} C{{ ($x1 + $x2) / 2 }} {{ ($y1 + $y2) / 2 + 6 }} {{ $x2 }} {{ $y2 }} {{ $x2 + 14 }} {{ $y2 + 2 }}"/>
        @endforeach
        @foreach (range(0, 6) as $i)
            <path d="M{{ 66 + $i * 6 }} {{ 12 + $i * 1.8 }} l4 -7" stroke-width="0.8"/>
            <path d="M{{ 12 + $i * 1.8 }} {{ 66 + $i * 6 }} l-7 4" stroke-width="0.8"/>
        @endforeach
        <circle class="fill-t-accent" stroke="none" cx="8" cy="8" r="3"/>
        @break
    @case('geometric')
        <path d="M2 2 H118 M2 2 V118" stroke-width="1.4"/>
        <path d="M2 2 L56 56"/>
        <rect x="14" y="14" width="30" height="30" class="fill-t-accent/20"/>
        <path d="M29 6 L52 29 L29 52 L6 29 Z"/>
        <circle cx="29" cy="29" r="5" class="fill-t-primary/60" stroke="none"/>
        <path d="M60 10 H100 M10 60 V100" stroke-width="0.8"/>
        <path d="M60 18 H86 M18 60 V86" stroke-width="0.6"/>
        <path class="fill-t-accent/60" stroke="none" d="M100 10 l4 -4 l4 4 l-4 4z M10 100 l-4 4 l4 4 l4 -4z"/>
        <circle cx="70" cy="70" r="6" class="fill-t-accent/20"/>
        @break
    @case('ribbon')
        <path d="M4 4 C30 14 64 4 116 6 M4 4 C14 30 4 64 6 116"/>
        <path class="fill-t-accent/30" d="M30 30 C14 12 4 16 8 26 C4 36 14 40 30 30 Z M30 30 C12 14 16 4 26 8 C36 4 40 14 30 30 Z"/>
        <path d="M30 30 C42 44 50 56 48 70 M30 30 C44 42 56 50 70 48"/>
        <path class="fill-t-accent/30" d="M48 70 l-5 8 l6 -2 l2 6 z M70 48 l8 -5 l-2 6 l6 2 z"/>
        <circle class="fill-t-primary/70" stroke="none" cx="30" cy="30" r="4"/>
        @foreach ([84, 100] as $x)
            <circle class="fill-t-accent/60" stroke="none" cx="{{ $x }}" cy="8" r="1.8"/>
            <circle class="fill-t-accent/60" stroke="none" cx="8" cy="{{ $x }}" r="1.8"/>
        @endforeach
        @break
    @case('lace')
        <path class="fill-t-soft/70" stroke="none" d="M0 0 H70 C64 10 56 14 48 20 C36 30 30 36 20 48 C14 56 10 64 0 70 Z"/>
        @for ($i = 0; $i < 6; $i++)
            @php $t = $i / 5; $x = 70 - 50 * $t; $y = 50 * $t; @endphp
            <circle cx="{{ $x }}" cy="{{ $y }}" r="7" class="fill-t-accent/15"/>
            <circle cx="{{ $y }}" cy="{{ $x }}" r="7" class="fill-t-accent/15"/>
        @endfor
        <path d="M70 0 C64 10 56 14 48 20 C36 30 30 36 20 48 C14 56 10 64 0 70"/>
        <path d="M2 2 H118 M2 2 V118" stroke-width="0.6"/>
        <g transform="translate(24 24)">
            <circle r="12" class="fill-t-accent/20"/>
            @foreach (range(0, 300, 60) as $a)
                <circle cx="{{ 12 * cos(deg2rad($a)) }}" cy="{{ 12 * sin(deg2rad($a)) }}" r="4"/>
            @endforeach
            <circle r="3" class="fill-t-primary/60" stroke="none"/>
        </g>
        @for ($x = 82; $x < 118; $x += 8)
            <circle class="fill-t-accent/70" stroke="none" cx="{{ $x }}" cy="6" r="1"/>
            <circle class="fill-t-accent/70" stroke="none" cx="6" cy="{{ $x }}" r="1"/>
        @endfor
        @break
    @case('vine')
        <path d="M4 4 C40 10 70 2 117 8"/>
        <path d="M4 4 C10 40 2 70 8 117"/>
        <path d="M20 20 C36 12 44 30 60 22 C70 17 72 8 66 6 M20 20 C12 36 30 44 22 60 C17 70 8 72 6 66"/>
        @foreach ([[34, 6, 1], [64, 6, 1], [94, 8, 1]] as [$x, $y, $d])
            <path class="fill-t-accent/30" d="M{{ $x }} {{ $y }} C{{ $x + 3 }} {{ $y + 10 }} {{ $x + 12 }} {{ $y + 12 }} {{ $x + 14 }} {{ $y + 9 }} C{{ $x + 11 }} {{ $y + 3 }} {{ $x + 5 }} {{ $y }} {{ $x }} {{ $y }}Z"/>
            <path class="fill-t-accent/30" d="M{{ $y }} {{ $x }} C{{ $y + 10 }} {{ $x + 3 }} {{ $y + 12 }} {{ $x + 12 }} {{ $y + 9 }} {{ $x + 14 }} C{{ $y + 3 }} {{ $x + 11 }} {{ $y }} {{ $x + 5 }} {{ $y }} {{ $x }}Z"/>
        @endforeach
        <circle class="fill-t-accent/40" cx="20" cy="20" r="7"/>
        <circle class="fill-t-primary/60" stroke="none" cx="20" cy="20" r="2.5"/>
        <g class="fill-t-primary/50" stroke="none"><circle cx="66" cy="6" r="1.6"/><circle cx="6" cy="66" r="1.6"/></g>
        @break
    @default
        <path d="M2 40 V2 H40" stroke-width="1.4"/>
        <path d="M9 56 V9 H56" stroke-width="0.6"/>
        <path d="M9 9 C22 22 34 16 30 9 C26 3 18 8 22 14"/>
        <path d="M56 9 C70 9 78 4 92 6 M9 56 C9 70 4 78 6 92" stroke-width="0.7"/>
        <path class="fill-t-accent" stroke="none" d="M40 2 l3 -2 l3 2 l-3 2z M2 40 l-2 3 l2 3 l2 -3z"/>
@endswitch
</g>
