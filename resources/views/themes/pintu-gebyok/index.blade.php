{{-- Theme: Pintu Gebyok. Carved Javanese teak doors fold open onto a lamplit pendopo. Receives the data contract from App\Services\InvitationRenderer. --}}
<x-invitation.layout
    :invitation="$invitation" :preview="$preview" :demo="$demo ?? false" :music-url="$musicUrl" :cover-url="$coverUrl" :theme-style="$themeStyle ?? null"
    css="resources/css/themes/pintu-gebyok.css"
    class="pg-kawung font-sans text-pg-ink"
    x-data="{
        opened: {{ request()->boolean('buka') ? 'true' : 'false' }},
        opening: false,
        playing: false,
        open() {
            if (this.opening) return;
            this.opening = true;
            if (this.$refs.music) { this.$refs.music.play().then(() => this.playing = true).catch(() => {}); }
            const instant = matchMedia('(prefers-reduced-motion: reduce)').matches;
            setTimeout(() => { this.opened = true; document.documentElement.style.overflow = ''; }, instant ? 0 : 3200);
        },
        toggleMusic() {
            const audio = this.$refs.music;
            if (!audio) return;
            if (audio.paused) { audio.play(); this.playing = true; } else { audio.pause(); this.playing = false; }
        },
    }"
    x-bind:class="(opened || opening) && 'pg-open'"
    x-init="if (!opened) { document.documentElement.style.overflow = 'hidden'; window.scrollTo(0, 0); }"
