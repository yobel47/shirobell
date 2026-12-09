{{-- Pop-up layer: a paper arch with flowers along its crown. --}}
<svg viewBox="0 0 200 210" class="{{ $class ?? '' }}" aria-hidden="true">
    <path d="M6 210 V70 Q6 6 100 6 Q194 6 194 70 V210 H160 V92 A60 60 0 0 0 40 92 V210Z" fill="var(--pu-paper)"/>
    <path d="M14 210 V72 Q14 14 100 14 Q186 14 186 72 V210 M152 210 V92 A52 52 0 0 0 48 92 V210" fill="none" stroke="var(--color-pu-gold)" stroke-width="1.2" opacity="0.8"/>
    @foreach ([[30, 40, -40], [170, 40, 40], [100, 12, 0], [62, 18, -20], [138, 18, 20]] as [$lx, $ly, $rot])
        <ellipse cx="{{ $lx }}" cy="{{ $ly }}" rx="16" ry="6" transform="rotate({{ $rot - 20 }} {{ $lx }} {{ $ly }})" fill="var(--color-pu-deep)" opacity="0.85"/>
        <ellipse cx="{{ $lx + 6 }}" cy="{{ $ly + 4 }}" rx="13" ry="5" transform="rotate({{ $rot + 30 }} {{ $lx + 6 }} {{ $ly + 4 }})" fill="var(--color-pu-deep)" opacity="0.6"/>
    @endforeach
    @include('themes.kartu-popup.partials.flower', ['x' => 100, 'y' => 10, 'r' => 11, 'fill' => 'var(--color-pu-rose)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 70, 'y' => 16, 'r' => 7, 'fill' => 'var(--color-pu-blush)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 130, 'y' => 16, 'r' => 7, 'fill' => 'var(--pu-petal)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 24, 'y' => 52, 'r' => 9, 'fill' => 'var(--pu-petal)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 176, 'y' => 52, 'r' => 9, 'fill' => 'var(--color-pu-rose)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 40, 'y' => 30, 'r' => 6, 'fill' => 'var(--color-pu-rose)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 160, 'y' => 30, 'r' => 6, 'fill' => 'var(--color-pu-blush)'])
</svg>
