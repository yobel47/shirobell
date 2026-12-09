{{--
    Desktop backdrop (lg and up), like the engine themes: a fixed panel beside
    the phone-width invitation column, which sits on the right. Mobile is unchanged.
--}}
<aside class="fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden bg-gs-deep text-gs-cream lg:flex" aria-hidden="true">
    @if ($coverUrl)
        <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-40">
    @endif
    <div class="absolute inset-0 bg-[radial-gradient(70%_60%_at_50%_40%,color-mix(in_oklab,var(--color-gs-rose)_45%,transparent),transparent_75%)]"></div>
    <div class="gs-grain absolute inset-0"></div>
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        @foreach ($embers as $e)
            <span class="gs-ember" style="--x: {{ $e['x'] }}; --s: {{ $e['s'] }}; --d: {{ $e['d'] }}; --w: -{{ $e['w'] }}; --dx: {{ $e['dx'] }}"></span>
        @endforeach
    </div>
    <div class="absolute inset-8 border border-gs-gold/30"></div>
    <div class="absolute inset-11 border border-gs-gold/15"></div>

    <div class="relative m-auto flex max-w-xl flex-col items-center px-10 text-center">
        <div class="gs-float">
            <div class="gs-gyro relative">
                <div class="gs-arch-ring absolute -inset-3 border border-gs-gold/50"></div>
                <div class="gs-arch relative h-[38vh] w-[26vh] overflow-hidden bg-gs-rose/30 shadow-[0_30px_60px_-20px_rgb(0_0_0/0.7)]">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="" class="gs-gyro-depth h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center font-serif text-7xl text-gs-gold italic">{{ $monogram }}</div>
                    @endif
                    <div class="gs-glare absolute inset-0"></div>
                </div>
            </div>
        </div>
        <p class="mt-10 text-xs font-medium tracking-[0.45em] text-gs-gold uppercase">The Wedding of</p>
        <p class="mt-3 font-serif text-6xl leading-tight font-medium italic xl:text-7xl">{{ $groom }} <span class="text-gs-gold">&amp;</span> {{ $bride }}</p>
        @if ($dateLabel)
            <p class="tc-num mt-4 text-sm tracking-[0.3em] text-gs-cream/85 uppercase">{{ $dateLabel }}</p>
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
                    <div class="w-20 rounded-2xl border border-white/10 bg-white/[0.06] py-3 backdrop-blur">
                        <p class="tc-num font-serif text-3xl font-semibold text-gs-gold" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                        <p class="mt-1 text-[10px] tracking-[0.2em] text-gs-cream/80 uppercase">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</aside>
