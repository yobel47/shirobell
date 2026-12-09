{{-- Theme: Lipat Tiga. A gatefold card opens in 3D into the invitation. Receives the data contract from App\Services\InvitationRenderer. --}}
<x-invitation.layout
    :invitation="$invitation" :preview="$preview" :demo="$demo ?? false" :music-url="$musicUrl" :cover-url="$coverUrl" :theme-style="$themeStyle ?? null"
    css="resources/css/themes/lipat-tiga.css"
    class="lt-backdrop font-sans text-lt-ink"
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
    x-bind:class="(opened || opening) && 'lt-open'"
    x-init="if (!opened) { document.documentElement.style.overflow = 'hidden'; window.scrollTo(0, 0); }"
>
    @php
        $dateLabel = $mainDate?->translatedFormat('l, d F Y');
        $dateShort = $mainDate?->format('d . m . Y');
        $groom = $invitation->groom_nickname ?: 'Mempelai Pria';
        $bride = $invitation->bride_nickname ?: 'Mempelai Wanita';
        $monogram = mb_strtoupper(mb_substr($groom, 0, 1).mb_substr($bride, 0, 1));
        $buka = request()->boolean('buka');
        $reveal = fn (string $extra = '') => $buka ? '' : 'x-data="{ v: false }" x-intersect.once.margin.-60px.0px="v = true" x-bind:class="v ? \'lt-in\' : \'lt-r '.$extra.'\'"';
        $countdown = "{ target: new Date('{$countdownTarget}').getTime(), d: 0, h: 0, m: 0, s: 0, tick() { const diff = Math.max(0, this.target - Date.now()); this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24; this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60; }, init() { this.tick(); setInterval(() => this.tick(), 1000); } }";
        $units = ['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'];
    @endphp

    {{-- Cover: a gatefold card tied with a vellum band --}}
    <section x-show="!opened" @if ($buka) x-cloak @endif
             class="lt-cover lt-backdrop fixed inset-0 z-40" x-bind:class="opening && 'is-open'" aria-label="Sampul undangan">
        <div class="lt-cover-fade absolute inset-0 flex flex-col items-center justify-center gap-[max(1.5rem,4svh)] px-5 py-8">
            <p class="lt-chrome tc-rise text-[11px] font-semibold tracking-[0.45em] text-lt-rose uppercase" style="--i: 0">The Wedding of</p>

            <div class="lt-card tc-rise" style="--i: 1">
                {{-- Inside of the card, revealed when the panels open. --}}
                <div class="lt-inner lt-crease flex flex-col items-center justify-center px-6 text-center">
                    <div class="pointer-events-none absolute inset-3 border border-lt-gold/50"></div>
                    <p class="text-[9px] font-semibold tracking-[0.4em] text-lt-rose uppercase">The Wedding of</p>
                    <p class="lt-press mt-3 font-script text-[2.6rem] leading-[1.15] text-lt-deep">{{ $groom }}<span class="block text-2xl text-lt-gold">&amp;</span>{{ $bride }}</p>
                    @if ($dateShort)
                        <p class="tc-num mt-3 text-[10px] tracking-[0.35em] text-lt-ink/80">{{ $dateShort }}</p>
                    @endif
                </div>

                @foreach (['l' => '0 0 100 294', 'r' => '100 0 100 294'] as $side => $viewBox)
                    <div class="lt-flap lt-flap-{{ $side }}">
                        <div class="lt-face text-lt-gold">
                            <svg viewBox="{{ $viewBox }}" preserveAspectRatio="none" fill="none" stroke="currentColor" aria-hidden="true">
                                <rect x="8" y="8" width="184" height="278" stroke-width=".8"/>
                                <rect x="13" y="13" width="174" height="268" stroke-width=".4" opacity=".6"/>
                                <path d="M48 262V124A52 56 0 0 1 152 124V262" stroke-width=".8"/>
                                <path d="M56 262V128A44 48 0 0 1 144 128V262" stroke-width=".4" opacity=".6"/>
                                <path d="M100 36c-10 6-24 6-36 0M100 36c10 6 24 6 36 0" stroke-width=".7"/>
                                @foreach ([72, 82, 118, 128] as $lx)
                                    <ellipse cx="{{ $lx }}" cy="{{ $lx < 100 ? 37 : 37 }}" rx="4" ry="1.6" fill="currentColor" fill-opacity=".35" stroke="none" transform="rotate({{ $lx < 100 ? 20 : -20 }} {{ $lx }} 37)"/>
                                @endforeach
                                <circle cx="100" cy="36" r="2.4" fill="currentColor" stroke="none"/>
                                <text x="100" y="172" text-anchor="middle" fill="currentColor" stroke="none" font-family="Parisienne, cursive" font-size="40">{{ $monogram }}</text>
                            </svg>
                        </div>
                        <div class="lt-back"></div>
                    </div>
                @endforeach

                <div class="lt-band">
                    <div class="lt-band-strip px-4 py-2.5 text-center">
                        <p class="text-[8.5px] font-semibold tracking-[0.25em] text-lt-ink/75 uppercase">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                        <p class="mt-0.5 font-script text-[1.6rem] leading-tight text-lt-deep">{{ $guestName ?: 'Tamu Undangan' }}</p>
                    </div>
                </div>
            </div>

            <div class="lt-chrome text-center">
                <button type="button" x-on:click="open()"
                        class="tc-rise inline-flex min-h-12 items-center gap-2 rounded-full bg-lt-deep px-7 py-3 text-xs font-semibold tracking-[0.25em] text-white uppercase shadow-[0_14px_30px_-12px_rgb(51_64_47/0.7)] transition active:scale-[0.97]" style="--i: 2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16M12 4 4 6v14l8-2M12 4l8 2v14l-8-2"/></svg>
                    Buka Undangan
                </button>
            </div>
        </div>
    </section>

    {{-- Desktop backdrop (lg and up): fixed panel beside the invitation column. --}}
    <aside class="lt-backdrop fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden lg:flex" aria-hidden="true">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
        @endif
        <div class="relative m-auto flex max-w-xl flex-col items-center px-10 text-center">
            <div class="lt-crease relative px-16 py-14 shadow-[0_40px_60px_-30px_rgb(51_64_47/0.45)]">
                <div class="pointer-events-none absolute inset-3 border border-lt-gold/50"></div>
                <p class="text-xs font-semibold tracking-[0.45em] text-lt-rose uppercase">The Wedding of</p>
                <p class="lt-press mt-4 font-script text-7xl leading-[1.15] text-lt-deep">{{ $groom }}<span class="block text-4xl text-lt-gold">&amp;</span>{{ $bride }}</p>
                @if ($dateLabel)
                    <p class="tc-num mt-5 text-sm tracking-[0.3em] text-lt-ink/80 uppercase">{{ $dateLabel }}</p>
                @endif
                @if ($countdownTarget)
                    <div class="mt-8 grid grid-cols-4 gap-4" x-data="{{ $countdown }}">
                        @foreach ($units as $unit => $label)
                            <div>
                                <p class="tc-num lt-press font-serif text-4xl font-semibold text-lt-deep" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                                <p class="mt-1 text-[10px] tracking-[0.2em] text-lt-ink/75 uppercase">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </aside>

    <main id="mulai" class="relative z-10 mx-auto max-w-md overflow-x-clip bg-lt-cream shadow-[0_0_70px_rgb(51_64_47/0.25)] lg:mr-0">
        {{-- Hero: the opened card --}}
        <section class="flex min-h-svh items-center justify-center px-5 py-10">
            <div class="lt-crease relative w-full px-6 pt-14 pb-14 text-center shadow-[0_30px_60px_-35px_rgb(51_64_47/0.5)]">
                <div class="pointer-events-none absolute inset-3 border border-lt-gold/50"></div>
                <p class="lt-hero-in text-[11px] font-semibold tracking-[0.45em] text-lt-rose uppercase" style="--i: 0">The Wedding of</p>
                <div class="lt-hero-in relative mx-auto mt-8 w-48" style="--i: 1">
                    <div class="lt-oval absolute -inset-2.5 border border-lt-gold/60"></div>
                    <div class="lt-oval relative h-64 w-48 overflow-hidden bg-lt-blush">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->coupleName() }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center font-script text-6xl text-lt-rose">{{ $monogram }}</div>
                        @endif
                    </div>
                </div>
                <h2 class="lt-hero-in lt-press mt-8 font-script text-[3.4rem] leading-[1.1] text-lt-deep" style="--i: 2">{{ $groom }}<span class="block text-3xl text-lt-gold">&amp;</span>{{ $bride }}</h2>
                @if ($dateLabel)
                    <p class="lt-hero-in tc-num mt-5 text-[11px] tracking-[0.25em] text-lt-ink/85 uppercase" style="--i: 3">{{ $dateLabel }}</p>
                @endif
            </div>
        </section>

        {{-- Opening & quote --}}
        <section class="px-8 pt-8 pb-16 text-center">
            <div {!! $reveal('lt-from-top') !!}>
                @if ($invitation->quote_text)
                    <blockquote class="tc-pretty font-serif text-[1.35rem] leading-snug text-lt-deep italic">&ldquo;{{ $invitation->quote_text }}&rdquo;</blockquote>
                    @if ($invitation->quote_source)
                        <p class="tc-eyebrow mt-5">{{ $invitation->quote_source }}</p>
                    @endif
                @endif
            </div>
            @if ($invitation->opening_text)
                <p @class(['tc-pretty mx-auto max-w-sm text-[0.95rem] leading-[1.9] text-lt-ink/85', 'mt-12' => $invitation->quote_text]) {!! $reveal('lt-from-top') !!}>{{ $invitation->opening_text }}</p>
            @endif
        </section>

        {{-- Couple: a two-panel fold --}}
        <section class="px-5 pb-20 text-center">
            <p class="tc-eyebrow" {!! $reveal() !!}>Mempelai</p>
            <div class="mt-10 grid grid-cols-2 gap-0 shadow-[0_24px_50px_-30px_rgb(51_64_47/0.45)]">
                @foreach (['groom' => $groomPhotoUrl, 'bride' => $bridePhotoUrl] as $side => $photo)
                    @php
                        $nickname = $invitation->{$side.'_nickname'};
                        $fullname = $invitation->{$side.'_fullname'} ?: $nickname;
                        $father = $invitation->{$side.'_father'};
                        $mother = $invitation->{$side.'_mother'};
                        $instagram = $invitation->{$side.'_instagram'};
                    @endphp
                    <div class="bg-white px-3 pt-7 pb-7 {{ $loop->first ? 'shadow-[inset_-1px_0_0_rgb(0_0_0/0.06)]' : '' }}" {!! $reveal($loop->first ? 'lt-from-r' : '') !!}>
                        <div class="lt-oval mx-auto h-40 w-28 overflow-hidden bg-lt-blush ring-1 ring-lt-gold/60 ring-offset-4">
                            @if ($photo)
                                <img src="{{ $photo }}" alt="Foto {{ $fullname }}" class="h-full w-full object-cover" loading="lazy">
                            @else
                                <div class="flex h-full items-center justify-center font-script text-5xl text-lt-rose">{{ mb_substr((string) $nickname, 0, 1) }}</div>
                            @endif
                        </div>
                        <p class="mt-5 text-[9px] font-semibold tracking-[0.25em] text-lt-rose uppercase">{{ $side === 'groom' ? 'Mempelai Pria' : 'Mempelai Wanita' }}</p>
                        <h3 class="lt-press mt-1 font-script text-[2.1rem] leading-tight text-lt-deep">{{ $nickname }}</h3>
                        <p class="mt-1 font-serif text-[0.95rem] leading-snug font-semibold text-lt-ink">{{ $fullname }}</p>
                        @if ($father || $mother)
                            <p class="mt-2 text-[11px] leading-relaxed text-lt-ink/80">
                                {{ $invitation->{$side.'_child_order'} ?: ($side === 'groom' ? 'Putra dari' : 'Putri dari') }}<br>
                                {{ $father }}@if ($father && $mother) &amp; @endif{{ $mother }}
                            </p>
                        @endif
                        @if ($instagram)
                            <a href="https://instagram.com/{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-[11px] font-semibold text-lt-rose underline">{{ '@'.$instagram }}</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Countdown --}}
        @if ($countdownTarget)
            <section class="bg-lt-deep px-6 py-16 text-center text-white" x-data="{{ $countdown }}">
                <p class="text-[11px] font-semibold tracking-[0.45em] text-lt-gold uppercase">Save the Date</p>
                <h2 class="mt-3 font-script text-5xl">Menuju Hari Bahagia</h2>
                <div class="mt-10 grid grid-cols-4 divide-x divide-white/15 border-y border-white/15 py-5" {!! $reveal('lt-from-top') !!}>
                    @foreach ($units as $unit => $label)
                        <div>
                            <p class="tc-num font-serif text-4xl leading-none font-semibold" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-2 text-[10px] tracking-[0.2em] text-white/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Events --}}
        @if ($events->isNotEmpty())
            <section class="px-5 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Waktu &amp; Tempat</p>
                    <h2 class="lt-press mt-3 font-script text-5xl text-lt-deep">Rangkaian Acara</h2>
                </div>
                <div class="mt-10 space-y-6">
                    @foreach ($events as $event)
                        <article class="lt-crease relative px-6 pt-9 pb-8 text-center shadow-[0_24px_50px_-30px_rgb(51_64_47/0.45)]" {!! $reveal($loop->odd ? '' : 'lt-from-r') !!}>
                            <div class="pointer-events-none absolute inset-2.5 border border-lt-gold/40"></div>
                            <h3 class="font-serif text-3xl font-semibold text-lt-deep">{{ $event->name }}</h3>
                            <x-invitation.event-date :date="$event->date" class="mx-auto mt-6 max-w-[17rem]" />
                            <p class="tc-num mt-5 inline-flex items-center gap-2 text-sm text-lt-ink/85"><svg class="h-4 w-4 text-lt-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Pukul {{ $event->timeLabel() }}</p>
                            <div class="mx-auto my-6 h-px w-16 bg-lt-gold/60"></div>
                            <p class="inline-flex items-start gap-2 font-semibold text-lt-deep"><svg class="mt-0.5 h-4 w-4 shrink-0 text-lt-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $event->venue_name }}</p>
                            @if ($event->address)
                                <p class="tc-pretty mx-auto mt-2 max-w-xs text-sm leading-relaxed whitespace-pre-line text-lt-ink/80">{{ $event->address }}</p>
                            @endif
                            <div class="relative mt-6 flex flex-wrap justify-center gap-2">
                                @if ($event->maps_url)
                                    <a href="{{ $event->maps_url }}" target="_blank" rel="noopener noreferrer" class="tc-btn">Lihat Lokasi</a>
                                @endif
                                <a href="{{ $event->googleCalendarUrl($calendarTitle) }}" target="_blank" rel="noopener noreferrer" class="tc-btn-outline">Simpan ke Kalender</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Love story --}}
        @if ($stories->isNotEmpty())
            <section class="bg-lt-blush/70 px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Perjalanan Kami</p>
                    <h2 class="lt-press mt-3 font-script text-5xl text-lt-deep">Cerita Kami</h2>
                </div>
                <ol class="mt-12 space-y-5">
                    @foreach ($stories as $story)
                        <li class="bg-white p-6 shadow-[0_18px_40px_-28px_rgb(51_64_47/0.5)]" {!! $reveal('lt-from-top') !!}>
                            <div class="flex items-baseline gap-3">
                                <span class="tc-num font-serif text-3xl text-lt-gold">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    @if ($story->story_date)
                                        <p class="tc-num text-[10px] font-semibold tracking-[0.25em] text-lt-rose uppercase">{{ $story->story_date }}</p>
                                    @endif
                                    <h3 class="font-serif text-2xl font-semibold text-lt-deep">{{ $story->title }}</h3>
                                </div>
                            </div>
                            @if ($story->photoUrl())
                                <img src="{{ $story->photoUrl() }}" alt="" class="mt-3 w-full object-cover" loading="lazy">
                            @endif
                            <p class="tc-pretty mt-3 text-sm leading-[1.8] whitespace-pre-line text-lt-ink/85">{{ $story->body }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        {{-- Gallery: a zine folded like an accordion --}}
        @if ($photos->isNotEmpty())
            <section class="py-20"
                     x-data="{ show: false, index: 0, photos: @js($photos->map->url()->values()) }"
                     x-on:keydown.escape.window="show = false">
                <div class="px-6 text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Momen Kami</p>
                    <h2 class="lt-press mt-3 font-script text-5xl text-lt-deep">Galeri</h2>
                    <p class="mt-2 text-xs text-lt-ink/70">Geser lipatannya, ketuk untuk memperbesar</p>
                </div>
                <div class="lt-zine mt-10 flex overflow-x-auto px-[19%] py-6">
                    @foreach ($photos as $photo)
                        <button type="button" x-on:click="index = {{ $loop->index }}; show = true" aria-label="Buka foto {{ $loop->iteration }}"
                                class="lt-zine-panel relative bg-white p-2 shadow-[0_20px_40px_-24px_rgb(0_0_0/0.45)]">
                            <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto '.$loop->iteration }}" loading="lazy" class="aspect-[3/4] w-full object-cover">
                        </button>
                    @endforeach
                </div>
                <x-invitation.lightbox />
            </section>
        @endif

        {{-- Digital gift --}}
        @if ($giftAccounts->isNotEmpty())
            <section class="bg-lt-blush/70 px-6 py-20 text-center" x-data="{ zoom: null }" x-on:keydown.escape.window="zoom = null">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Tanda Kasih</p>
                    <h2 class="lt-press mt-3 font-script text-5xl text-lt-deep">Amplop Digital</h2>
                    <p class="tc-pretty mx-auto mt-4 max-w-xs text-sm leading-relaxed text-lt-ink/80">Doa restu Anda adalah karunia terindah bagi kami. Bagi yang ingin memberikan tanda kasih, dapat melalui:</p>
                </div>
                <div class="mt-10 space-y-5">
                    @foreach ($giftAccounts as $account)
                        <div {!! $reveal($loop->odd ? '' : 'lt-from-r') !!}>
                            <div class="lt-crease relative px-6 py-7 shadow-[0_24px_50px_-30px_rgb(51_64_47/0.45)]" x-data="{ copied: false }">
                                <p class="text-[10px] font-semibold tracking-[0.3em] text-lt-rose uppercase">{{ $account->provider }}</p>
                                @if ($account->isQris() && $account->qrisUrl())
                                    <button type="button" x-on:click="zoom = @js($account->qrisUrl())" class="mx-auto mt-4 block w-48 overflow-hidden border border-lt-blush bg-white p-2" aria-label="Perbesar QRIS">
                                        <img src="{{ $account->qrisUrl() }}" alt="QRIS {{ $account->account_name }}" class="w-full" loading="lazy">
                                    </button>
                                    <p class="mt-2 text-xs text-lt-ink/70">Ketuk untuk memperbesar, lalu pindai dengan aplikasi pembayaran.</p>
                                @elseif ($account->account_number)
                                    <p class="tc-num lt-press mt-4 font-serif text-[1.7rem] font-semibold tracking-[0.08em] text-lt-deep">{{ $account->account_number }}</p>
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
            <section id="rsvp" class="px-6 py-20 text-center">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Kehadiran</p>
                    <h2 class="lt-press mt-3 font-script text-[2.6rem] leading-tight text-lt-deep">
                        {{ $invitation->sectionEnabled('rsvp') && $invitation->sectionEnabled('wishes') ? 'Konfirmasi & Ucapan' : ($invitation->sectionEnabled('rsvp') ? 'Konfirmasi Kehadiran' : 'Ucapan & Doa') }}
                    </h2>
                    <p class="tc-pretty mx-auto mt-4 mb-10 max-w-xs text-sm leading-relaxed text-lt-ink/80">Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
                </div>
                @if ($demo ?? false)
                    @include('themes.lipat-tiga.livewire.wishes', [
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
        <section class="px-5 pt-4 pb-16">
            <div class="lt-crease relative px-8 py-14 text-center shadow-[0_30px_60px_-35px_rgb(51_64_47/0.5)]" {!! $reveal('lt-from-top') !!}>
                <div class="pointer-events-none absolute inset-3 border border-lt-gold/50"></div>
                <p class="tc-eyebrow">Terima Kasih</p>
                @if ($invitation->closing_text)
                    <p class="tc-pretty mx-auto mt-6 max-w-sm text-[0.95rem] leading-[1.9] text-lt-ink/85">{{ $invitation->closing_text }}</p>
                @endif
                <p class="mt-10 text-[11px] tracking-[0.25em] text-lt-ink/70 uppercase">Kami yang berbahagia,</p>
                <p class="lt-press mt-2 font-script text-5xl text-lt-deep">{{ $groom }} &amp; {{ $bride }}</p>
            </div>
        </section>

        <footer class="bg-lt-deep px-6 py-7 text-center text-[11px] tracking-[0.18em] text-white/80 uppercase">
            Dibuat dengan <a href="{{ config('app.url') }}" class="font-semibold text-white">{{ $siteName ?? config('app.name') }}</a>
        </footer>
    </main>
</x-invitation.layout>
