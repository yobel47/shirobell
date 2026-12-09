{{-- A cluster of paper flowers and leaves. --}}
<svg viewBox="0 0 120 80" class="{{ $class ?? '' }}" aria-hidden="true">
    <ellipse cx="22" cy="52" rx="20" ry="8" transform="rotate(-28 22 52)" fill="var(--color-pu-deep)" opacity="0.85"/>
    <ellipse cx="98" cy="50" rx="20" ry="8" transform="rotate(30 98 50)" fill="var(--color-pu-deep)" opacity="0.85"/>
    <ellipse cx="60" cy="66" rx="18" ry="7" transform="rotate(-8 60 66)" fill="var(--color-pu-deep)" opacity="0.7"/>
    <ellipse cx="40" cy="22" rx="14" ry="6" transform="rotate(-50 40 22)" fill="var(--color-pu-deep)" opacity="0.6"/>
    @include('themes.kartu-popup.partials.flower', ['x' => 60, 'y' => 40, 'r' => 15, 'fill' => 'var(--color-pu-rose)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 32, 'y' => 44, 'r' => 10, 'fill' => 'var(--color-pu-blush)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 88, 'y' => 42, 'r' => 11, 'fill' => 'var(--pu-petal)'])
    @include('themes.kartu-popup.partials.flower', ['x' => 74, 'y' => 18, 'r' => 7, 'fill' => 'var(--color-pu-blush)'])
</svg>
