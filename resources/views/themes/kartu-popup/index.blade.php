{{-- Theme: Kartu Pop-up. A folded card opens and its paper garden stands up layer by layer. Receives the data contract from App\Services\InvitationRenderer. --}}
<x-invitation.layout
    :invitation="$invitation" :preview="$preview" :demo="$demo ?? false" :music-url="$musicUrl" :cover-url="$coverUrl" :theme-style="$themeStyle ?? null"
    css="resources/css/themes/kartu-popup.css"
    class="pu-linen font-sans text-pu-ink"
    x-data="{
        opened: {{ request()->boolean('buka') ? 'true' : 'false' }},
        opening: false,
        playing: false,
        open() {
            if (this.opening) return;
            this.opening = true;
            if (this.$refs.music) { this.$refs.music.play().then(() => this.playing = true).catch(() => {}); }
            const instant = matchMedia('(prefers-reduced-motion: reduce)').matches;
            setTimeout(() => { this.opened = true; document.documentElement.style.overflow = ''; }, instant ? 0 : 3400);
        },
        toggleMusic() {
            const audio = this.$refs.music;
            if (!audio) return;
            if (audio.paused) { audio.play(); this.playing = true; } else { audio.pause(); this.playing = false; }
        },
    }"
    x-bind:class="(opened || opening) && 'pu-open'"
    x-init="if (!opened) { document.documentElement.style.overflow = 'hidden'; window.scrollTo(0, 0); }"
