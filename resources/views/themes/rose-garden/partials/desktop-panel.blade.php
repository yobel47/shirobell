{{--
    Desktop backdrop (lg and up), like the engine themes: a fixed panel beside
    the phone-width invitation column, which sits on the right. Mobile is unchanged.
--}}
<aside class="fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden bg-rg-blush text-rg-ink lg:flex" aria-hidden="true">
    @if ($coverUrl)
        <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
    @endif
    <div class="absolute inset-0 bg-[radial-gradient(70%_60%_at_50%_40%,var(--color-rg-cream),transparent_75%)]"></div>
    <div class="absolute inset-8 border border-rg-gold/40"></div>
    <div class="absolute inset-11 border border-rg-gold/20"></div>

    <div class="relative m-auto flex max-w-xl flex-col items-center px-10 text-center">
        <div class="rg-arch h-[38vh] w-[26vh] overflow-hidden border-4 border-white bg-rg-cream shadow-xl">
            @if ($coverUrl)
                <img src="{{ $coverUrl }}" alt="" class="h-full w-full object-cover">
            @endif
        </div>
        <p class="mt-10 text-xs font-medium tracking-[0.45em] text-rg-gold uppercase">The Wedding of</p>
        <p class="tc-title mt-3 font-script text-6xl leading-tight text-rg-deep xl:text-7xl">{{ $groom }} <span class="text-rg-gold">&amp;</span> {{ $bride }}</p>
        @if ($dateLabel)
            <p class="tc-num mt-4 text-sm tracking-[0.3em] text-rg-ink/80 uppercase">{{ $dateLabel }}</p>
        @endif
        @if ($countdownTarget)
            <div class="mt-9 grid grid-cols-4 gap-3"
                 x-data="{
                    target: new Date('{{ $countdownTarget }}').getTime(), d: 0, h: 0, m: 0, s: 0,
                    tick() {
                        const diff = Math.max(0, this.target - Date.now());
                        this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24;
                        this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60;
                    },
                    init() { this.tick(); setInterval(() => this.tick(), 1000); },
                 }">
                @foreach (['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'] as $unit => $label)
                    <div class="w-20 rounded-2xl border border-rg-gold/30 bg-rg-cream/70 py-3">
                        <p class="tc-num font-serif text-3xl font-semibold text-rg-deep" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                        <p class="mt-1 text-[10px] tracking-[0.2em] text-rg-ink/80 uppercase">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</aside>
