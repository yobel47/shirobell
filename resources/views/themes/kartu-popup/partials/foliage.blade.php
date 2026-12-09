{{-- Pop-up layer: a hedge of paper leaves and flowers. --}}
<svg viewBox="0 0 300 90" class="{{ $class ?? '' }}" aria-hidden="true">
    @foreach ([[10, 70, -30], [36, 58, -15], [62, 66, 20], [92, 54, -25], [120, 68, 10], [150, 56, -5], [180, 66, 25], [208, 54, -20], [238, 68, 15], [264, 58, 30], [290, 70, 40]] as [$lx, $ly, $rot])
        <ellipse cx="{{ $lx }}" cy="{{ $ly }}" rx="22" ry="9" transform="rotate({{ $rot - 50 }} {{ $lx }} {{ $ly }})" fill="var(--color-pu-deep)" opacity="0.9"/>
        <ellipse cx="{{ $lx + 8 }}" cy="{{ $ly + 6 }}" rx="20" ry="8" transform="rotate({{ $rot + 40 }} {{ $lx + 8 }} {{ $ly + 6 }})" fill="var(--color-pu-deep)" opacity="0.65"/>
    @endforeach
    <path d="M0 90 V72 Q20 60 40 72 Q60 58 80 70 Q100 56 120 70 Q140 58 160 70 Q180 56 200 70 Q220 58 240 70 Q260 56 280 70 Q292 62 300 68 V90Z" fill="var(--color-pu-deep)"/>
    @foreach ([[30, 48, 11, 'var(--color-pu-rose)'], [74, 40, 9, 'var(--color-pu-blush)'], [118, 46, 12, 'var(--pu-petal)'], [168, 38, 10, 'var(--color-pu-rose)'], [214, 46, 11, 'var(--color-pu-blush)'], [258, 40, 9, 'var(--pu-petal)'], [282, 54, 7, 'var(--color-pu-rose)'], [8, 58, 7, 'var(--pu-petal)']] as [$fx, $fy, $fr, $ff])
        @include('themes.kartu-popup.partials.flower', ['x' => $fx, 'y' => $fy, 'r' => $fr, 'fill' => $ff])
    @endforeach
</svg>
