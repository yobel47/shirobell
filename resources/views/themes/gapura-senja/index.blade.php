{{-- Theme: Gapura Senja. A 3D gate opens into the invitation. Receives the data contract from App\Services\InvitationRenderer. --}}
<x-invitation.layout
    :invitation="$invitation" :preview="$preview" :demo="$demo ?? false" :music-url="$musicUrl" :cover-url="$coverUrl" :theme-style="$themeStyle ?? null"
    css="resources/css/themes/gapura-senja.css"
    class="gs-backdrop font-sans text-gs-ink"
    x-data="{
        opened: {{ request()->boolean('buka') ? 'true' : 'false' }},
        opening: false,
        playing: false,
        open() {
            if (this.opening) return;
            this.opening = true;
            if (this.$refs.music) { this.$refs.music.play().then(() => this.playing = true).catch(() => {}); }
            window.gsMotion?.();
            const instant = matchMedia('(prefers-reduced-motion: reduce)').matches;
            setTimeout(() => { this.opened = true; document.documentElement.style.overflow = ''; }, instant ? 0 : 2700);
        },
        toggleMusic() {
            const audio = this.$refs.music;
            if (!audio) return;
            if (audio.paused) { audio.play(); this.playing = true; } else { audio.pause(); this.playing = false; }
        },
    }"
    x-bind:class="(opened || opening) && 'gs-open'"
    x-init="if (!opened) { document.documentElement.style.overflow = 'hidden'; window.scrollTo(0, 0); }"
