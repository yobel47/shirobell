{{--
    Desktop backdrop (lg and up), like the engine themes: a fixed panel beside
    the phone-width invitation column, which sits on the right. Mobile is unchanged.
--}}
<aside class="al-table fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden text-al-cream lg:flex" aria-hidden="true">
    @if ($coverUrl)
        <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-35">
        <div class="absolute inset-0 bg-linear-to-t from-black/60 via-black/20 to-black/10"></div>
    @endif

    <div class="relative m-auto flex max-w-xl flex-col items-center px-10 text-center">
        <div class="relative h-24 w-24">
            <span class="al-seal-half" style="clip-path: none"></span>
            <span class="al-seal-mark text-3xl!">{{ $monogram }}</span>
        </div>
        <p class="mt-10 text-xs font-medium tracking-[0.45em] text-al-gold uppercase">The Wedding of</p>
        <p class="mt-3 font-script text-7xl leading-tight xl:text-8xl">{{ $groom }} <span class="text-al-gold">&amp;</span> {{ $bride }}</p>
        @if ($dateLabel)
            <p class="tc-num mt-5 text-sm tracking-[0.3em] text-al-cream/85 uppercase">{{ $dateLabel }}</p>
        @endif
        @if ($countdownTarget)
            <div class="mt-10 grid grid-cols-4 gap-3"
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
                    <div class="al-stamp w-20" style="rotate: {{ ['-3deg', '2deg', '-1deg', '3deg'][$loop->index] }}">
                        <div class="al-paper-white py-3 text-al-deep">
                            <p class="tc-num font-serif text-3xl font-semibold text-al-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-1 text-[9px] tracking-[0.18em] text-al-ink/80 uppercase">{{ $label }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</aside>
