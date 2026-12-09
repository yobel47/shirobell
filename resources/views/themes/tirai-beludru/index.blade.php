{{-- Theme: Tirai Beludru. A velvet stage curtain parts into the invitation. Receives the data contract from App\Services\InvitationRenderer. --}}
<x-invitation.layout
    :invitation="$invitation" :preview="$preview" :demo="$demo ?? false" :music-url="$musicUrl" :cover-url="$coverUrl" :theme-style="$themeStyle ?? null"
    css="resources/css/themes/tirai-beludru.css"
    class="tb-velvet-bg font-sans text-tb-ink"
    x-data="{
        opened: {{ request()->boolean('buka') ? 'true' : 'false' }},
        opening: false,
        playing: false,
        open() {
            if (this.opening) return;
            this.opening = true;
            if (this.$refs.music) { this.$refs.music.play().then(() => this.playing = true).catch(() => {}); }
            const instant = matchMedia('(prefers-reduced-motion: reduce)').matches;
            setTimeout(() => { this.opened = true; document.documentElement.style.overflow = ''; }, instant ? 0 : 3300);
        },
        toggleMusic() {
            const audio = this.$refs.music;
            if (!audio) return;
            if (audio.paused) { audio.play(); this.playing = true; } else { audio.pause(); this.playing = false; }
        },
    }"
    x-bind:class="(opened || opening) && 'tb-open'"
    x-init="if (!opened) { document.documentElement.style.overflow = 'hidden'; window.scrollTo(0, 0); }"
