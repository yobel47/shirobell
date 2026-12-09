@php
    $nickname = $invitation->{$side.'_nickname'};
    $fullname = $invitation->{$side.'_fullname'} ?: $nickname;
    $childOrder = $invitation->{$side.'_child_order'};
    $father = $invitation->{$side.'_father'};
    $mother = $invitation->{$side.'_mother'};
    $instagram = $invitation->{$side.'_instagram'};
@endphp
<div {!! $reveal($from ?? '') !!}>
    <div x-data="gsTilt(7)" x-on:pointermove="move($event)" x-on:pointerleave="leave()"
         class="gs-tilt rounded-[2rem] bg-white px-6 pt-8 pb-8 shadow-[0_24px_50px_-30px_rgb(43_26_23/0.5)]">
        <div class="gs-pop relative mx-auto w-44">
            <div class="gs-arch-ring absolute -inset-2 border border-gs-rose/40"></div>
            <div class="gs-arch relative h-56 w-44 overflow-hidden bg-gs-blush">
                @if ($photo)
                    <img src="{{ $photo }}" alt="Foto {{ $fullname }}" class="h-full w-full object-cover" loading="lazy">
                @else
                    <div class="flex h-full items-center justify-center font-serif text-7xl text-gs-rose italic">{{ mb_substr((string) $nickname, 0, 1) }}</div>
                @endif
            </div>
        </div>
        <p class="mt-7 text-[10px] font-semibold tracking-[0.3em] text-gs-rose uppercase">{{ $side === 'groom' ? 'Mempelai Pria' : 'Mempelai Wanita' }}</p>
        <h3 class="mt-1 font-serif text-[2.6rem] leading-tight text-gs-deep italic">{{ $nickname }}</h3>
        <p class="tc-title font-serif text-lg font-semibold text-gs-ink">{{ $fullname }}</p>
        @if ($father || $mother)
            <p class="mt-3 text-sm leading-relaxed text-gs-ink/80">
                {{ $childOrder ?: ($side === 'groom' ? 'Putra dari' : 'Putri dari') }}<br>
                {{ $father }}@if ($father && $mother) &amp; @endif{{ $mother }}
            </p>
        @endif
        @if ($instagram)
            <a href="https://instagram.com/{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="tc-btn-outline mt-5 px-4 py-2"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>{{ '@'.$instagram }}</a>
        @endif
    </div>
</div>