>
    @php
        $dateLabel = $mainDate?->translatedFormat('l, d F Y');
        $dateShort = $mainDate?->format('d . m . Y');
        $groom = $invitation->groom_nickname ?: 'Mempelai Pria';
        $bride = $invitation->bride_nickname ?: 'Mempelai Wanita';
        $monogram = mb_strtoupper(mb_substr($groom, 0, 1).mb_substr($bride, 0, 1));
        $buka = request()->boolean('buka');
        $reveal = fn () => $buka ? '' : 'x-data="{ v: false }" x-intersect.once.margin.-60px.0px="v = true" x-bind:class="v ? \'pu-in\' : \'pu-r\'"';
        $countdown = "{ target: new Date('{$countdownTarget}').getTime(), d: 0, h: 0, m: 0, s: 0, tick() { const diff = Math.max(0, this.target - Date.now()); this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24; this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60; }, init() { this.tick(); setInterval(() => this.tick(), 1000); } }";
        $units = ['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'];
    @endphp

    {{-- Cover: the folded pop-up card on a linen table --}}
    <section x-show="!opened" @if ($buka) x-cloak @endif
             class="pu-cover-section pu-linen fixed inset-0 z-40" x-bind:class="opening && 'is-open'" aria-label="Sampul undangan">
        <div class="absolute inset-0 flex flex-col items-center justify-center gap-[max(1rem,3svh)] px-5 py-8">
            <p class="pu-chrome tc-rise text-[11px] font-semibold tracking-[0.45em] text-pu-rose uppercase" style="--i: 0">Buka kartu kami</p>

            <div class="pu-scene tc-rise" style="--i: 1">
                <div class="pu-card">
                    <div class="pu-base"></div>

                    {{-- Pop-up layers, back to front --}}
                    <div class="pu-pop" style="--row: 0.2; --lh: 1.02; --lw: 0.9; --d: 0ms">
                        @include('themes.kartu-popup.partials.arch', ['class' => 'h-full w-full'])
                    </div>
                    <div class="pu-pop" style="--row: 0.56; --lh: 0.56; --lw: 0.6; --d: 160ms">
                        <div class="pu-plaque flex h-full flex-col items-center justify-center px-2 text-center">
                            <p class="text-[6px] font-semibold tracking-[0.35em] text-pu-rose uppercase">The Wedding of</p>
                            <p class="mt-1 font-script text-[1.45rem] leading-[1.05] text-pu-deep">{{ $groom }}<span class="block text-sm text-pu-gold">&amp;</span>{{ $bride }}</p>
                            @if ($dateShort)
                                <p class="tc-num mt-1 text-[6px] tracking-[0.3em] text-pu-ink/80">{{ $dateShort }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="pu-pop" style="--row: 0.94; --lh: 0.3; --lw: 1; --d: 320ms">
                        @include('themes.kartu-popup.partials.foliage', ['class' => 'h-full w-full'])
                    </div>

                    <div class="pu-cover">
                        {{-- Inside: the sky behind the garden --}}
                        <div class="pu-side pu-sky">
                            <div class="absolute top-[18%] left-1/2 aspect-square w-[34%] -translate-x-1/2 rounded-full bg-pu-gold/45"></div>
                        </div>
                        {{-- Outside: the card front --}}
                        <div class="pu-side pu-front flex flex-col items-center justify-center px-[10%] text-center">
                            @include('themes.kartu-popup.partials.bloom', ['class' => 'absolute -top-[6%] -left-[6%] w-[38%] -rotate-12'])
                            @include('themes.kartu-popup.partials.bloom', ['class' => 'absolute -right-[6%] -bottom-[4%] w-[38%] rotate-[168deg]'])
                            <p class="text-[8px] font-semibold tracking-[0.4em] text-pu-rose uppercase">You're invited</p>
                            <p class="mt-1.5 font-script text-[2.2rem] leading-[1.05] text-pu-deep">{{ $groom }} &amp; {{ $bride }}</p>
                            @if ($dateShort)
                                <p class="tc-num mt-1.5 text-[8px] tracking-[0.35em] text-pu-ink/80">{{ $dateShort }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="pu-chrome text-center">
                @if ($guestName)
                    <p class="tc-rise text-[10px] font-semibold tracking-[0.3em] text-pu-ink/70 uppercase" style="--i: 2">Kepada Yth.</p>
                    <p class="tc-rise mt-1 font-serif text-xl text-pu-deep" style="--i: 2">{{ $guestName }}</p>
                @endif
                <button type="button" x-on:click="open()"
                        class="tc-rise mt-5 inline-flex min-h-12 items-center gap-2 rounded-full bg-pu-deep px-7 py-3 text-xs font-semibold tracking-[0.25em] text-white uppercase shadow-lg shadow-pu-deep/30 transition active:scale-[0.97]" style="--i: 3">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z"/></svg>
                    Buka Kartu
                </button>
            </div>
        </div>
    </section>

    {{-- Desktop backdrop (lg and up): fixed panel beside the invitation column. --}}
    <aside class="pu-linen fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden lg:flex" aria-hidden="true">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-15">
        @endif
        <div class="relative m-auto w-full max-w-xl px-10 text-center">
            <div class="relative mx-auto w-[26rem]">
                <div class="absolute inset-x-[20%] top-[16%] bottom-0 overflow-hidden bg-pu-blush">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="" class="h-full w-full object-cover">
                    @endif
                </div>
                @include('themes.kartu-popup.partials.arch', ['class' => 'pu-cut relative w-full'])
                @include('themes.kartu-popup.partials.foliage', ['class' => 'pu-cut absolute inset-x-[-6%] -bottom-6 w-[112%]'])
            </div>
            <p class="mt-10 font-script text-7xl leading-[1.05] text-pu-deep">{{ $groom }} &amp; {{ $bride }}</p>
            @if ($dateLabel)
                <p class="tc-num mt-5 text-sm tracking-[0.3em] text-pu-ink/80 uppercase">{{ $dateLabel }}</p>
            @endif
            @if ($countdownTarget)
                <div class="mt-8 flex justify-center gap-3" x-data="{{ $countdown }}">
                    @foreach ($units as $unit => $label)
                        <div class="pu-sheet w-20 py-3">
                            <p class="tc-num font-serif text-3xl text-pu-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-1 text-[9px] tracking-[0.18em] text-pu-ink/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>

    <main id="mulai" class="relative z-10 mx-auto max-w-md overflow-x-clip bg-pu-cream shadow-[0_0_60px_rgb(0_0_0/0.15)] lg:mr-0">
        {{-- Hero: the photo framed by the paper arch --}}
        <section class="pu-sky-soft relative flex min-h-svh flex-col items-center justify-center px-6 pt-14 pb-16 text-center">
            <p class="pu-hero-in text-[11px] font-semibold tracking-[0.45em] text-pu-rose uppercase" style="--i: 0">The Wedding of</p>
            <div class="pu-hero-in relative mt-8 w-[min(84vw,21rem)]" style="--i: 1">
                <div class="absolute inset-x-[20%] top-[15%] bottom-0 overflow-hidden bg-pu-blush">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->coupleName() }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center font-script text-6xl text-pu-rose">{{ $monogram }}</div>
                    @endif
                </div>
                @include('themes.kartu-popup.partials.arch', ['class' => 'pu-cut relative w-full'])
                @include('themes.kartu-popup.partials.foliage', ['class' => 'pu-cut absolute inset-x-[-8%] -bottom-5 w-[116%]'])
            </div>
            <h2 class="pu-hero-in mt-10 font-script text-[3.4rem] leading-[1.05] text-pu-deep" style="--i: 2">{{ $groom }}<span class="block text-3xl text-pu-gold">&amp;</span>{{ $bride }}</h2>
            @if ($dateLabel)
                <p class="pu-hero-in tc-num mt-5 text-[11px] tracking-[0.25em] text-pu-ink/85 uppercase" style="--i: 3">{{ $dateLabel }}</p>
            @endif
        </section>

        {{-- Opening & quote --}}
        <section class="px-8 pt-16 pb-16 text-center">
            <div {!! $reveal() !!}>
                @include('themes.kartu-popup.partials.bloom', ['class' => 'pu-cut mx-auto w-24'])
                @if ($invitation->quote_text)
                    <blockquote class="tc-pretty mt-6 font-serif text-[1.15rem] leading-[1.65] text-pu-deep italic">&ldquo;{{ $invitation->quote_text }}&rdquo;</blockquote>
                    @if ($invitation->quote_source)
                        <p class="tc-eyebrow mt-5">{{ $invitation->quote_source }}</p>
                    @endif
                @endif
            </div>
            @if ($invitation->opening_text)
                <p @class(['tc-pretty mx-auto max-w-sm text-[0.95rem] leading-[2] text-pu-ink/85', 'mt-12' => $invitation->quote_text]) {!! $reveal() !!}>{{ $invitation->opening_text }}</p>
            @endif
        </section>

        {{-- Couple --}}
        <section class="bg-pu-blush/60 px-6 py-20 text-center">
            <p class="tc-eyebrow" {!! $reveal() !!}>Mempelai</p>
            <div class="mt-10 space-y-12">
                @foreach (['groom' => $groomPhotoUrl, 'bride' => $bridePhotoUrl] as $side => $photo)
                    @php
                        $nickname = $invitation->{$side.'_nickname'};
                        $fullname = $invitation->{$side.'_fullname'} ?: $nickname;
                        $father = $invitation->{$side.'_father'};
                        $mother = $invitation->{$side.'_mother'};
                        $instagram = $invitation->{$side.'_instagram'};
                    @endphp
                    <div {!! $reveal() !!}>
                        <div class="relative mx-auto w-48">
                            <div class="pu-sheet aspect-square w-full overflow-hidden rounded-full p-2">
                                <div class="h-full w-full overflow-hidden rounded-full bg-pu-blush">
                                    @if ($photo)
                                        <img src="{{ $photo }}" alt="Foto {{ $fullname }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <div class="flex h-full items-center justify-center font-script text-7xl text-pu-rose">{{ mb_substr((string) $nickname, 0, 1) }}</div>
                                    @endif
                                </div>
                            </div>
                            @include('themes.kartu-popup.partials.bloom', ['class' => 'pu-cut absolute -right-6 -bottom-4 w-24'])
                        </div>
                        <p class="mt-6 font-script text-4xl text-pu-deep">{{ $nickname }}</p>
                        <p class="mt-2 text-[10px] font-semibold tracking-[0.3em] text-pu-rose uppercase">{{ $side === 'groom' ? 'Mempelai Pria' : 'Mempelai Wanita' }}</p>
                        <p class="mt-1 font-serif text-xl text-pu-deep">{{ $fullname }}</p>
                        @if ($father || $mother)
                            <p class="mt-2 text-sm leading-relaxed text-pu-ink/80">
                                {{ $invitation->{$side.'_child_order'} ?: ($side === 'groom' ? 'Putra dari' : 'Putri dari') }}<br>
                                {{ $father }}@if ($father && $mother) &amp; @endif{{ $mother }}
                            </p>
                        @endif
                        @if ($instagram)
                            <a href="https://instagram.com/{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="tc-btn-outline mt-4 px-4 py-2">{{ '@'.$instagram }}</a>
                        @endif
                    </div>
                    @if ($loop->first)
                        <p class="font-script text-6xl text-pu-gold" aria-hidden="true">&amp;</p>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- Countdown --}}
        @if ($countdownTarget)
            <section class="px-6 py-16 text-center" x-data="{{ $countdown }}">
                <p class="tc-eyebrow">Save the Date</p>
                <h2 class="mt-3 font-script text-5xl text-pu-deep">Menuju Hari Bahagia</h2>
                <div class="mt-10 grid grid-cols-4 gap-3" {!! $reveal() !!}>
                    @foreach ($units as $unit => $label)
                        <div class="pu-sheet pt-3 pb-2.5">
                            <p class="tc-num font-serif text-3xl leading-none text-pu-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-1.5 text-[9px] tracking-[0.18em] text-pu-ink/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Events: layered paper cards --}}
        @if ($events->isNotEmpty())
            <section class="bg-pu-blush/60 px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Waktu &amp; Tempat</p>
                    <h2 class="mt-3 font-script text-5xl text-pu-deep">Rangkaian Acara</h2>
                </div>
                <div class="mt-12 space-y-12">
                    @foreach ($events as $event)
                        <article class="pu-sheet pu-stack relative px-6 pt-10 pb-8 text-center" {!! $reveal() !!}>
                            @include('themes.kartu-popup.partials.bloom', ['class' => 'pu-cut absolute -top-7 left-1/2 w-24 -translate-x-1/2'])
                            <h3 class="font-serif text-3xl text-pu-deep">{{ $event->name }}</h3>
                            <x-invitation.event-date :date="$event->date" class="mx-auto mt-6 max-w-[17rem]" />
                            <p class="tc-num mt-5 inline-flex items-center gap-2 text-sm text-pu-ink/85"><svg class="h-4 w-4 text-pu-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Pukul {{ $event->timeLabel() }}</p>
                            <div class="mx-auto my-6 h-px w-16 bg-pu-gold/60"></div>
                            <p class="inline-flex items-start gap-2 font-semibold text-pu-deep"><svg class="mt-0.5 h-4 w-4 shrink-0 text-pu-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $event->venue_name }}</p>
                            @if ($event->address)
                                <p class="tc-pretty mx-auto mt-2 max-w-xs text-sm leading-relaxed whitespace-pre-line text-pu-ink/80">{{ $event->address }}</p>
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

        {{-- Love story --}}
        @if ($stories->isNotEmpty())
            <section class="px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Perjalanan Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-pu-deep">Cerita Kami</h2>
                </div>
                <div class="mt-12 space-y-8">
                    @foreach ($stories as $story)
                        <article class="pu-sheet px-6 pt-7 pb-6 text-left" {!! $reveal() !!}>
                            @if ($story->story_date)
                                <p class="tc-num font-script text-2xl text-pu-rose">{{ $story->story_date }}</p>
                            @endif
                            <h3 class="font-serif text-2xl text-pu-deep">{{ $story->title }}</h3>
                            @if ($story->photoUrl())
                                <img src="{{ $story->photoUrl() }}" alt="" class="mt-4 w-full object-cover" loading="lazy">
                            @endif
                            <p class="tc-pretty mt-3 text-[0.95rem] leading-[1.9] whitespace-pre-line text-pu-ink/90">{{ $story->body }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Gallery: photos that pop up as you scroll --}}
        @if ($photos->isNotEmpty())
            <section class="bg-pu-blush/60 px-5 py-20"
                     x-data="{ show: false, index: 0, photos: @js($photos->map->url()->values()) }"
                     x-on:keydown.escape.window="show = false">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Momen Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-pu-deep">Galeri</h2>
                </div>
                <div class="mt-12 grid grid-cols-2 gap-4">
                    @foreach ($photos as $photo)
                        <div @class(['col-span-2' => $loop->index % 5 === 0]) {!! $reveal() !!}>
                            <button type="button" x-on:click="index = {{ $loop->index }}; show = true" aria-label="Buka foto {{ $loop->iteration }}"
                                    class="pu-sheet tc-zoom block w-full overflow-hidden p-1.5">
                                <span class="block overflow-hidden">
                                    <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto '.$loop->iteration }}" loading="lazy" @class(['w-full object-cover', 'aspect-[16/10]' => $loop->index % 5 === 0, 'aspect-square' => $loop->index % 5 !== 0])>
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
            <section class="px-6 py-20 text-center" x-data="{ zoom: null }" x-on:keydown.escape.window="zoom = null">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Tanda Kasih</p>
                    <h2 class="mt-3 font-script text-5xl text-pu-deep">Amplop Digital</h2>
                    <p class="tc-pretty mx-auto mt-4 max-w-xs text-sm leading-relaxed text-pu-ink/80">Doa restu Anda adalah karunia terindah bagi kami. Bagi yang ingin memberikan tanda kasih, dapat melalui:</p>
                </div>
                <div class="mt-10 space-y-8">
                    @foreach ($giftAccounts as $account)
                        <div {!! $reveal() !!}>
                            <div class="pu-sheet pu-stack relative px-6 py-7" x-data="{ copied: false }">
                                <p class="text-[10px] font-semibold tracking-[0.3em] text-pu-rose uppercase">{{ $account->provider }}</p>
                                @if ($account->isQris() && $account->qrisUrl())
                                    <button type="button" x-on:click="zoom = @js($account->qrisUrl())" class="mx-auto mt-4 block w-48 overflow-hidden border border-pu-blush bg-white p-2" aria-label="Perbesar QRIS">
                                        <img src="{{ $account->qrisUrl() }}" alt="QRIS {{ $account->account_name }}" class="w-full" loading="lazy">
                                    </button>
                                    <p class="mt-2 text-xs text-pu-ink/70">Ketuk untuk memperbesar, lalu pindai dengan aplikasi pembayaran.</p>
                                @elseif ($account->account_number)
                                    <p class="tc-num mt-4 font-serif text-[1.6rem] tracking-[0.08em] text-pu-deep">{{ $account->account_number }}</p>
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
            <section id="rsvp" class="bg-pu-blush/60 px-6 py-20 text-center">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Kehadiran</p>
                    <h2 class="mt-3 font-script text-[2.8rem] leading-tight text-pu-deep">
                        {{ $invitation->sectionEnabled('rsvp') && $invitation->sectionEnabled('wishes') ? 'Konfirmasi & Ucapan' : ($invitation->sectionEnabled('rsvp') ? 'Konfirmasi Kehadiran' : 'Ucapan & Doa') }}
                    </h2>
                    <p class="tc-pretty mx-auto mt-4 mb-10 max-w-xs text-sm leading-relaxed text-pu-ink/80">Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
                </div>
                @if ($demo ?? false)
                    @include('themes.kartu-popup.livewire.wishes', [
                        'submitted' => false, 'rsvpEnabled' => true, 'wishesEnabled' => true, 'attendance' => 'yes',
                        'attendanceOptions' => \App\Enums\Attendance::cases(), 'maxPax' => 2, 'preview' => true,
                        'wishes' => $demoWishes, 'total' => $demoWishes->count(),
                    ])
                @else
                    <livewire:invitation.public-wishes :invitation="$invitation" :guest-id="$guest?->id" :guest-name="$guestName" :preview="$preview" />
                @endif
            </section>
        @endif

        {{-- Closing: the garden once more --}}
        <section class="pu-sky-soft px-6 pt-20 pb-24 text-center">
            <div {!! $reveal() !!}>
                <p class="tc-eyebrow">Terima Kasih</p>
                @if ($invitation->closing_text)
                    <p class="tc-pretty mx-auto mt-6 max-w-sm text-[0.95rem] leading-[1.95] text-pu-ink/85">{{ $invitation->closing_text }}</p>
                @endif
                <p class="mt-10 text-[11px] tracking-[0.25em] text-pu-ink/70 uppercase">Kami yang berbahagia,</p>
                <p class="mt-2 font-script text-5xl text-pu-deep">{{ $groom }} &amp; {{ $bride }}</p>
            </div>
            <div class="relative mx-auto mt-12 w-[min(70vw,16rem)]" {!! $reveal() !!}>
                @include('themes.kartu-popup.partials.arch', ['class' => 'pu-cut relative w-full'])
                <p class="absolute inset-x-0 top-[48%] font-script text-5xl text-pu-rose">{{ $monogram }}</p>
                @include('themes.kartu-popup.partials.foliage', ['class' => 'pu-cut absolute inset-x-[-10%] -bottom-4 w-[120%]'])
            </div>
        </section>

        <footer class="bg-pu-deep px-6 py-7 text-center text-[11px] tracking-[0.18em] text-white/80 uppercase">
            Dibuat dengan <a href="{{ config('app.url') }}" class="font-semibold text-white">{{ $siteName ?? config('app.name') }}</a>
        </footer>
    </main>
</x-invitation.layout>