>
    @php
        $dateLabel = $mainDate?->translatedFormat('l, d F Y');
        $dateShort = $mainDate?->format('d . m . Y');
        $groom = $invitation->groom_nickname ?: 'Mempelai Pria';
        $bride = $invitation->bride_nickname ?: 'Mempelai Wanita';
        $monogram = mb_strtoupper(mb_substr($groom, 0, 1).mb_substr($bride, 0, 1));
        $buka = request()->boolean('buka');
        $reveal = fn (string $extra = '') => $buka ? '' : 'x-data="{ v: false }" x-intersect.once.margin.-60px.0px="v = true" x-bind:class="v ? \'tb-in\' : \'tb-r '.$extra.'\'"';
        $countdown = "{ target: new Date('{$countdownTarget}').getTime(), d: 0, h: 0, m: 0, s: 0, tick() { const diff = Math.max(0, this.target - Date.now()); this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24; this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60; }, init() { this.tick(); setInterval(() => this.tick(), 1000); } }";
        $units = ['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'];
    @endphp

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        document.addEventListener('alpine:init', () => {
            // 3D ring gallery: k counts turns without wrapping, so the ring never spins back the long way.
            Alpine.data('tbRing', (n) => ({
                n, k: 0, w: 220, sx: null,
                get count() { return Math.max(this.n, 3); },
                get step() { return 360 / this.count; },
                get r() { return Math.round(this.w / 2 / Math.tan(Math.PI / this.count) + 14); },
                get active() { return ((this.k % this.n) + this.n) % this.n; },
                init() { const fit = () => { this.w = Math.round(Math.min(240, this.$el.clientWidth * 0.56)); }; fit(); new ResizeObserver(fit).observe(this.$el); },
                go(d) { this.k += d; },
                goTo(i) { let d = (i - this.active + this.n) % this.n; if (d > this.n / 2) d -= this.n; this.k += d; },
                start(e) { this.sx = e.touches[0].clientX; },
                end(e) { if (this.sx === null) return; const dx = e.changedTouches[0].clientX - this.sx; if (Math.abs(dx) > 35) this.go(dx < 0 ? 1 : -1); this.sx = null; },
            }));
        });
    </script>

    {{-- Cover: the stage before the curtain rises --}}
    <section x-show="!opened" @if ($buka) x-cloak @endif
             class="tb-stage fixed inset-0 z-40 text-tb-cream" x-bind:class="opening && 'is-open'" aria-label="Sampul undangan">
        <div class="tb-stage-fade absolute inset-0">
            <div class="tb-curtains">
                @foreach (['l', 'r'] as $side)
                    <div class="tb-curtain tb-curtain-{{ $side }}">
                        @for ($p = 0; $p < 7; $p++)
                            <div class="tb-pleat"></div>
                        @endfor
                    </div>
                @endforeach
            </div>
            <div class="tb-valance">
                <div class="tb-valance-band"></div>
                <div class="tb-valance-swag"></div>
            </div>
            <div class="tb-spot"></div>

            <div class="tb-plaque absolute inset-0 z-[6] flex flex-col items-center justify-center px-6 pt-[10svh] text-center">
                <div class="rounded-[2rem] border border-tb-gold/50 bg-black/35 px-7 py-7 shadow-2xl backdrop-blur-[3px]">
                    <p class="tc-rise text-[11px] font-medium tracking-[0.45em] text-tb-gold uppercase" style="--i: 0">The Wedding of</p>
                    <h1 class="tb-foil tc-rise mt-3 font-script text-[2.1rem] leading-tight font-semibold tracking-[0.08em] uppercase" style="--i: 1">{{ $groom }}<span class="block text-xl">&amp;</span>{{ $bride }}</h1>
                    @if ($dateShort)
                        <p class="tc-num tc-rise mt-3 text-xs tracking-[0.35em] text-tb-cream/85" style="--i: 2">{{ $dateShort }}</p>
                    @endif
                    <div class="tc-rise mx-auto mt-6 h-px w-24 bg-tb-gold/50" style="--i: 3"></div>
                    <p class="tc-rise mt-5 text-[10px] tracking-[0.24em] text-tb-cream/80 uppercase" style="--i: 3">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                    <p class="tc-rise mt-1.5 font-serif text-[1.7rem] leading-tight font-semibold" style="--i: 3">{{ $guestName ?: 'Tamu Undangan' }}</p>
                </div>
                <button type="button" x-on:click="open()"
                        class="tc-rise mt-8 inline-flex min-h-12 items-center gap-2 rounded-full bg-tb-gold px-7 py-3 text-xs font-semibold tracking-[0.24em] text-tb-deep uppercase shadow-[0_10px_40px_-8px] shadow-tb-gold/60 transition active:scale-[0.97]" style="--i: 4">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M5 4c0 6 2 12 7 16M19 4c0 6-2 12-7 16"/></svg>
                    Buka Tirai
                </button>
            </div>
        </div>
    </section>

    {{-- Desktop backdrop (lg and up): fixed panel beside the invitation column. --}}
    <aside class="tb-velvet-bg fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden text-tb-cream lg:flex" aria-hidden="true">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30">
        @endif
        <div class="absolute inset-0 bg-[conic-gradient(from_180deg_at_50%_0,transparent_160deg,rgb(255_240_210/0.12)_180deg,transparent_200deg)]"></div>
        <div class="relative m-auto flex max-w-xl flex-col items-center px-10 text-center">
            <p class="text-xs font-medium tracking-[0.5em] text-tb-gold uppercase">The Wedding of</p>
            <p class="tb-foil mt-5 font-script text-6xl leading-tight font-semibold tracking-[0.06em] uppercase xl:text-7xl">{{ $groom }}<span class="block text-4xl">&amp;</span>{{ $bride }}</p>
            @if ($dateLabel)
                <p class="tc-num mt-6 text-sm tracking-[0.3em] text-tb-cream/85 uppercase">{{ $dateLabel }}</p>
            @endif
            @if ($countdownTarget)
                <div class="tb-bulbs mt-10 grid grid-cols-4 gap-3 rounded-2xl border border-tb-gold/40 bg-black/30 p-4" x-data="{{ $countdown }}">
                    @foreach ($units as $unit => $label)
                        <div class="w-20 py-2">
                            <p class="tc-num font-script text-3xl font-semibold text-tb-gold" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-1 text-[10px] tracking-[0.2em] text-tb-cream/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>

    <main id="mulai" class="relative z-10 mx-auto max-w-md overflow-x-clip bg-tb-cream shadow-[0_0_80px_rgb(0_0_0/0.6)] lg:mr-0">
        {{-- Hero: the stage --}}
        <section class="tb-velvet-bg relative flex min-h-svh flex-col items-center justify-center overflow-hidden px-6 pt-16 pb-16 text-center text-tb-cream">
            <div class="pointer-events-none absolute inset-0 bg-[conic-gradient(from_180deg_at_50%_-5%,transparent_165deg,rgb(255_240_210/0.16)_180deg,transparent_195deg)]" aria-hidden="true"></div>
            <p class="tb-hero-in relative text-[11px] font-medium tracking-[0.45em] text-tb-gold uppercase" style="--i: 0">The Wedding of</p>
            <div class="tb-hero-in relative mt-8" style="--i: 1">
                <div class="tb-frame absolute -inset-3 border border-tb-gold/60"></div>
                <div class="tb-frame absolute -inset-1.5 border border-tb-gold/25"></div>
                <div class="tb-frame relative h-[min(50svh,24rem)] w-[min(64vw,15.5rem)] overflow-hidden bg-black/30">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->coupleName() }}" class="h-full w-full object-cover">
                    @else
                        <div class="tb-foil flex h-full items-center justify-center font-script text-6xl font-semibold">{{ $monogram }}</div>
                    @endif
                </div>
            </div>
            <h2 class="tb-hero-in tb-foil relative mt-9 font-script text-[2.3rem] leading-[1.15] font-semibold tracking-[0.08em] uppercase" style="--i: 2">{{ $groom }}<span class="block text-2xl">&amp;</span>{{ $bride }}</h2>
            @if ($dateLabel)
                <p class="tb-hero-in tc-num relative mt-4 text-xs tracking-[0.28em] text-tb-cream/85 uppercase" style="--i: 3">{{ $dateLabel }}</p>
            @endif
        </section>

        {{-- Opening & quote --}}
        <section class="px-8 pt-20 pb-16 text-center">
            <div {!! $reveal() !!}>
                @if ($invitation->quote_text)
                    <p class="font-script text-5xl leading-none text-tb-gold" aria-hidden="true">&#10086;</p>
                    <blockquote class="tc-pretty mt-4 font-serif text-[1.35rem] leading-snug text-tb-deep italic">{{ $invitation->quote_text }}</blockquote>
                    @if ($invitation->quote_source)
                        <p class="tc-eyebrow mt-5">{{ $invitation->quote_source }}</p>
                    @endif
                @endif
            </div>
            @if ($invitation->opening_text)
                <p @class(['tc-pretty mx-auto max-w-sm text-[0.95rem] leading-[1.85] text-tb-ink/85', 'mt-12' => $invitation->quote_text]) {!! $reveal('tb-from-r') !!}>{{ $invitation->opening_text }}</p>
            @endif
        </section>

        {{-- Couple --}}
        <section class="px-6 pb-20 text-center">
            <p class="tc-eyebrow" {!! $reveal() !!}>Mempelai</p>
            <div class="mt-10 space-y-6">
                @foreach (['groom' => $groomPhotoUrl, 'bride' => $bridePhotoUrl] as $side => $photo)
                    @php
                        $nickname = $invitation->{$side.'_nickname'};
                        $fullname = $invitation->{$side.'_fullname'} ?: $nickname;
                        $father = $invitation->{$side.'_father'};
                        $mother = $invitation->{$side.'_mother'};
                        $instagram = $invitation->{$side.'_instagram'};
                    @endphp
                    @if (! $loop->first)
                        <p class="font-script text-4xl text-tb-gold" aria-hidden="true">&amp;</p>
                    @endif
                    <div {!! $reveal($loop->first ? '' : 'tb-from-r') !!}>
                        <div class="rounded-[2rem] bg-white px-6 pt-8 pb-8 shadow-[0_24px_50px_-30px_rgb(61_10_22/0.5)]">
                            <div class="relative mx-auto w-44">
                                <div class="tb-frame absolute -inset-2 border border-tb-gold/60"></div>
                                <div class="tb-frame relative h-56 w-44 overflow-hidden bg-tb-blush">
                                    @if ($photo)
                                        <img src="{{ $photo }}" alt="Foto {{ $fullname }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <div class="flex h-full items-center justify-center font-script text-6xl text-tb-rose">{{ mb_substr((string) $nickname, 0, 1) }}</div>
                                    @endif
                                </div>
                            </div>
                            <p class="mt-7 text-[10px] font-semibold tracking-[0.3em] text-tb-rose uppercase">{{ $side === 'groom' ? 'Mempelai Pria' : 'Mempelai Wanita' }}</p>
                            <h3 class="mt-2 font-script text-3xl font-semibold tracking-[0.06em] text-tb-deep uppercase">{{ $nickname }}</h3>
                            <p class="mt-1 font-serif text-lg font-semibold text-tb-ink">{{ $fullname }}</p>
                            @if ($father || $mother)
                                <p class="mt-3 text-sm leading-relaxed text-tb-ink/80">
                                    {{ $invitation->{$side.'_child_order'} ?: ($side === 'groom' ? 'Putra dari' : 'Putri dari') }}<br>
                                    {{ $father }}@if ($father && $mother) &amp; @endif{{ $mother }}
                                </p>
                            @endif
                            @if ($instagram)
                                <a href="https://instagram.com/{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="tc-btn-outline mt-5 px-4 py-2">{{ '@'.$instagram }}</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Countdown: a marquee sign --}}
        @if ($countdownTarget)
            <section class="tb-velvet-bg px-6 py-16 text-center text-tb-cream" x-data="{{ $countdown }}">
                <p class="text-[11px] font-medium tracking-[0.45em] text-tb-gold uppercase">Save the Date</p>
                <h2 class="tb-foil mt-3 font-script text-3xl font-semibold tracking-[0.08em] uppercase">Menuju Hari Bahagia</h2>
                <div class="tb-bulbs mt-10 grid grid-cols-4 gap-2 rounded-2xl border border-tb-gold/50 bg-black/30 px-2 py-4" {!! $reveal() !!}>
                    @foreach ($units as $unit => $label)
                        <div>
                            <p class="tc-num font-script text-[2rem] leading-none font-semibold text-tb-gold" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-2 text-[10px] tracking-[0.2em] text-tb-cream/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Events: theatre tickets --}}
        @if ($events->isNotEmpty())
            <section class="px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Waktu &amp; Tempat</p>
                    <h2 class="mt-3 font-script text-3xl font-semibold tracking-[0.08em] text-tb-deep uppercase">Rangkaian Acara</h2>
                </div>
                <div class="mt-10 space-y-7">
                    @foreach ($events as $event)
                        <div {!! $reveal($loop->odd ? '' : 'tb-from-r') !!}>
                            <article class="tb-ticket overflow-hidden rounded-[1.5rem] bg-white text-center shadow-[0_24px_50px_-28px_rgb(61_10_22/0.5)]">
                                <div class="tb-velvet-bg px-6 py-4 text-tb-cream">
                                    <p class="text-[10px] font-semibold tracking-[0.35em] text-tb-gold uppercase">Admit One &middot; Acara {{ $loop->iteration }}</p>
                                    <h3 class="tb-foil mt-1 font-script text-2xl font-semibold tracking-[0.06em] uppercase">{{ $event->name }}</h3>
                                </div>
                                <div class="px-6 pt-6 pb-8">
                                    <x-invitation.event-date :date="$event->date" class="mx-auto max-w-[17rem]" />
                                    <p class="tc-num mt-5 inline-flex items-center gap-2 text-sm text-tb-ink/85"><svg class="h-4 w-4 text-tb-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Pukul {{ $event->timeLabel() }}</p>
                                    <div class="my-6 border-t-2 border-dashed border-tb-blush" aria-hidden="true"></div>
                                    <p class="inline-flex items-start gap-2 font-semibold text-tb-deep"><svg class="mt-0.5 h-4 w-4 shrink-0 text-tb-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $event->venue_name }}</p>
                                    @if ($event->address)
                                        <p class="tc-pretty mx-auto mt-2 max-w-xs text-sm leading-relaxed whitespace-pre-line text-tb-ink/80">{{ $event->address }}</p>
                                    @endif
                                    <div class="mt-6 flex flex-wrap justify-center gap-2">
                                        @if ($event->maps_url)
                                            <a href="{{ $event->maps_url }}" target="_blank" rel="noopener noreferrer" class="tc-btn">Lihat Lokasi</a>
                                        @endif
                                        <a href="{{ $event->googleCalendarUrl($calendarTitle) }}" target="_blank" rel="noopener noreferrer" class="tc-btn-outline">Simpan ke Kalender</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Love story: acts of a play --}}
        @if ($stories->isNotEmpty())
            <section class="bg-tb-blush/60 px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Perjalanan Kami</p>
                    <h2 class="mt-3 font-script text-3xl font-semibold tracking-[0.08em] text-tb-deep uppercase">Cerita Kami</h2>
                </div>
                <div class="mt-12 space-y-6">
                    @foreach ($stories as $story)
                        <article class="rounded-3xl border border-tb-gold/40 bg-tb-cream p-6 shadow-[0_18px_40px_-28px_rgb(61_10_22/0.5)]" {!! $reveal($loop->odd ? '' : 'tb-from-r') !!}>
                            <p class="text-[10px] font-semibold tracking-[0.35em] text-tb-rose uppercase">Babak {{ $loop->iteration }}@if ($story->story_date) &middot; <span class="tc-num">{{ $story->story_date }}</span>@endif</p>
                            <h3 class="mt-2 font-serif text-2xl font-semibold text-tb-deep">{{ $story->title }}</h3>
                            @if ($story->photoUrl())
                                <img src="{{ $story->photoUrl() }}" alt="" class="mt-3 w-full rounded-2xl object-cover" loading="lazy">
                            @endif
                            <p class="tc-pretty mt-3 text-sm leading-[1.8] whitespace-pre-line text-tb-ink/85">{{ $story->body }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Gallery: a 3D ring --}}
        @if ($photos->isNotEmpty())
            <section class="tb-velvet-bg overflow-hidden py-20 text-tb-cream"
                     x-data="{ show: false, index: 0, photos: @js($photos->map->url()->values()) }"
                     x-on:keydown.escape.window="show = false">
                <div class="px-6 text-center">
                    <p class="text-[11px] font-medium tracking-[0.45em] text-tb-gold uppercase">Momen Kami</p>
                    <h2 class="tb-foil mt-3 font-script text-3xl font-semibold tracking-[0.08em] uppercase">Galeri</h2>
                    <p class="mt-2 text-xs text-tb-cream/70">Geser untuk memutar, ketuk untuk memperbesar</p>
                </div>
                <div class="tb-ring-wrap mt-10 py-6" x-data="tbRing({{ $photos->count() }})" x-on:touchstart.passive="start($event)" x-on:touchend.passive="end($event)">
                    <div class="tb-ring" x-bind:style="`--w: ${w}px; --r: ${r}px; --step: ${step}deg; --a: ${-k * step}deg`">
                        @foreach ($photos as $photo)
                            <button type="button" class="tb-ring-card overflow-hidden rounded-[1.5rem] border border-tb-gold/40 shadow-[0_30px_50px_-25px_rgb(0_0_0/0.8)]" style="--i: {{ $loop->index }}"
                                    x-on:click="active === {{ $loop->index }} ? (index = {{ $loop->index }}, show = true) : goTo({{ $loop->index }})"
                                    aria-label="Foto {{ $loop->iteration }}">
                                <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto '.$loop->iteration }}" loading="lazy" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                    <div class="mt-8 flex items-center justify-center gap-4">
                        <button type="button" x-on:click="go(-1)" class="flex h-11 w-11 items-center justify-center rounded-full border border-tb-gold/50 text-tb-gold transition active:scale-95" aria-label="Foto sebelumnya">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                        </button>
                        <span class="tc-num min-w-12 text-center text-xs tracking-[0.2em]" x-text="(active + 1) + ' / ' + n"></span>
                        <button type="button" x-on:click="go(1)" class="flex h-11 w-11 items-center justify-center rounded-full border border-tb-gold/50 text-tb-gold transition active:scale-95" aria-label="Foto berikutnya">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>
                        </button>
                    </div>
                </div>
                <x-invitation.lightbox />
            </section>
        @endif

        {{-- Digital gift --}}
        @if ($giftAccounts->isNotEmpty())
            <section class="px-6 py-20 text-center" x-data="{ zoom: null }" x-on:keydown.escape.window="zoom = null">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Tanda Kasih</p>
                    <h2 class="mt-3 font-script text-3xl font-semibold tracking-[0.08em] text-tb-deep uppercase">Amplop Digital</h2>
                    <p class="tc-pretty mx-auto mt-4 max-w-xs text-sm leading-relaxed text-tb-ink/80">Doa restu Anda adalah karunia terindah bagi kami. Bagi yang ingin memberikan tanda kasih, dapat melalui:</p>
                </div>
                <div class="mt-10 space-y-5">
                    @foreach ($giftAccounts as $account)
                        <div {!! $reveal($loop->odd ? '' : 'tb-from-r') !!}>
                        <div class="rounded-[1.75rem] border border-tb-gold/40 bg-white px-6 py-7 shadow-[0_24px_50px_-30px_rgb(61_10_22/0.5)]" x-data="{ copied: false }">
                            <p class="text-[10px] font-semibold tracking-[0.3em] text-tb-rose uppercase">{{ $account->provider }}</p>
                            @if ($account->isQris() && $account->qrisUrl())
                                <button type="button" x-on:click="zoom = @js($account->qrisUrl())" class="mx-auto mt-4 block w-48 overflow-hidden rounded-2xl border border-tb-blush bg-white p-2" aria-label="Perbesar QRIS">
                                    <img src="{{ $account->qrisUrl() }}" alt="QRIS {{ $account->account_name }}" class="w-full" loading="lazy">
                                </button>
                                <p class="mt-2 text-xs text-tb-ink/70">Ketuk untuk memperbesar, lalu pindai dengan aplikasi pembayaran.</p>
                            @elseif ($account->account_number)
                                <p class="tc-num mt-4 font-script text-2xl font-semibold tracking-[0.08em] text-tb-deep">{{ $account->account_number }}</p>
                            @endif
                            <p class="mt-2 text-sm">a.n. {{ $account->account_name }}</p>
                            @if ($account->account_number)
                                <button type="button" class="tc-btn-outline mt-5" x-on:click="navigator.clipboard.writeText(@js($account->account_number)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })">
                                    <span x-show="!copied">Salin nomor</span>
                                    <span x-show="copied" x-cloak role="status">Tersalin</span>
                                </button>
                            @endif
                        </div>
                        </div>
                    @endforeach
                </div>
                <div x-show="zoom" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex flex-col items-center justify-center gap-4 bg-black/85 p-6" x-on:click.self="zoom = null">
                    <img x-bind:src="zoom" alt="QRIS" class="max-h-[75vh] w-full max-w-sm rounded-2xl bg-white p-3">
                    <button type="button" x-on:click="zoom = null" class="rounded-full bg-white/15 px-5 py-2 text-xs font-semibold text-white">Tutup</button>
                </div>
            </section>
        @endif

        @if ($ticketQr ?? null)
            <x-invitation.ticket :qr="$ticketQr" :guest="$guest" />
        @endif

        {{-- RSVP & wishes --}}
        @if ($showInteraction)
            <section id="rsvp" class="bg-tb-blush/60 px-6 py-20 text-center">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Kehadiran</p>
                    <h2 class="mt-3 font-script text-[1.7rem] font-semibold tracking-[0.06em] text-tb-deep uppercase">
                        {{ $invitation->sectionEnabled('rsvp') && $invitation->sectionEnabled('wishes') ? 'Konfirmasi & Ucapan' : ($invitation->sectionEnabled('rsvp') ? 'Konfirmasi Kehadiran' : 'Ucapan & Doa') }}
                    </h2>
                    <p class="tc-pretty mx-auto mt-4 mb-10 max-w-xs text-sm leading-relaxed text-tb-ink/80">Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
                </div>
                @if ($demo ?? false)
                    @include('themes.tirai-beludru.livewire.wishes', [
                        'submitted' => false, 'rsvpEnabled' => true, 'wishesEnabled' => true, 'attendance' => 'yes',
                        'attendanceOptions' => \App\Enums\Attendance::cases(), 'maxPax' => 2, 'preview' => true,
                        'wishes' => $demoWishes, 'total' => $demoWishes->count(),
                    ])
                @else
                    <livewire:invitation.public-wishes :invitation="$invitation" :guest-id="$guest?->id" :guest-name="$guestName" :preview="$preview" />
                @endif
            </section>
        @endif

        {{-- Closing: curtain call --}}
        <section class="tb-velvet-bg relative overflow-hidden px-8 pt-20 pb-16 text-center text-tb-cream">
            <div class="tc-stagger relative" {!! $reveal() !!}>
                <p class="text-[11px] font-medium tracking-[0.45em] text-tb-gold uppercase">Terima Kasih</p>
                @if ($invitation->closing_text)
                    <p class="tc-pretty mx-auto mt-6 max-w-sm text-[0.95rem] leading-[1.85] text-tb-cream/85">{{ $invitation->closing_text }}</p>
                @endif
                <p class="mt-10 text-[11px] tracking-[0.25em] text-tb-cream/70 uppercase">Kami yang berbahagia,</p>
                <p class="tb-foil mt-3 font-script text-3xl font-semibold tracking-[0.08em] uppercase">{{ $groom }} &amp; {{ $bride }}</p>
            </div>
        </section>

        <footer class="border-t border-white/10 bg-black/40 px-6 py-7 text-center text-[11px] tracking-[0.18em] text-white/75 uppercase">
            Dibuat dengan <a href="{{ config('app.url') }}" class="font-semibold text-white">{{ $siteName ?? config('app.name') }}</a>
        </footer>
    </main>
</x-invitation.layout>