>
    @php
        $dateLabel = $mainDate?->translatedFormat('l, d F Y');
        $dateShort = $mainDate?->format('d . m . Y');
        $groom = $invitation->groom_nickname ?: 'Mempelai Pria';
        $bride = $invitation->bride_nickname ?: 'Mempelai Wanita';
        $monogram = mb_strtoupper(mb_substr($groom, 0, 1).mb_substr($bride, 0, 1));
        // 3D scroll reveal. Off in previews (?buka=1) so the editor frame shows everything.
        $buka = request()->boolean('buka');
        $reveal = fn (string $from = '') => $buka ? '' : 'x-data="{ v: false }" x-intersect.once.margin.-60px.0px="v = true" x-bind:class="v ? \'gs-in\' : \'gs-r '.$from.'\'"';
        // Floating embers: fixed pseudo-random spread so every render looks the same.
        $embers = collect(range(0, 13))->map(fn ($i) => [
            'x' => (($i * 37) % 100).'%', 's' => (3 + ($i * 7) % 5).'px', 'd' => (9 + ($i * 5) % 8).'s',
            'w' => (($i * 1.3) % 9).'s', 'dx' => ((($i % 2) ? 1 : -1) * (10 + ($i * 11) % 40)).'px',
        ]);
        // Sunburst rays inside the gate's arch (viewBox 400 x 800, sun at 200,338).
        $rays = collect(range(1, 11))->map(function ($i) {
            $a = deg2rad(180 - $i * 15);
            return [200 + 52 * cos($a), 338 - 52 * sin($a), 200 + 116 * cos($a), 338 - 122 * sin($a)];
        });
    @endphp

    {{-- Tilt and coverflow helpers, registered before Alpine starts. --}}
    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        window.gsMotion = () => {
            if (window.gsMotionOn || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            window.gsMotionOn = true;
            const root = document.documentElement;
            let raf = 0, gx = 0, gy = 0;
            const clamp = (v) => Math.max(-1, Math.min(1, v));
            const apply = () => { raf = 0; root.style.setProperty('--gx', gx.toFixed(3)); root.style.setProperty('--gy', gy.toFixed(3)); };
            const set = (x, y) => { gx = clamp(x); gy = clamp(y); if (!raf) raf = requestAnimationFrame(apply); };
            // Android reports orientation without a prompt; iOS stays on the idle float.
            addEventListener('deviceorientation', (e) => { if (e.gamma !== null) set(e.gamma / 25, (e.beta - 50) / 25); }, { passive: true });
            if (matchMedia('(hover: hover)').matches) {
                addEventListener('pointermove', (e) => set(e.clientX / innerWidth * 2 - 1, e.clientY / innerHeight * 2 - 1), { passive: true });
            }
        };
        document.addEventListener('alpine:init', () => {
            const fine = () => matchMedia('(hover: hover) and (prefers-reduced-motion: no-preference)').matches;
            Alpine.data('gsTilt', (max = 8) => ({
                move(e) {
                    if (!fine()) return;
                    const r = this.$el.getBoundingClientRect();
                    const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
                    this.$el.classList.add('is-tilting');
                    this.$el.style.setProperty('--ry', (x * max * 2).toFixed(2) + 'deg');
                    this.$el.style.setProperty('--rx', (y * -max * 2).toFixed(2) + 'deg');
                },
                leave() {
                    this.$el.classList.remove('is-tilting');
                    this.$el.style.setProperty('--ry', '0deg');
                    this.$el.style.setProperty('--rx', '0deg');
                },
            }));
            Alpine.data('gsFlow', () => ({
                raf: 0,
                init() { this.update(); new ResizeObserver(() => this.update()).observe(this.$el); },
                queue() { if (!this.raf) this.raf = requestAnimationFrame(() => { this.raf = 0; this.update(); }); },
                update() {
                    const el = this.$el, center = el.scrollLeft + el.clientWidth / 2;
                    for (const card of el.children) {
                        const d = Math.max(-1.5, Math.min(1.5, (card.offsetLeft + card.offsetWidth / 2 - center) / card.offsetWidth));
                        card.style.setProperty('--ry', (d * -32).toFixed(2) + 'deg');
                        card.style.setProperty('--sc', (1 - Math.abs(d) * 0.14).toFixed(3));
                        card.style.setProperty('--op', (1 - Math.abs(d) * 0.35).toFixed(3));
                    }
                },
                step(dir) { this.$el.scrollBy({ left: dir * this.$el.clientWidth * 0.68, behavior: 'smooth' }); },
            }));
        });
    </script>

    {{-- Cover: a 3D gate --}}
    <section x-show="!opened" @if ($buka) x-cloak @endif
             class="gs-gate fixed inset-0 z-40 text-gs-cream" x-bind:class="opening && 'is-open'" aria-label="Sampul undangan">
        <div class="gs-scene">
            <div class="gs-wall gs-wall-l"></div>
            <div class="gs-wall gs-wall-r"></div>
            <div class="gs-frame">
                @foreach (['l' => '0 0 200 800', 'r' => '200 0 200 800'] as $side => $viewBox)
                    <div class="gs-door gs-door-{{ $side }}">
                        <svg viewBox="{{ $viewBox }}" preserveAspectRatio="none" fill="none" stroke="currentColor" aria-hidden="true">
                            <g vector-effect="non-scaling-stroke" stroke-width="1">
                                <rect x="12" y="12" width="376" height="776" vector-effect="non-scaling-stroke" opacity=".9"/>
                                <rect x="24" y="24" width="352" height="752" vector-effect="non-scaling-stroke" opacity=".4"/>
                                <path d="M56 776V330A144 150 0 0 1 344 330V776" vector-effect="non-scaling-stroke" opacity=".85"/>
                                <path d="M80 776V338A120 126 0 0 1 320 338V776" vector-effect="non-scaling-stroke" opacity=".5"/>
                                <path d="M80 338H320" vector-effect="non-scaling-stroke" opacity=".6"/>
                                <path d="M152 338A48 48 0 0 1 248 338Z" fill="currentColor" fill-opacity=".14" vector-effect="non-scaling-stroke" opacity=".8"/>
                                @foreach ($rays as [$x1, $y1, $x2, $y2])
                                    <path d="M{{ round($x1, 1) }} {{ round($y1, 1) }}L{{ round($x2, 1) }} {{ round($y2, 1) }}" vector-effect="non-scaling-stroke" opacity=".35"/>
                                @endforeach
                                @foreach ([[96, 420], [216, 420], [96, 600], [216, 600]] as [$px, $py])
                                    <rect x="{{ $px }}" y="{{ $py }}" width="88" height="150" vector-effect="non-scaling-stroke" opacity=".45"/>
                                    <path d="M{{ $px + 44 }} {{ $py + 55 }}l14 20-14 20-14-20z" vector-effect="non-scaling-stroke" opacity=".6"/>
                                @endforeach
                                <path d="M24 776H376" vector-effect="non-scaling-stroke" opacity=".4"/>
                            </g>
                            <g fill="currentColor" opacity=".9">
                                <rect x="180" y="486" width="4" height="44" rx="2"/>
                                <rect x="216" y="486" width="4" height="44" rx="2"/>
                            </g>
                        </svg>
                    </div>
                @endforeach
                <div class="gs-seam"></div>
            </div>
        </div>
        <div class="gs-burst"></div>

        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            @foreach ($embers as $e)
                <span class="gs-ember" style="--x: {{ $e['x'] }}; --s: {{ $e['s'] }}; --d: {{ $e['d'] }}; --w: -{{ $e['w'] }}; --dx: {{ $e['dx'] }}"></span>
            @endforeach
        </div>

        {{-- Wax seal where the doors meet --}}
        <div class="gs-seal absolute top-[42.25%] left-1/2 -translate-x-1/2 -translate-y-1/2">
            <div class="flex h-20 w-20 items-center justify-center rounded-full border border-gs-gold/70 bg-gs-deep/80 shadow-[0_0_40px_rgb(0_0_0/0.5)] backdrop-blur-sm">
                <div class="flex h-[4.1rem] w-[4.1rem] items-center justify-center rounded-full border border-gs-gold/40 font-serif text-2xl font-medium tracking-wider text-gs-gold italic">{{ $monogram }}</div>
            </div>
        </div>

        <div class="gs-content absolute inset-0 flex flex-col items-center justify-between px-6 pt-[max(2.75rem,7svh)] pb-[max(1.75rem,5svh)] text-center">
            <div class="rounded-[2rem] bg-gs-deep/55 px-5 py-3 backdrop-blur-[2px]">
                <p class="tc-rise text-[11px] font-medium tracking-[0.42em] text-gs-gold uppercase" style="--i: 0">The Wedding of</p>
                <h1 class="tc-rise mt-2 font-serif text-[2.6rem] leading-[1.05] font-medium italic sm:text-5xl" style="--i: 1">{{ $groom }} <span class="text-gs-gold">&amp;</span> {{ $bride }}</h1>
                @if ($dateShort)
                    <p class="tc-num tc-rise mt-2 text-xs tracking-[0.35em] text-gs-cream/85" style="--i: 2">{{ $dateShort }}</p>
                @endif
            </div>

            <div class="w-full max-w-xs">
                <div class="tc-rise rounded-2xl border border-white/15 bg-gs-deep/60 px-5 py-4 shadow-2xl backdrop-blur-md" style="--i: 3">
                    <p class="text-[10px] tracking-[0.24em] text-gs-cream/80 uppercase">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                    <p class="mt-1.5 font-serif text-[1.65rem] leading-tight font-semibold">{{ $guestName ?: 'Tamu Undangan' }}</p>
                </div>
                <button type="button" x-on:click="open()"
                        class="tc-rise group mt-5 inline-flex min-h-12 items-center gap-3 rounded-full bg-gs-gold py-2 pr-6 pl-2 text-xs font-semibold tracking-[0.22em] text-gs-deep uppercase shadow-[0_10px_40px_-8px] shadow-gs-gold/60 transition active:scale-[0.97]" style="--i: 4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gs-deep text-gs-gold transition group-hover:rotate-45">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21V10a8 8 0 0 1 16 0v11M12 2v19M4 21h16"/></svg>
                    </span>
                    Buka Undangan
                </button>
            </div>
        </div>
    </section>

    @include('themes.gapura-senja.partials.desktop-panel')

    <main id="mulai" class="relative z-10 mx-auto max-w-md overflow-x-clip bg-gs-cream shadow-[0_0_80px_rgb(0_0_0/0.45)] lg:mr-0">
        {{-- Hero --}}
        <section class="relative flex min-h-svh flex-col items-center justify-center overflow-hidden bg-gs-deep px-6 pt-14 pb-16 text-center text-gs-cream">
            <div class="gs-hero-media pointer-events-none absolute inset-0" aria-hidden="true">
                @if ($coverUrl)
                    <img src="{{ $coverUrl }}" alt="" class="h-full w-full scale-110 object-cover opacity-25 blur-md">
                @endif
                <div class="absolute inset-0 bg-[radial-gradient(80%_55%_at_50%_38%,color-mix(in_oklab,var(--color-gs-rose)_40%,transparent),transparent_70%)]"></div>
            </div>
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                @foreach ($embers->take(8) as $e)
                    <span class="gs-ember" style="--x: {{ $e['x'] }}; --s: {{ $e['s'] }}; --d: {{ $e['d'] }}; --w: -{{ $e['w'] }}; --dx: {{ $e['dx'] }}"></span>
                @endforeach
            </div>

            <p class="gs-hero-in relative text-[11px] font-medium tracking-[0.42em] text-gs-gold uppercase" style="--i: 0">The Wedding of</p>

            <div class="gs-hero-in relative mt-7" style="--i: 1">
                <div class="gs-float">
                    <div class="gs-gyro relative">
                        <div class="gs-arch-ring absolute -inset-3 border border-gs-gold/50"></div>
                        <div class="gs-arch relative h-[min(52svh,25rem)] w-[min(68vw,16.5rem)] overflow-hidden bg-gs-rose/30 shadow-[0_30px_60px_-20px_rgb(0_0_0/0.7)]">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->coupleName() }}" class="gs-gyro-depth h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center font-serif text-7xl text-gs-gold italic">{{ $monogram }}</div>
                            @endif
                            <div class="gs-glare absolute inset-0"></div>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="gs-hero-in relative mt-9 font-serif text-[3.25rem] leading-[0.95] font-medium italic" style="--i: 2">
                {{ $groom }}<span class="mx-2 align-middle text-3xl text-gs-gold not-italic">&amp;</span>{{ $bride }}
            </h2>
            @if ($dateLabel)
                <p class="gs-hero-in tc-num relative mt-4 text-xs tracking-[0.3em] text-gs-cream/85 uppercase" style="--i: 3">{{ $dateLabel }}</p>
            @endif

            <div class="absolute inset-x-0 bottom-6 flex justify-center">
                <a href="#pembuka" class="gs-hero-in text-gs-gold" style="--i: 5" aria-label="Gulir ke bawah">
                    <span class="gs-scroll-cue flex flex-col items-center gap-1 text-[10px] tracking-[0.3em] uppercase">
                        Gulir
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </span>
                </a>
            </div>
        </section>

        {{-- Marquee --}}
        <div class="overflow-hidden bg-gs-rose py-3 text-white" aria-hidden="true">
            <div class="gs-marquee">
                @for ($m = 0; $m < 2; $m++)
                    <div class="flex shrink-0 items-center">
                        @for ($k = 0; $k < 3; $k++)
                            <span class="px-5 font-serif text-xl whitespace-nowrap italic">{{ $groom }} &amp; {{ $bride }}</span>
                            <span class="text-gs-gold">&#10022;</span>
                            <span class="px-5 text-[11px] font-medium tracking-[0.3em] whitespace-nowrap uppercase">{{ $dateShort ?: 'Save the Date' }}</span>
                            <span class="text-gs-gold">&#10022;</span>
                        @endfor
                    </div>
                @endfor
            </div>
        </div>

        {{-- Opening & quote --}}
        <section id="pembuka" class="px-8 pt-20 pb-16 text-center">
            <div {!! $reveal() !!}>
                @if ($invitation->quote_text)
                    <span class="block font-serif text-8xl leading-[0.5] text-gs-rose/50" aria-hidden="true">&ldquo;</span>
                    <blockquote class="tc-pretty mt-2 font-serif text-[1.35rem] leading-snug text-gs-deep italic">{{ $invitation->quote_text }}</blockquote>
                    @if ($invitation->quote_source)
                        <p class="tc-eyebrow mt-5">{{ $invitation->quote_source }}</p>
                    @endif
                @endif
            </div>
            @if ($invitation->opening_text)
                <p @class(['tc-pretty mx-auto max-w-sm text-[0.95rem] leading-[1.85] text-gs-ink/85', 'mt-12' => $invitation->quote_text]) {!! $reveal() !!}>{{ $invitation->opening_text }}</p>
            @endif
        </section>

        {{-- Couple --}}
        <section class="px-6 pb-20 text-center">
            <p class="tc-eyebrow" {!! $reveal() !!}>Mempelai</p>
            <div class="mt-10 space-y-6">
                @include('themes.gapura-senja.partials.person', ['side' => 'groom', 'photo' => $groomPhotoUrl, 'from' => 'gs-from-l'])
                <div class="flex items-center justify-center gap-4 text-gs-rose" aria-hidden="true">
                    <span class="h-px w-14 bg-current opacity-40"></span>
                    <span class="font-serif text-5xl italic">&amp;</span>
                    <span class="h-px w-14 bg-current opacity-40"></span>
                </div>
                @include('themes.gapura-senja.partials.person', ['side' => 'bride', 'photo' => $bridePhotoUrl, 'from' => 'gs-from-r'])
            </div>
        </section>

        {{-- Countdown --}}
        @if ($countdownTarget)
            <section class="gs-grain relative overflow-hidden bg-gs-deep px-6 py-16 text-center text-gs-cream"
                     x-data="{
                        target: new Date('{{ $countdownTarget }}').getTime(), d: 0, h: 0, m: 0, s: 0,
                        tick() {
                            const diff = Math.max(0, this.target - Date.now());
                            this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24;
                            this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60;
                        },
                        init() { this.tick(); setInterval(() => this.tick(), 1000); },
                     }">
                <div class="pointer-events-none absolute -top-24 left-1/2 h-64 w-64 -translate-x-1/2 rounded-full bg-gs-rose/40 blur-3xl" aria-hidden="true"></div>
                <p class="relative text-[11px] font-medium tracking-[0.42em] text-gs-gold uppercase">Save the Date</p>
                <h2 class="relative mt-3 font-serif text-[2.6rem] leading-tight italic">Menuju Hari Bahagia</h2>
                <div class="relative mt-10 grid grid-cols-4 gap-2.5" {!! $reveal() !!}>
                    @foreach (['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'] as $unit => $label)
                        <div class="rounded-2xl border border-white/10 bg-white/[0.06] py-4 shadow-[inset_0_1px_0_rgb(255_255_255/0.08)] backdrop-blur">
                            <p class="tc-num font-serif text-[2.1rem] leading-none font-semibold text-gs-gold" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-2 text-[10px] tracking-[0.2em] text-gs-cream/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Events --}}
        @if ($events->isNotEmpty())
            <section class="px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Waktu &amp; Tempat</p>
                    <h2 class="mt-3 font-serif text-[2.6rem] leading-tight text-gs-deep italic">Rangkaian Acara</h2>
                </div>
                <div class="mt-10 space-y-6">
                    @foreach ($events as $event)
                        <div {!! $reveal() !!}>
                            <article x-data="gsTilt(6)" x-on:pointermove="move($event)" x-on:pointerleave="leave()"
                                     class="gs-tilt gs-ticket relative overflow-hidden rounded-[1.75rem] bg-white px-6 pt-8 pb-7 text-center shadow-[0_24px_50px_-28px_rgb(43_26_23/0.45)]">
                                <div class="gs-pop">
                                    <p class="text-[10px] font-semibold tracking-[0.3em] text-gs-rose uppercase">Acara {{ $loop->iteration }}</p>
                                    <h3 class="mt-2 font-serif text-3xl font-semibold text-gs-deep">{{ $event->name }}</h3>
                                    <x-invitation.event-date :date="$event->date" class="mx-auto mt-6 max-w-[17rem]" />
                                    <p class="tc-num mt-5 inline-flex items-center gap-2 text-sm text-gs-ink/85"><svg class="h-4 w-4 text-gs-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Pukul {{ $event->timeLabel() }}</p>
                                </div>
                                <div class="my-6 border-t-2 border-dashed border-gs-blush" aria-hidden="true"></div>
                                <div class="gs-pop">
                                    <p class="inline-flex items-start gap-2 font-semibold text-gs-deep"><svg class="mt-0.5 h-4 w-4 shrink-0 text-gs-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $event->venue_name }}</p>
                                    @if ($event->address)
                                        <p class="tc-pretty mx-auto mt-2 max-w-xs text-sm leading-relaxed whitespace-pre-line text-gs-ink/80">{{ $event->address }}</p>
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

        {{-- Love story --}}
        @if ($stories->isNotEmpty())
            <section class="bg-gs-blush/60 px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Perjalanan Kami</p>
                    <h2 class="mt-3 font-serif text-[2.6rem] leading-tight text-gs-deep italic">Cerita Kami</h2>
                </div>
                <ol class="relative mt-12 space-y-8 before:absolute before:top-2 before:bottom-2 before:left-[11px] before:w-px before:bg-gs-rose/35">
                    @foreach ($stories as $story)
                        <li class="relative pl-10" {!! $reveal('gs-from-r') !!}>
                            <span class="absolute top-1 left-0 flex h-6 w-6 items-center justify-center rounded-full bg-gs-cream ring-1 ring-gs-rose/50" aria-hidden="true"><span class="h-2 w-2 rounded-full bg-gs-rose"></span></span>
                            <div class="rounded-3xl bg-gs-cream p-5 shadow-[0_18px_40px_-28px_rgb(43_26_23/0.5)]">
                                @if ($story->story_date)
                                    <p class="tc-num text-[11px] font-semibold tracking-[0.25em] text-gs-rose uppercase">{{ $story->story_date }}</p>
                                @endif
                                <h3 class="mt-1 font-serif text-2xl font-semibold text-gs-deep">{{ $story->title }}</h3>
                                @if ($story->photoUrl())
                                    <img src="{{ $story->photoUrl() }}" alt="" class="mt-3 w-full rounded-2xl object-cover" loading="lazy">
                                @endif
                                <p class="tc-pretty mt-3 text-sm leading-[1.8] whitespace-pre-line text-gs-ink/85">{{ $story->body }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        {{-- Gallery: 3D coverflow --}}
        @if ($photos->isNotEmpty())
            <section class="overflow-hidden bg-gs-deep py-20 text-gs-cream"
                     x-data="{ show: false, index: 0, photos: @js($photos->map->url()->values()) }"
                     x-on:keydown.escape.window="show = false">
                <div class="px-6 text-center" {!! $reveal() !!}>
                    <p class="text-[11px] font-medium tracking-[0.42em] text-gs-gold uppercase">Momen Kami</p>
                    <h2 class="mt-3 font-serif text-[2.6rem] leading-tight italic">Galeri</h2>
                    <p class="mt-2 text-xs text-gs-cream/70">Geser untuk melihat, ketuk untuk memperbesar</p>
                </div>
                <div class="relative mt-10">
                    <div x-data="gsFlow" x-on:scroll.passive="queue()" class="gs-flow flex gap-3 overflow-x-auto py-6" style="position: relative">
                        @foreach ($photos as $photo)
                            <button type="button" x-on:click="index = {{ $loop->index }}; show = true" aria-label="Buka foto {{ $loop->iteration }}"
                                    class="gs-flow-card overflow-hidden rounded-[1.75rem] shadow-[0_30px_50px_-25px_rgb(0_0_0/0.8)]">
                                <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto '.$loop->iteration }}" loading="lazy" class="aspect-[3/4] w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>
                <x-invitation.lightbox />
            </section>
        @endif

        {{-- Digital gift --}}
        @if ($giftAccounts->isNotEmpty())
            @include('themes.gapura-senja.partials.gift')
        @endif

        @if ($ticketQr ?? null)
            <x-invitation.ticket :qr="$ticketQr" :guest="$guest" />
        @endif

        {{-- RSVP & wishes --}}
        @if ($showInteraction)
            <section id="rsvp" class="px-6 py-20 text-center">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Kehadiran</p>
                    <h2 class="mt-3 font-serif text-[2.4rem] leading-tight text-gs-deep italic">
                        {{ $invitation->sectionEnabled('rsvp') && $invitation->sectionEnabled('wishes') ? 'Konfirmasi & Ucapan' : ($invitation->sectionEnabled('rsvp') ? 'Konfirmasi Kehadiran' : 'Ucapan & Doa') }}
                    </h2>
                    <p class="tc-pretty mx-auto mt-4 mb-10 max-w-xs text-sm leading-relaxed text-gs-ink/80">Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
                </div>
                @if ($demo ?? false)
                    @include('themes.gapura-senja.livewire.wishes', [
                        'submitted' => false, 'rsvpEnabled' => true, 'wishesEnabled' => true, 'attendance' => 'yes',
                        'attendanceOptions' => \App\Enums\Attendance::cases(), 'maxPax' => 2, 'preview' => true,
                        'wishes' => $demoWishes, 'total' => $demoWishes->count(),
                    ])
                @else
                    <livewire:invitation.public-wishes :invitation="$invitation" :guest-id="$guest?->id" :guest-name="$guestName" :preview="$preview" />
                @endif
            </section>
        @endif

        {{-- Closing --}}
        <section class="relative overflow-hidden bg-gs-deep px-8 pt-20 pb-16 text-center text-gs-cream">
            <div class="pointer-events-none absolute -bottom-32 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-gs-rose/35 blur-3xl" aria-hidden="true"></div>
            <div class="tc-stagger relative" {!! $reveal() !!}>
                <div class="gs-arch-ring mx-auto flex h-36 w-28 items-end justify-center border border-gs-gold/50 pb-5 font-serif text-4xl text-gs-gold italic">{{ $monogram }}</div>
                <p class="mt-8 text-[11px] font-medium tracking-[0.42em] text-gs-gold uppercase">Terima Kasih</p>
                @if ($invitation->closing_text)
                    <p class="tc-pretty mx-auto mt-5 max-w-sm text-[0.95rem] leading-[1.85] text-gs-cream/85">{{ $invitation->closing_text }}</p>
                @endif
                <p class="mt-10 text-[11px] tracking-[0.25em] text-gs-cream/70 uppercase">Kami yang berbahagia,</p>
                <p class="mt-3 font-serif text-5xl italic">{{ $groom }} <span class="text-gs-gold">&amp;</span> {{ $bride }}</p>
            </div>
        </section>

        <footer class="border-t border-white/10 bg-gs-deep px-6 py-7 text-center text-[11px] tracking-[0.18em] text-white/75 uppercase">
            Dibuat dengan <a href="{{ config('app.url') }}" class="font-semibold text-white">{{ $siteName ?? config('app.name') }}</a>
        </footer>
    </main>
</x-invitation.layout>