>
    @php
        $dateLabel = $mainDate?->translatedFormat('l, d F Y');
        $dateShort = $mainDate?->format('d . m . Y');
        $groom = $invitation->groom_nickname ?: 'Mempelai Pria';
        $bride = $invitation->bride_nickname ?: 'Mempelai Wanita';
        $monogram = mb_strtoupper(mb_substr($groom, 0, 1).mb_substr($bride, 0, 1));
        $buka = request()->boolean('buka');
        $reveal = fn () => $buka ? '' : 'x-data="{ v: false }" x-intersect.once.margin.-60px.0px="v = true" x-bind:class="v ? \'pg-in\' : \'pg-r\'"';
        $countdown = "{ target: new Date('{$countdownTarget}').getTime(), d: 0, h: 0, m: 0, s: 0, tick() { const diff = Math.max(0, this.target - Date.now()); this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24; this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60; }, init() { this.tick(); setInterval(() => this.tick(), 1000); } }";
        $units = ['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'];
        // Jasmine petals drifting down over the doors: [left %, delay s, duration s].
        $petals = [[8, 0, 9], [22, 3, 11], [37, 6, 10], [55, 1.5, 12], [70, 4.5, 9.5], [86, 2, 11.5], [46, 7, 10.5], [14, 8, 12]];
    @endphp

    {{-- Cover: the carved gebyok --}}
    <section x-show="!opened" @if ($buka) x-cloak @endif
             class="pg-cover-section pg-wall fixed inset-0 z-40" x-bind:class="opening && 'is-open'" aria-label="Sampul undangan">
        @foreach ($petals as [$left, $delay, $duration])
            <span class="pg-petal" style="left: {{ $left }}%; animation-delay: -{{ $delay }}s; animation-duration: {{ $duration }}s" aria-hidden="true"></span>
        @endforeach

        <div class="pg-fade absolute inset-0 flex flex-col items-center justify-center px-4 py-6">
            <div class="pg-stage tc-rise" style="--i: 0">
                {{-- Carved crest with the monogram --}}
                <div class="pg-crest relative mx-auto -mb-1 w-[78%]">
                    <svg viewBox="0 0 200 54" class="block w-full" aria-hidden="true">
                        <path d="M0 54 C18 54 26 38 46 36 C58 12 80 2 100 2 C120 2 142 12 154 36 C174 38 182 54 200 54Z" class="pg-crest-fill"/>
                        <path d="M14 50 C28 48 36 34 52 32 C64 14 82 8 100 8 C118 8 136 14 148 32 C164 34 172 48 186 50" fill="none" stroke="var(--color-pg-gold)" stroke-width="1.3" opacity="0.85"/>
                        <path d="M60 46 C70 40 76 30 88 28 M140 46 C130 40 124 30 112 28" fill="none" stroke="var(--color-pg-gold)" stroke-width="1" opacity="0.6"/>
                    </svg>
                    <p class="pg-gilt absolute inset-x-0 top-[34%] text-center font-script text-[clamp(1.3rem,6vw,1.7rem)] leading-none">{{ $monogram }}</p>
                </div>

                <div class="pg-frame relative">
                    <div class="pg-opening">
                        {{-- Behind the doors: a lamplit pendopo --}}
                        <div class="pg-inside flex flex-col items-center justify-center text-center">
                            <div class="pg-rays" aria-hidden="true"></div>
                            <p class="relative text-[9px] font-semibold tracking-[0.45em] text-pg-gold uppercase">Sugeng Rawuh</p>
                            <p class="pg-gilt relative mt-2 font-script text-[2.6rem] leading-[1.05]">{{ $groom }}<span class="block text-2xl">&amp;</span>{{ $bride }}</p>
                            @if ($dateShort)
                                <p class="tc-num relative mt-3 text-[10px] tracking-[0.3em] text-pg-cream/85">{{ $dateShort }}</p>
                            @endif
                        </div>

                        @foreach (['l', 'r'] as $side)
                            <div class="pg-leaf pg-outer pg-s{{ $side }}">
                                <div class="pg-face">@include('themes.pintu-gebyok.partials.leaf-face')</div>
                                <div class="pg-leaf pg-inner">
                                    <div class="pg-face">@include('themes.pintu-gebyok.partials.leaf-face')</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @include('themes.pintu-gebyok.partials.janur', ['class' => 'pg-janur absolute -top-1 left-0 h-9 w-full'])
                </div>
            </div>

            <div class="pg-chrome mt-[max(1.25rem,3svh)] text-center">
                @if ($guestName)
                    <p class="tc-rise text-[10px] font-medium tracking-[0.3em] text-pg-cream/75 uppercase" style="--i: 1">Kepada Yth.</p>
                    <p class="tc-rise mt-1 font-serif text-lg text-pg-cream" style="--i: 1">{{ $guestName }}</p>
                @endif
                <button type="button" x-on:click="open()"
                        class="tc-rise mt-4 inline-flex min-h-12 items-center gap-2 rounded-full border border-pg-gold/70 bg-pg-gold px-7 py-3 text-xs font-semibold tracking-[0.25em] text-pg-deep uppercase shadow-lg shadow-black/30 transition active:scale-[0.97]" style="--i: 2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5V6.75a4.5 4.5 0 1 1 9 0v3.75M3.75 21.75h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H3.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                    Buka Pintu
                </button>
            </div>
        </div>
    </section>

    {{-- Desktop backdrop (lg and up): fixed panel beside the invitation column. --}}
    <aside class="pg-wall fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden text-pg-cream lg:flex" aria-hidden="true">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
        @endif
        @include('themes.pintu-gebyok.partials.janur', ['class' => 'absolute inset-x-0 top-0 h-14 w-full'])
        <div class="relative m-auto flex max-w-xl flex-col items-center px-10 text-center">
            @include('themes.pintu-gebyok.partials.gunungan', ['class' => 'h-36 text-pg-gold'])
            <p class="mt-6 font-serif text-xs tracking-[0.5em] text-pg-gold uppercase">Pawiwahan</p>
            <p class="pg-gilt mt-3 font-script text-8xl leading-[1.05]">{{ $groom }}<span class="block text-5xl">&amp;</span>{{ $bride }}</p>
            @if ($dateLabel)
                <p class="tc-num mt-6 text-sm tracking-[0.3em] text-pg-cream/85 uppercase">{{ $dateLabel }}</p>
            @endif
            @if ($countdownTarget)
                <div class="mt-10 grid grid-cols-4 gap-3" x-data="{{ $countdown }}">
                    @foreach ($units as $unit => $label)
                        <div class="pg-carved w-20 rounded-sm p-1.5">
                            <div class="bg-pg-cream py-3 text-pg-deep">
                                <p class="tc-num font-serif text-3xl font-semibold text-pg-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                                <p class="mt-1 text-[9px] tracking-[0.18em] text-pg-ink/80 uppercase">{{ $label }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>

    <main id="mulai" class="relative z-10 mx-auto max-w-md overflow-x-clip bg-pg-cream shadow-[0_0_80px_rgb(0_0_0/0.5)] lg:mr-0">
        {{-- Hero: a carved arch --}}
        <section class="pg-kawung relative flex min-h-svh flex-col items-center justify-center px-7 pt-14 pb-16 text-center">
            @include('themes.pintu-gebyok.partials.janur', ['class' => 'absolute inset-x-0 top-0 h-10 w-full'])
            <p class="pg-hero-in font-serif text-[11px] font-semibold tracking-[0.45em] text-pg-rose uppercase" style="--i: 0">Pawiwahan</p>
            <div class="pg-hero-in mt-8" style="--i: 1">
                <div class="pg-carved rounded-t-full p-2.5">
                    <div class="h-[min(46svh,21rem)] w-[min(64vw,15rem)] overflow-hidden rounded-t-full bg-pg-blush">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->coupleName() }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center font-script text-7xl text-pg-rose">{{ $monogram }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <h2 class="pg-hero-in mt-8 font-script text-[3.6rem] leading-[1.05] text-pg-deep" style="--i: 2">{{ $groom }}<span class="block text-3xl text-pg-gold">&amp;</span>{{ $bride }}</h2>
            @if ($dateLabel)
                <p class="pg-hero-in tc-num mt-5 text-[11px] tracking-[0.25em] text-pg-ink/85 uppercase" style="--i: 3">{{ $dateLabel }}</p>
            @endif
        </section>

        {{-- Opening & quote --}}
        <section class="px-8 pt-14 pb-16 text-center">
            <div {!! $reveal() !!}>
                @include('themes.pintu-gebyok.partials.gunungan', ['class' => 'mx-auto h-16 text-pg-gold'])
                @if ($invitation->quote_text)
                    <blockquote class="tc-pretty mt-8 text-[1.05rem] leading-[1.8] text-pg-deep italic">&ldquo;{{ $invitation->quote_text }}&rdquo;</blockquote>
                    @if ($invitation->quote_source)
                        <p class="tc-eyebrow mt-5">{{ $invitation->quote_source }}</p>
                    @endif
                @endif
            </div>
            @if ($invitation->opening_text)
                <p @class(['tc-pretty mx-auto max-w-sm text-[0.95rem] leading-[2] text-pg-ink/85', 'mt-12' => $invitation->quote_text]) {!! $reveal() !!}>{{ $invitation->opening_text }}</p>
            @endif
        </section>

        {{-- Couple --}}
        <section class="pg-wall px-6 py-20 text-center text-pg-cream">
            <p class="font-serif text-[11px] font-semibold tracking-[0.45em] text-pg-gold uppercase" {!! $reveal() !!}>Mempelai</p>
            <div class="mt-10 space-y-10">
                @foreach (['groom' => $groomPhotoUrl, 'bride' => $bridePhotoUrl] as $side => $photo)
                    @php
                        $nickname = $invitation->{$side.'_nickname'};
                        $fullname = $invitation->{$side.'_fullname'} ?: $nickname;
                        $father = $invitation->{$side.'_father'};
                        $mother = $invitation->{$side.'_mother'};
                        $instagram = $invitation->{$side.'_instagram'};
                    @endphp
                    <div {!! $reveal() !!}>
                        <div class="pg-carved mx-auto w-48 rounded-t-full p-2">
                            <div class="aspect-[4/5] overflow-hidden rounded-t-full bg-pg-blush">
                                @if ($photo)
                                    <img src="{{ $photo }}" alt="Foto {{ $fullname }}" class="h-full w-full object-cover" loading="lazy">
                                @else
                                    <div class="flex h-full items-center justify-center font-script text-7xl text-pg-rose">{{ mb_substr((string) $nickname, 0, 1) }}</div>
                                @endif
                            </div>
                        </div>
                        <p class="pg-gilt mt-6 font-script text-4xl">{{ $nickname }}</p>
                        <p class="mt-2 text-[10px] font-semibold tracking-[0.3em] text-pg-gold uppercase">{{ $side === 'groom' ? 'Mempelai Pria' : 'Mempelai Wanita' }}</p>
                        <p class="mt-1 font-serif text-lg font-semibold">{{ $fullname }}</p>
                        @if ($father || $mother)
                            <p class="mt-2 text-sm leading-relaxed text-pg-cream/80">
                                {{ $invitation->{$side.'_child_order'} ?: ($side === 'groom' ? 'Putra dari' : 'Putri dari') }}<br>
                                {{ $father }}@if ($father && $mother) &amp; @endif{{ $mother }}
                            </p>
                        @endif
                        @if ($instagram)
                            <a href="https://instagram.com/{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex rounded-full border border-pg-gold/60 px-4 py-2 text-xs font-semibold text-pg-gold">{{ '@'.$instagram }}</a>
                        @endif
                    </div>
                    @if ($loop->first)
                        @include('themes.pintu-gebyok.partials.gunungan', ['class' => 'mx-auto h-14 text-pg-gold'])
                    @endif
                @endforeach
            </div>
        </section>

        {{-- Countdown --}}
        @if ($countdownTarget)
            <section class="px-6 py-16 text-center" x-data="{{ $countdown }}">
                <p class="tc-eyebrow">Save the Date</p>
                <h2 class="mt-3 font-script text-5xl text-pg-deep">Menuju Hari Bahagia</h2>
                <div class="mt-10 grid grid-cols-4 gap-2.5" {!! $reveal() !!}>
                    @foreach ($units as $unit => $label)
                        <div class="pg-carved rounded-sm p-1.5">
                            <div class="bg-pg-cream pt-3 pb-2.5">
                                <p class="tc-num font-serif text-3xl leading-none font-semibold text-pg-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                                <p class="mt-1.5 text-[9px] tracking-[0.18em] text-pg-ink/80 uppercase">{{ $label }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Events: carved panels --}}
        @if ($events->isNotEmpty())
            <section class="bg-pg-blush/50 px-5 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Waktu &amp; Tempat</p>
                    <h2 class="mt-3 font-script text-5xl text-pg-deep">Rangkaian Acara</h2>
                </div>
                <div class="mt-10 space-y-7">
                    @foreach ($events as $event)
                        <article class="pg-carved rounded-md p-2.5 shadow-[0_24px_50px_-28px_rgb(58_36_20/0.6)]" {!! $reveal() !!}>
                            <div class="pg-panel rounded-sm px-6 pt-8 pb-8 text-center">
                                @include('themes.pintu-gebyok.partials.gunungan', ['class' => 'mx-auto h-10 text-pg-gold'])
                                <h3 class="mt-3 font-serif text-2xl font-semibold tracking-wide text-pg-deep uppercase">{{ $event->name }}</h3>
                                <x-invitation.event-date :date="$event->date" class="mx-auto mt-6 max-w-[17rem]" />
                                <p class="tc-num mt-5 inline-flex items-center gap-2 text-sm text-pg-ink/85"><svg class="h-4 w-4 text-pg-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Pukul {{ $event->timeLabel() }}</p>
                                <div class="mx-auto my-6 h-px w-16 bg-pg-gold/60"></div>
                                <p class="inline-flex items-start gap-2 font-semibold text-pg-deep"><svg class="mt-0.5 h-4 w-4 shrink-0 text-pg-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $event->venue_name }}</p>
                                @if ($event->address)
                                    <p class="tc-pretty mx-auto mt-2 max-w-xs text-sm leading-relaxed whitespace-pre-line text-pg-ink/80">{{ $event->address }}</p>
                                @endif
                                <div class="mt-6 flex flex-wrap justify-center gap-2">
                                    @if ($event->maps_url)
                                        <a href="{{ $event->maps_url }}" target="_blank" rel="noopener noreferrer" class="tc-btn">Lihat Lokasi</a>
                                    @endif
                                    <a href="{{ $event->googleCalendarUrl($calendarTitle) }}" target="_blank" rel="noopener noreferrer" class="tc-btn-outline">Simpan ke Kalender</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Love story --}}
        @if ($stories->isNotEmpty())
            <section class="px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Perjalanan Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-pg-deep">Cerita Kami</h2>
                </div>
                <div class="mt-12 space-y-10">
                    @foreach ($stories as $story)
                        <article class="text-center" {!! $reveal() !!}>
                            @if ($story->photoUrl())
                                <div class="pg-carved mx-auto mb-5 w-full rounded-sm p-1.5">
                                    <img src="{{ $story->photoUrl() }}" alt="" class="w-full object-cover" loading="lazy">
                                </div>
                            @endif
                            @if ($story->story_date)
                                <p class="tc-num font-serif text-xs font-semibold tracking-[0.3em] text-pg-rose uppercase">{{ $story->story_date }}</p>
                            @endif
                            <h3 class="mt-1 font-script text-4xl text-pg-deep">{{ $story->title }}</h3>
                            <p class="tc-pretty mx-auto mt-3 max-w-sm text-[0.95rem] leading-[1.9] whitespace-pre-line text-pg-ink/85">{{ $story->body }}</p>
                            @if (! $loop->last)
                                <div class="mx-auto mt-10 flex items-center justify-center gap-3 text-pg-gold" aria-hidden="true"><span class="h-px w-12 bg-current"></span>◆<span class="h-px w-12 bg-current"></span></div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Gallery: a carved window grid --}}
        @if ($photos->isNotEmpty())
            <section class="pg-wall px-4 py-20"
                     x-data="{ show: false, index: 0, photos: @js($photos->map->url()->values()) }"
                     x-on:keydown.escape.window="show = false">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="font-serif text-[11px] font-semibold tracking-[0.45em] text-pg-gold uppercase">Momen Kami</p>
                    <h2 class="pg-gilt mt-3 font-script text-5xl">Galeri</h2>
                </div>
                <div class="pg-carved mt-10 grid grid-cols-3 gap-1.5 rounded-md p-1.5" {!! $reveal() !!}>
                    @foreach ($photos as $photo)
                        <button type="button" x-on:click="index = {{ $loop->index }}; show = true" aria-label="Buka foto {{ $loop->iteration }}"
                                @class(['tc-zoom block overflow-hidden bg-pg-deep', 'col-span-2 row-span-2' => $loop->index % 7 === 0])>
                            <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto '.$loop->iteration }}" loading="lazy" class="aspect-square h-full w-full object-cover">
                        </button>
                    @endforeach
                </div>
                <x-invitation.lightbox />
            </section>
        @endif

        {{-- Digital gift --}}
        @if ($giftAccounts->isNotEmpty())
            <section class="px-6 py-20 text-center" x-data="{ zoom: null }" x-on:keydown.escape.window="zoom = null">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Tanda Kasih</p>
                    <h2 class="mt-3 font-script text-5xl text-pg-deep">Amplop Digital</h2>
                    <p class="tc-pretty mx-auto mt-4 max-w-xs text-sm leading-relaxed text-pg-ink/80">Doa restu Anda adalah karunia terindah bagi kami. Bagi yang ingin memberikan tanda kasih, dapat melalui:</p>
                </div>
                <div class="mt-10 space-y-5">
                    @foreach ($giftAccounts as $account)
                        <div {!! $reveal() !!}>
                            <div class="pg-carved rounded-md p-2" x-data="{ copied: false }">
                                <div class="pg-panel rounded-sm px-6 py-7">
                                    <p class="font-serif text-xs font-semibold tracking-[0.3em] text-pg-rose uppercase">{{ $account->provider }}</p>
                                    @if ($account->isQris() && $account->qrisUrl())
                                        <button type="button" x-on:click="zoom = @js($account->qrisUrl())" class="mx-auto mt-4 block w-48 overflow-hidden border border-pg-blush bg-white p-2" aria-label="Perbesar QRIS">
                                            <img src="{{ $account->qrisUrl() }}" alt="QRIS {{ $account->account_name }}" class="w-full" loading="lazy">
                                        </button>
                                        <p class="mt-2 text-xs text-pg-ink/70">Ketuk untuk memperbesar, lalu pindai dengan aplikasi pembayaran.</p>
                                    @elseif ($account->account_number)
                                        <p class="tc-num mt-4 font-serif text-[1.5rem] font-semibold tracking-[0.08em] text-pg-deep">{{ $account->account_number }}</p>
                                    @endif
                                    <p class="mt-1 text-sm">a.n. {{ $account->account_name }}</p>
                                    @if ($account->account_number)
                                        <button type="button" class="tc-btn-outline mt-5" x-on:click="navigator.clipboard.writeText(@js($account->account_number)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })">
                                            <span x-show="!copied">Salin nomor</span>
                                            <span x-show="copied" x-cloak role="status">Tersalin</span>
                                        </button>
                                    @endif
                                </div>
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
            <section id="rsvp" class="bg-pg-blush/50 px-6 py-20 text-center">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Kehadiran</p>
                    <h2 class="mt-3 font-script text-[2.8rem] leading-tight text-pg-deep">
                        {{ $invitation->sectionEnabled('rsvp') && $invitation->sectionEnabled('wishes') ? 'Konfirmasi & Ucapan' : ($invitation->sectionEnabled('rsvp') ? 'Konfirmasi Kehadiran' : 'Ucapan & Doa') }}
                    </h2>
                    <p class="tc-pretty mx-auto mt-4 mb-10 max-w-xs text-sm leading-relaxed text-pg-ink/80">Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
                </div>
                @if ($demo ?? false)
                    @include('themes.pintu-gebyok.livewire.wishes', [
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
        <section class="pg-wall px-6 pt-20 pb-16 text-center text-pg-cream">
            <div {!! $reveal() !!}>
                @include('themes.pintu-gebyok.partials.gunungan', ['class' => 'mx-auto h-24 text-pg-gold'])
                <p class="mt-6 font-serif text-[11px] font-semibold tracking-[0.45em] text-pg-gold uppercase">Matur Nuwun</p>
                @if ($invitation->closing_text)
                    <p class="tc-pretty mx-auto mt-6 max-w-sm text-[0.95rem] leading-[1.95] text-pg-cream/85">{{ $invitation->closing_text }}</p>
                @endif
                <p class="mt-10 text-[11px] tracking-[0.25em] text-pg-cream/70 uppercase">Kami yang berbahagia,</p>
                <p class="pg-gilt mt-2 font-script text-5xl">{{ $groom }} &amp; {{ $bride }}</p>
            </div>
        </section>

        <footer class="bg-pg-deep px-6 py-7 text-center text-[11px] tracking-[0.18em] text-white/80 uppercase">
            Dibuat dengan <a href="{{ config('app.url') }}" class="font-semibold text-white">{{ $siteName ?? config('app.name') }}</a>
        </footer>
    </main>
</x-invitation.layout>
