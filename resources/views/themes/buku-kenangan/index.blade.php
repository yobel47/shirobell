{{-- Theme: Buku Kenangan. A cloth-bound book opens into the invitation. Receives the data contract from App\Services\InvitationRenderer. --}}
<x-invitation.layout
    :invitation="$invitation" :preview="$preview" :demo="$demo ?? false" :music-url="$musicUrl" :cover-url="$coverUrl" :theme-style="$themeStyle ?? null"
    css="resources/css/themes/buku-kenangan.css"
    class="bk-wood font-sans text-bk-ink"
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
    x-bind:class="(opened || opening) && 'bk-open'"
    x-init="if (!opened) { document.documentElement.style.overflow = 'hidden'; window.scrollTo(0, 0); }"
>
    @php
        $dateLabel = $mainDate?->translatedFormat('l, d F Y');
        $dateShort = $mainDate?->format('d . m . Y');
        $groom = $invitation->groom_nickname ?: 'Mempelai Pria';
        $bride = $invitation->bride_nickname ?: 'Mempelai Wanita';
        $monogram = mb_strtoupper(mb_substr($groom, 0, 1).mb_substr($bride, 0, 1));
        $buka = request()->boolean('buka');
        $reveal = fn () => $buka ? '' : 'x-data="{ v: false }" x-intersect.once.margin.-60px.0px="v = true" x-bind:class="v ? \'bk-in\' : \'bk-r\'"';
        $countdown = "{ target: new Date('{$countdownTarget}').getTime(), d: 0, h: 0, m: 0, s: 0, tick() { const diff = Math.max(0, this.target - Date.now()); this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24; this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60; }, init() { this.tick(); setInterval(() => this.tick(), 1000); } }";
        $units = ['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'];
        $corners = ['top-0 left-0 rounded-tl-[3px]' => 'polygon(0 0, 100% 0, 0 100%)', 'top-0 right-0 rounded-tr-[6px]' => 'polygon(0 0, 100% 0, 100% 100%)', 'bottom-0 left-0 rounded-bl-[3px]' => 'polygon(0 0, 0 100%, 100% 100%)', 'bottom-0 right-0 rounded-br-[6px]' => 'polygon(100% 0, 100% 100%, 0 100%)'];
    @endphp

    {{-- Cover: a book on the table --}}
    <section x-show="!opened" @if ($buka) x-cloak @endif
             class="bk-cover-section bk-wood fixed inset-0 z-40" x-bind:class="opening && 'is-open'" aria-label="Sampul undangan">
        <div class="bk-fade absolute inset-0 flex flex-col items-center justify-center gap-[max(1.75rem,5svh)] px-5 py-8">
            <p class="bk-chrome tc-rise text-[11px] font-semibold tracking-[0.45em] text-bk-gold uppercase" style="--i: 0">Buka buku kisah kami</p>

            <div class="bk-scene tc-rise" style="--i: 1">
                <div class="bk-book">
                    {{-- First page, revealed under the cover --}}
                    <div class="bk-pages flex flex-col items-center justify-center px-5 text-center">
                        <p class="text-[8px] font-semibold tracking-[0.4em] text-bk-rose uppercase">The Wedding of</p>
                        <p class="mt-2 font-script text-[2.2rem] leading-[1.1] text-bk-deep">{{ $groom }}<span class="block text-xl text-bk-gold">&amp;</span>{{ $bride }}</p>
                        @if ($dateShort)
                            <p class="tc-num mt-2 text-[9px] tracking-[0.3em] text-bk-ink/80">{{ $dateShort }}</p>
                        @endif
                    </div>

                    @for ($l = 1; $l <= 3; $l++)
                        <div class="bk-leaf" style="--z: {{ $l }}px">
                            <div class="bk-side"></div>
                            <div class="bk-side"></div>
                        </div>
                    @endfor

                    <div class="bk-cover">
                        <div class="bk-side">
                            @foreach ($corners as $pos => $clip)
                                <span class="bk-corner {{ $pos }}" style="clip-path: {{ $clip }}"></span>
                            @endforeach
                            <div class="absolute inset-[9%] border border-bk-gold/70"></div>
                            <div class="absolute inset-[11%] border border-bk-gold/35"></div>
                            <div class="absolute inset-0 flex flex-col items-center justify-center px-[16%] text-center">
                                <p class="bk-foil text-[8px] font-semibold tracking-[0.45em] uppercase">Kisah Kami</p>
                                <p class="bk-foil mt-2 font-script text-[2.4rem] leading-[1.05]">{{ $groom }}<span class="block text-xl">&amp;</span>{{ $bride }}</p>
                                @if ($dateShort)
                                    <p class="bk-foil tc-num mt-2 text-[8px] tracking-[0.35em]">{{ $dateShort }}</p>
                                @endif
                                {{-- Name label glued to the cover --}}
                                <div class="bk-label mt-5 w-full rounded-sm bg-[#fffcf6] px-2 py-2 shadow-[0_2px_4px_rgb(0_0_0/0.3)] ring-1 ring-bk-gold/50 ring-offset-2 ring-offset-transparent">
                                    <p class="text-[7px] font-semibold tracking-[0.2em] text-bk-ink/75 uppercase">Kepada Yth.</p>
                                    <p class="mt-0.5 font-script text-[1.35rem] leading-tight text-bk-deep">{{ $guestName ?: 'Tamu Undangan' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="bk-side bk-endpaper"></div>
                    </div>
                </div>
            </div>

            <div class="bk-chrome text-center">
                <button type="button" x-on:click="open()"
                        class="tc-rise inline-flex min-h-12 items-center gap-2 rounded-full bg-[#fffcf6] px-7 py-3 text-xs font-semibold tracking-[0.25em] text-bk-deep uppercase shadow-lg transition active:scale-[0.97]" style="--i: 2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.04A8.97 8.97 0 0 0 6 3.75c-1.05 0-2.06.18-3 .51v14.25A8.99 8.99 0 0 1 6 18c2.3 0 4.4.87 6 2.29m0-14.25a8.97 8.97 0 0 1 6-2.29c1.05 0 2.06.18 3 .51v14.25A8.99 8.99 0 0 0 18 18a8.97 8.97 0 0 0-6 2.29m0-14.25v14.25"/></svg>
                    Buka Undangan
                </button>
            </div>
        </div>
    </section>

    {{-- Desktop backdrop (lg and up): fixed panel beside the invitation column. --}}
    <aside class="bk-wood fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden text-bk-cream lg:flex" aria-hidden="true">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30">
        @endif
        <div class="relative m-auto flex max-w-xl flex-col items-center px-10 text-center">
            <p class="bk-foil text-xs font-semibold tracking-[0.5em] uppercase">The Wedding of</p>
            <p class="bk-foil mt-4 font-script text-8xl leading-[1.05]">{{ $groom }}<span class="block text-5xl">&amp;</span>{{ $bride }}</p>
            @if ($dateLabel)
                <p class="tc-num mt-6 text-sm tracking-[0.3em] text-bk-cream/85 uppercase">{{ $dateLabel }}</p>
            @endif
            @if ($countdownTarget)
                <div class="mt-10 grid grid-cols-4 gap-3" x-data="{{ $countdown }}">
                    @foreach ($units as $unit => $label)
                        <div class="bk-page w-20 rounded-sm py-3 text-bk-deep shadow-lg" style="rotate: {{ ['-2deg', '1deg', '-1deg', '2deg'][$loop->index] }}">
                            <p class="tc-num font-serif text-3xl font-semibold text-bk-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-1 text-[9px] tracking-[0.18em] text-bk-ink/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>

    <main id="mulai" class="bk-lined relative z-10 mx-auto max-w-md overflow-x-clip shadow-[0_0_80px_rgb(0_0_0/0.55)] lg:mr-0">
        {{-- Hero: the first page --}}
        <section class="bk-page relative flex min-h-svh flex-col items-center justify-center px-7 pt-16 pb-16 text-center">
            <div class="bk-bookmark absolute top-0 right-8 h-24 w-6 bg-bk-rose shadow-md" aria-hidden="true"></div>
            <p class="bk-hero-in text-[11px] font-semibold tracking-[0.45em] text-bk-rose uppercase" style="--i: 0">The Wedding of</p>
            <div class="bk-hero-in mt-9" style="--i: 1">
                <div class="bk-photo bg-white p-3 pb-10 shadow-[0_20px_40px_-20px_rgb(0_0_0/0.45)]" style="--rot: -2deg">
                    <div class="h-[min(44svh,20rem)] w-[min(62vw,14.5rem)] overflow-hidden bg-bk-blush">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->coupleName() }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center font-script text-7xl text-bk-rose">{{ $monogram }}</div>
                        @endif
                    </div>
                    @if ($dateShort)
                        <p class="tc-num absolute inset-x-0 bottom-3 font-script text-xl text-bk-deep">{{ $dateShort }}</p>
                    @endif
                </div>
            </div>
            <h2 class="bk-hero-in mt-9 font-script text-[3.6rem] leading-[1.05] text-bk-deep" style="--i: 2">{{ $groom }}<span class="block text-3xl text-bk-gold">&amp;</span>{{ $bride }}</h2>
            @if ($dateLabel)
                <p class="bk-hero-in tc-num mt-5 text-[11px] tracking-[0.25em] text-bk-ink/85 uppercase" style="--i: 3">{{ $dateLabel }}</p>
            @endif
        </section>

        {{-- Opening & quote --}}
        <section class="px-8 pt-16 pb-16 text-center">
            <div {!! $reveal() !!}>
                @if ($invitation->quote_text)
                    <blockquote class="tc-pretty font-serif text-[1.2rem] leading-[1.6] text-bk-deep italic">&ldquo;{{ $invitation->quote_text }}&rdquo;</blockquote>
                    @if ($invitation->quote_source)
                        <p class="tc-eyebrow mt-5">{{ $invitation->quote_source }}</p>
                    @endif
                @endif
            </div>
            @if ($invitation->opening_text)
                <p @class(['tc-pretty mx-auto max-w-sm font-serif text-[1rem] leading-[2] text-bk-ink/85', 'mt-12' => $invitation->quote_text]) {!! $reveal() !!}>{{ $invitation->opening_text }}</p>
            @endif
        </section>

        {{-- Couple --}}
        <section class="px-6 pb-20 text-center">
            <p class="tc-eyebrow" {!! $reveal() !!}>Mempelai</p>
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
                        <div class="bk-photo mx-auto w-52 bg-white p-2.5 pb-3 shadow-[0_18px_36px_-18px_rgb(0_0_0/0.45)]" style="--rot: {{ $loop->first ? '-2deg' : '2deg' }}">
                            <div class="aspect-[4/5] overflow-hidden bg-bk-blush">
                                @if ($photo)
                                    <img src="{{ $photo }}" alt="Foto {{ $fullname }}" class="h-full w-full object-cover" loading="lazy">
                                @else
                                    <div class="flex h-full items-center justify-center font-script text-7xl text-bk-rose">{{ mb_substr((string) $nickname, 0, 1) }}</div>
                                @endif
                            </div>
                            <p class="mt-1 font-script text-3xl text-bk-deep">{{ $nickname }}</p>
                        </div>
                        <p class="mt-6 text-[10px] font-semibold tracking-[0.3em] text-bk-rose uppercase">{{ $side === 'groom' ? 'Mempelai Pria' : 'Mempelai Wanita' }}</p>
                        <p class="mt-1 font-serif text-xl font-semibold text-bk-deep">{{ $fullname }}</p>
                        @if ($father || $mother)
                            <p class="mt-2 text-sm leading-relaxed text-bk-ink/80">
                                {{ $invitation->{$side.'_child_order'} ?: ($side === 'groom' ? 'Putra dari' : 'Putri dari') }}<br>
                                {{ $father }}@if ($father && $mother) &amp; @endif{{ $mother }}
                            </p>
                        @endif
                        @if ($instagram)
                            <a href="https://instagram.com/{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="tc-btn-outline mt-4 px-4 py-2">{{ '@'.$instagram }}</a>
                        @endif
                    </div>
                    @if ($loop->first)
                        <p class="font-script text-6xl text-bk-gold" aria-hidden="true">&amp;</p>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- Countdown: torn calendar pages --}}
        @if ($countdownTarget)
            <section class="bk-wood px-6 py-16 text-center text-bk-cream" x-data="{{ $countdown }}">
                <p class="bk-foil text-[11px] font-semibold tracking-[0.45em] uppercase">Save the Date</p>
                <h2 class="mt-3 font-script text-5xl">Menuju Hari Bahagia</h2>
                <div class="mt-10 grid grid-cols-4 gap-2.5" {!! $reveal() !!}>
                    @foreach ($units as $unit => $label)
                        <div class="bk-page rounded-sm pt-2 pb-3 text-bk-deep shadow-lg" style="rotate: {{ ['-2deg', '1deg', '-1deg', '2deg'][$loop->index] }}">
                            <div class="mx-2 mb-2 h-1.5 rounded-full bg-bk-rose/70"></div>
                            <p class="tc-num font-serif text-3xl leading-none font-semibold text-bk-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-1.5 text-[9px] tracking-[0.18em] text-bk-ink/80 uppercase">{{ $label }}</p>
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
                    <h2 class="mt-3 font-script text-5xl text-bk-deep">Rangkaian Acara</h2>
                </div>
                <div class="mt-10 space-y-7">
                    @foreach ($events as $event)
                        <article class="bk-page relative rounded-r-md px-6 pt-9 pb-8 text-center shadow-[0_24px_50px_-28px_rgb(63_42_29/0.55)]" {!! $reveal() !!}>
                            <div class="bk-bookmark absolute top-0 right-6 h-14 w-5 bg-bk-gold/80" aria-hidden="true"></div>
                            <p class="text-[10px] font-semibold tracking-[0.3em] text-bk-rose uppercase">Bab {{ $loop->iteration }}</p>
                            <h3 class="mt-1 font-serif text-3xl font-semibold text-bk-deep">{{ $event->name }}</h3>
                            <x-invitation.event-date :date="$event->date" class="mx-auto mt-6 max-w-[17rem]" />
                            <p class="tc-num mt-5 inline-flex items-center gap-2 text-sm text-bk-ink/85"><svg class="h-4 w-4 text-bk-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Pukul {{ $event->timeLabel() }}</p>
                            <div class="mx-auto my-6 h-px w-16 bg-bk-gold/60"></div>
                            <p class="inline-flex items-start gap-2 font-semibold text-bk-deep"><svg class="mt-0.5 h-4 w-4 shrink-0 text-bk-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $event->venue_name }}</p>
                            @if ($event->address)
                                <p class="tc-pretty mx-auto mt-2 max-w-xs text-sm leading-relaxed whitespace-pre-line text-bk-ink/80">{{ $event->address }}</p>
                            @endif
                            <div class="mt-6 flex flex-wrap justify-center gap-2">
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

        {{-- Love story: journal entries --}}
        @if ($stories->isNotEmpty())
            <section class="bg-bk-blush/60 px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Perjalanan Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-bk-deep">Cerita Kami</h2>
                </div>
                <div class="mt-12 space-y-8">
                    @foreach ($stories as $story)
                        <article class="bk-lined rounded-r-md px-6 pt-7 pb-6 shadow-[0_18px_40px_-26px_rgb(63_42_29/0.55)]" style="--rot: {{ $loop->odd ? '-0.8deg' : '0.8deg' }}" {!! $reveal() !!}>
                            @if ($story->story_date)
                                <p class="tc-num font-script text-2xl text-bk-rose">{{ $story->story_date }}</p>
                            @endif
                            <h3 class="font-serif text-2xl font-semibold text-bk-deep">{{ $story->title }}</h3>
                            @if ($story->photoUrl())
                                <div class="bk-photo mt-4 bg-white p-2" style="--rot: 1deg">
                                    <img src="{{ $story->photoUrl() }}" alt="" class="w-full object-cover" loading="lazy">
                                </div>
                            @endif
                            <p class="tc-pretty mt-2 font-serif text-[1rem] leading-[2] whitespace-pre-line text-bk-ink/90">{{ $story->body }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Gallery: an album page --}}
        @if ($photos->isNotEmpty())
            <section class="bk-page px-5 py-20"
                     x-data="{ show: false, index: 0, photos: @js($photos->map->url()->values()) }"
                     x-on:keydown.escape.window="show = false">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Momen Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-bk-deep">Album Kenangan</h2>
                </div>
                <div class="mt-12 grid grid-cols-2 gap-x-5 gap-y-7">
                    @foreach ($photos as $photo)
                        <div {!! $reveal() !!}>
                            <button type="button" x-on:click="index = {{ $loop->index }}; show = true" aria-label="Buka foto {{ $loop->iteration }}"
                                    class="bk-photo tc-zoom block w-full bg-white p-1.5 shadow-[0_14px_28px_-14px_rgb(0_0_0/0.45)]" style="--rot: {{ [-3, 2, 3, -2, -1, 3][$loop->index % 6] }}deg">
                                <span class="block overflow-hidden">
                                    <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto '.$loop->iteration }}" loading="lazy" class="aspect-square w-full object-cover">
                                </span>
                            </button>
                        </div>
                    @endforeach
                </div>
                <x-invitation.lightbox />
            </section>
        @endif

        {{-- Digital gift --}}
        @if ($giftAccounts->isNotEmpty())
            <section class="bg-bk-blush/60 px-6 py-20 text-center" x-data="{ zoom: null }" x-on:keydown.escape.window="zoom = null">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Tanda Kasih</p>
                    <h2 class="mt-3 font-script text-5xl text-bk-deep">Amplop Digital</h2>
                    <p class="tc-pretty mx-auto mt-4 max-w-xs text-sm leading-relaxed text-bk-ink/80">Doa restu Anda adalah karunia terindah bagi kami. Bagi yang ingin memberikan tanda kasih, dapat melalui:</p>
                </div>
                <div class="mt-10 space-y-5">
                    @foreach ($giftAccounts as $account)
                        <div {!! $reveal() !!}>
                            <div class="bk-page rounded-r-md px-6 py-7 shadow-[0_24px_50px_-30px_rgb(63_42_29/0.5)]" x-data="{ copied: false }">
                                <p class="text-[10px] font-semibold tracking-[0.3em] text-bk-rose uppercase">{{ $account->provider }}</p>
                                @if ($account->isQris() && $account->qrisUrl())
                                    <button type="button" x-on:click="zoom = @js($account->qrisUrl())" class="mx-auto mt-4 block w-48 overflow-hidden border border-bk-blush bg-white p-2" aria-label="Perbesar QRIS">
                                        <img src="{{ $account->qrisUrl() }}" alt="QRIS {{ $account->account_name }}" class="w-full" loading="lazy">
                                    </button>
                                    <p class="mt-2 text-xs text-bk-ink/70">Ketuk untuk memperbesar, lalu pindai dengan aplikasi pembayaran.</p>
                                @elseif ($account->account_number)
                                    <p class="tc-num mt-4 font-serif text-[1.6rem] font-semibold tracking-[0.08em] text-bk-deep">{{ $account->account_number }}</p>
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
                    <h2 class="mt-3 font-script text-[2.8rem] leading-tight text-bk-deep">
                        {{ $invitation->sectionEnabled('rsvp') && $invitation->sectionEnabled('wishes') ? 'Konfirmasi & Ucapan' : ($invitation->sectionEnabled('rsvp') ? 'Konfirmasi Kehadiran' : 'Ucapan & Doa') }}
                    </h2>
                    <p class="tc-pretty mx-auto mt-4 mb-10 max-w-xs text-sm leading-relaxed text-bk-ink/80">Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
                </div>
                @if ($demo ?? false)
                    @include('themes.buku-kenangan.livewire.wishes', [
                        'submitted' => false, 'rsvpEnabled' => true, 'wishesEnabled' => true, 'attendance' => 'yes',
                        'attendanceOptions' => \App\Enums\Attendance::cases(), 'maxPax' => 2, 'preview' => true,
                        'wishes' => $demoWishes, 'total' => $demoWishes->count(),
                    ])
                @else
                    <livewire:invitation.public-wishes :invitation="$invitation" :guest-id="$guest?->id" :guest-name="$guestName" :preview="$preview" />
                @endif
            </section>
        @endif

        {{-- Closing: the last page --}}
        <section class="bk-wood px-5 py-16">
            <div class="bk-page relative rounded-r-md px-8 py-14 text-center shadow-[0_30px_60px_-30px_rgb(0_0_0/0.6)]" {!! $reveal() !!}>
                <div class="bk-bookmark absolute top-0 right-8 h-20 w-6 bg-bk-rose shadow-md" aria-hidden="true"></div>
                <p class="tc-eyebrow">Terima Kasih</p>
                @if ($invitation->closing_text)
                    <p class="tc-pretty mx-auto mt-6 max-w-sm font-serif text-[1rem] leading-[1.95] text-bk-ink/85">{{ $invitation->closing_text }}</p>
                @endif
                <p class="mt-10 text-[11px] tracking-[0.25em] text-bk-ink/70 uppercase">Kami yang berbahagia,</p>
                <p class="mt-2 font-script text-5xl text-bk-deep">{{ $groom }} &amp; {{ $bride }}</p>
                <p class="mt-6 font-script text-2xl text-bk-gold">~ Tamat, dan kisah baru dimulai ~</p>
            </div>
        </section>

        <footer class="bg-bk-deep px-6 py-7 text-center text-[11px] tracking-[0.18em] text-white/80 uppercase">
            Dibuat dengan <a href="{{ config('app.url') }}" class="font-semibold text-white">{{ $siteName ?? config('app.name') }}</a>
        </footer>
    </main>
</x-invitation.layout>
