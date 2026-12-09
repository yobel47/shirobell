{{-- Theme: Kotak Kado. A wrapped gift box is untied and the invitation rises out of it. Receives the data contract from App\Services\InvitationRenderer. --}}
<x-invitation.layout
    :invitation="$invitation" :preview="$preview" :demo="$demo ?? false" :music-url="$musicUrl" :cover-url="$coverUrl" :theme-style="$themeStyle ?? null"
    css="resources/css/themes/kotak-kado.css"
    class="kk-dots font-sans text-kk-ink"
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
    x-bind:class="(opened || opening) && 'kk-open'"
    x-init="if (!opened) { document.documentElement.style.overflow = 'hidden'; window.scrollTo(0, 0); }"
>
    @php
        $dateLabel = $mainDate?->translatedFormat('l, d F Y');
        $dateShort = $mainDate?->format('d . m . Y');
        $groom = $invitation->groom_nickname ?: 'Mempelai Pria';
        $bride = $invitation->bride_nickname ?: 'Mempelai Wanita';
        $monogram = mb_strtoupper(mb_substr($groom, 0, 1).mb_substr($bride, 0, 1));
        $buka = request()->boolean('buka');
        $reveal = fn () => $buka ? '' : 'x-data="{ v: false }" x-intersect.once.margin.-60px.0px="v = true" x-bind:class="v ? \'kk-in\' : \'kk-r\'"';
        $countdown = "{ target: new Date('{$countdownTarget}').getTime(), d: 0, h: 0, m: 0, s: 0, tick() { const diff = Math.max(0, this.target - Date.now()); this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24; this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60; }, init() { this.tick(); setInterval(() => this.tick(), 1000); } }";
        $units = ['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'];
        // Box walls: [rotation, extra class]. Outer faces look out, inner faces look into the box.
        $walls = [['0deg', 'kk-front'], ['90deg', 'kk-side'], ['180deg', ''], ['-90deg', 'kk-side']];
        // Confetti: [x, y, rotation, colour var, delay].
        $confetti = [[-120, -170, 220, 'rose', 0], [110, -190, -160, 'gold', 40], [-60, -230, 300, 'blush', 80], [70, -240, 120, 'rose', 20], [-160, -90, -200, 'gold', 60], [150, -110, 260, 'blush', 100], [-20, -260, 180, 'gold', 30], [30, -200, -260, 'rose', 70], [-100, -250, 90, 'deep', 50], [130, -230, -90, 'deep', 90], [-180, -160, 140, 'rose', 110], [180, -170, -140, 'gold', 15]];
    @endphp

    {{-- Cover: the wrapped box --}}
    <section x-show="!opened" @if ($buka) x-cloak @endif
             class="kk-cover-section kk-dots fixed inset-0 z-40" x-bind:class="opening && 'is-open'" aria-label="Sampul undangan">
        <div class="kk-fade absolute inset-0 flex flex-col items-center justify-center gap-[max(1.5rem,4svh)] px-5 py-8">
            <div class="kk-chrome tc-rise text-center" style="--i: 0">
                <p class="text-[11px] font-medium tracking-[0.45em] text-kk-rose uppercase">Sebuah kado untuk Anda</p>
                <p class="mt-3 font-script text-[2.6rem] leading-[1.1] text-kk-deep">{{ $groom }} &amp; {{ $bride }}</p>
            </div>

            <div class="kk-scene tc-rise" style="--i: 1">
                <div class="kk-box">
                    {{-- Floor and inner walls, seen once the lid is gone --}}
                    <div class="kk-floor"></div>
                    @foreach ($walls as [$rot])
                        <div class="kk-wall kk-inner" style="--r: {{ $rot }}"></div>
                    @endforeach

                    {{-- The card waiting inside --}}
                    <div class="kk-card flex flex-col items-center justify-center px-3 text-center">
                        <p class="text-[6px] font-medium tracking-[0.35em] text-kk-rose uppercase">The Wedding of</p>
                        <p class="mt-1 font-script text-[1.5rem] leading-[1.05] text-kk-deep">{{ $groom }}<span class="block text-sm text-kk-gold">&amp;</span>{{ $bride }}</p>
                        @if ($dateShort)
                            <p class="tc-num mt-1 text-[6px] tracking-[0.3em] text-kk-ink/80">{{ $dateShort }}</p>
                        @endif
                    </div>

                    @foreach ($walls as [$rot, $extra])
                        <div class="kk-wall kk-outer {{ $extra }}" style="--r: {{ $rot }}">
                            @if ($loop->first)
                                {{-- Gift tag tied to the ribbon --}}
                                <div class="kk-tag-cover absolute top-[36%] left-[58%] w-[30%] -rotate-6 bg-[#fffdfb] px-1.5 pt-3 pb-1.5 text-center shadow-[0_3px_6px_rgb(0_0_0/0.18)]">
                                    <p class="text-[5px] font-semibold tracking-[0.2em] text-kk-ink/75 uppercase">With love</p>
                                    <p class="mt-0.5 font-script text-[1.3rem] leading-none text-kk-rose">{{ $monogram }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <div class="kk-lid">
                        <div class="kk-lid-top"></div>
                        @foreach ($walls as [$rot, $extra])
                            <div class="kk-skirt {{ $extra }}" style="--r: {{ $rot }}"></div>
                        @endforeach
                        <div class="kk-bow">@include('themes.kotak-kado.partials.bow', ['class' => 'w-full text-kk-rose drop-shadow-[0_3px_3px_rgb(0_0_0/0.2)]'])</div>
                    </div>
                </div>

                @foreach ($confetti as [$x, $y, $r, $c, $delay])
                    <span class="kk-confetti" style="--x: {{ $x }}px; --y: {{ $y }}px; --rot: {{ $r }}deg; --c: var(--color-kk-{{ $c }}); --d: {{ $delay }}ms; border-radius: {{ $loop->odd ? '50%' : '1px' }}"></span>
                @endforeach
            </div>

            <div class="kk-chrome mt-[max(1rem,3svh)] text-center">
                @if ($guestName)
                    <p class="tc-rise text-[10px] font-medium tracking-[0.3em] text-kk-ink/70 uppercase" style="--i: 2">Kepada Yth.</p>
                    <p class="tc-rise mt-1 font-serif text-xl text-kk-deep" style="--i: 2">{{ $guestName }}</p>
                @endif
                <button type="button" x-on:click="open()"
                        class="tc-rise mt-5 inline-flex min-h-12 items-center gap-2 rounded-full bg-kk-rose px-7 py-3 text-xs font-medium tracking-[0.25em] text-white uppercase shadow-lg shadow-kk-rose/30 transition active:scale-[0.97]" style="--i: 3">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                    Buka Kado
                </button>
            </div>
        </div>
    </section>

    {{-- Desktop backdrop (lg and up): fixed panel beside the invitation column. --}}
    <aside class="kk-dots fixed inset-y-0 left-0 right-[28rem] z-0 hidden overflow-hidden lg:flex" aria-hidden="true">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-20">
        @endif
        <div class="kk-ribbon-v absolute inset-y-0 left-[18%] w-10"></div>
        <div class="kk-ribbon-h absolute inset-x-0 top-[22%] h-10"></div>
        <div class="absolute top-[22%] left-[18%] w-40 -translate-x-1/2 -translate-y-[45%]">@include('themes.kotak-kado.partials.bow', ['class' => 'w-full text-kk-rose drop-shadow-lg'])</div>
        <div class="relative m-auto flex max-w-xl flex-col items-center px-10 pt-24 text-center">
            <p class="text-xs font-medium tracking-[0.5em] text-kk-rose uppercase">The Wedding of</p>
            <p class="mt-4 font-script text-8xl leading-[1.05] text-kk-deep">{{ $groom }}<span class="block text-5xl text-kk-gold">&amp;</span>{{ $bride }}</p>
            @if ($dateLabel)
                <p class="tc-num mt-6 text-sm tracking-[0.3em] text-kk-ink/80 uppercase">{{ $dateLabel }}</p>
            @endif
            @if ($countdownTarget)
                <div class="kk-shadow mt-10 grid grid-cols-4 gap-3" x-data="{{ $countdown }}">
                    @foreach ($units as $unit => $label)
                        <div class="kk-tag w-20 pt-5 pb-3">
                            <p class="tc-num font-serif text-3xl text-kk-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-1 text-[9px] tracking-[0.18em] text-kk-ink/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>

    <main id="mulai" class="relative z-10 mx-auto max-w-md overflow-x-clip bg-kk-cream shadow-[0_0_60px_rgb(0_0_0/0.12)] lg:mr-0">
        {{-- Hero: the photo, wrapped --}}
        <section class="kk-dots relative flex min-h-svh flex-col items-center justify-center px-7 pt-16 pb-16 text-center">
            <p class="kk-hero-in text-[11px] font-medium tracking-[0.45em] text-kk-rose uppercase" style="--i: 0">The Wedding of</p>
            <div class="kk-hero-in relative mt-9" style="--i: 1">
                <div class="kk-wrapped relative h-[min(46svh,21rem)] w-[min(66vw,15rem)] overflow-hidden rounded-[1.25rem] bg-kk-blush shadow-[0_24px_50px_-24px_rgb(90_42_53/0.45)]">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->coupleName() }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center font-script text-7xl text-kk-rose">{{ $monogram }}</div>
                    @endif
                </div>
                <div class="kk-knot w-24">@include('themes.kotak-kado.partials.bow', ['class' => 'w-full text-kk-rose drop-shadow-[0_4px_4px_rgb(0_0_0/0.2)]'])</div>
            </div>
            <h2 class="kk-hero-in mt-9 font-script text-[3.6rem] leading-[1.05] text-kk-deep" style="--i: 2">{{ $groom }}<span class="block text-3xl text-kk-gold">&amp;</span>{{ $bride }}</h2>
            @if ($dateLabel)
                <p class="kk-hero-in tc-num mt-5 text-[11px] tracking-[0.25em] text-kk-ink/85 uppercase" style="--i: 3">{{ $dateLabel }}</p>
            @endif
        </section>

        {{-- Opening & quote --}}
        <section class="px-8 pt-16 pb-16 text-center">
            <div {!! $reveal() !!}>
                @if ($invitation->quote_text)
                    <blockquote class="tc-pretty font-serif text-[1.25rem] leading-[1.6] text-kk-deep italic">&ldquo;{{ $invitation->quote_text }}&rdquo;</blockquote>
                    @if ($invitation->quote_source)
                        <p class="tc-eyebrow mt-5">{{ $invitation->quote_source }}</p>
                    @endif
                @endif
            </div>
            @if ($invitation->opening_text)
                <p @class(['tc-pretty mx-auto max-w-sm text-[0.95rem] leading-[2] text-kk-ink/85', 'mt-12' => $invitation->quote_text]) {!! $reveal() !!}>{{ $invitation->opening_text }}</p>
            @endif
        </section>

        <div class="kk-ribbon-h relative h-7" aria-hidden="true">
            <div class="absolute top-1/2 left-1/2 w-20 -translate-x-1/2 -translate-y-1/2">@include('themes.kotak-kado.partials.bow', ['class' => 'w-full text-kk-rose'])</div>
        </div>

        {{-- Couple --}}
        <section class="px-6 py-20 text-center">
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
                        <div class="relative mx-auto w-48">
                        <div class="kk-wrapped aspect-[4/5] w-full overflow-hidden rounded-[1.25rem] bg-kk-blush shadow-[0_20px_40px_-22px_rgb(90_42_53/0.45)]">
                            @if ($photo)
                                <img src="{{ $photo }}" alt="Foto {{ $fullname }}" class="h-full w-full object-cover" loading="lazy">
                            @else
                                <div class="flex h-full items-center justify-center font-script text-7xl text-kk-rose">{{ mb_substr((string) $nickname, 0, 1) }}</div>
                            @endif
                        </div>
                        <div class="kk-knot w-16">@include('themes.kotak-kado.partials.bow', ['class' => 'w-full text-kk-rose drop-shadow-[0_3px_3px_rgb(0_0_0/0.2)]'])</div>
                        </div>
                        <p class="mt-6 font-script text-4xl text-kk-deep">{{ $nickname }}</p>
                        <p class="mt-2 text-[10px] font-medium tracking-[0.3em] text-kk-rose uppercase">{{ $side === 'groom' ? 'Mempelai Pria' : 'Mempelai Wanita' }}</p>
                        <p class="mt-1 font-serif text-xl text-kk-deep">{{ $fullname }}</p>
                        @if ($father || $mother)
                            <p class="mt-2 text-sm leading-relaxed text-kk-ink/80">
                                {{ $invitation->{$side.'_child_order'} ?: ($side === 'groom' ? 'Putra dari' : 'Putri dari') }}<br>
                                {{ $father }}@if ($father && $mother) &amp; @endif{{ $mother }}
                            </p>
                        @endif
                        @if ($instagram)
                            <a href="https://instagram.com/{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="tc-btn-outline mt-4 px-4 py-2">{{ '@'.$instagram }}</a>
                        @endif
                    </div>
                    @if ($loop->first)
                        <p class="font-script text-6xl text-kk-gold" aria-hidden="true">&amp;</p>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- Countdown: four gift tags --}}
        @if ($countdownTarget)
            <section class="bg-kk-blush/70 px-6 py-16 text-center" x-data="{{ $countdown }}">
                <p class="tc-eyebrow">Save the Date</p>
                <h2 class="mt-3 font-script text-5xl text-kk-deep">Menuju Hari Bahagia</h2>
                <div class="kk-shadow mt-10 grid grid-cols-4 gap-2.5" {!! $reveal() !!}>
                    @foreach ($units as $unit => $label)
                        <div class="kk-tag pt-5 pb-3" style="rotate: {{ ['-3deg', '2deg', '-2deg', '3deg'][$loop->index] }}">
                            <p class="tc-num font-serif text-3xl leading-none text-kk-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                            <p class="mt-1.5 text-[9px] tracking-[0.18em] text-kk-ink/80 uppercase">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Events: each one a little wrapped present --}}
        @if ($events->isNotEmpty())
            <section class="px-5 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Waktu &amp; Tempat</p>
                    <h2 class="mt-3 font-script text-5xl text-kk-deep">Rangkaian Acara</h2>
                </div>
                <div class="mt-12 space-y-12">
                    @foreach ($events as $event)
                        <article class="kk-present relative rounded-[1.5rem] bg-white px-6 pt-12 pb-8 text-center shadow-[0_24px_50px_-28px_rgb(90_42_53/0.4)]" {!! $reveal() !!}>
                            <div class="absolute -top-8 left-1/2 w-24 -translate-x-1/2">@include('themes.kotak-kado.partials.bow', ['class' => 'w-full text-kk-rose drop-shadow-[0_3px_3px_rgb(0_0_0/0.15)]'])</div>
                            <div class="relative rounded-[1rem] bg-white px-2 py-4">
                                <h3 class="font-serif text-3xl text-kk-deep">{{ $event->name }}</h3>
                                <x-invitation.event-date :date="$event->date" class="mx-auto mt-6 max-w-[17rem]" />
                                <p class="tc-num mt-5 inline-flex items-center gap-2 text-sm text-kk-ink/85"><svg class="h-4 w-4 text-kk-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Pukul {{ $event->timeLabel() }}</p>
                                <div class="mx-auto my-6 h-px w-16 bg-kk-rose/40"></div>
                                <p class="inline-flex items-start gap-2 font-medium text-kk-deep"><svg class="mt-0.5 h-4 w-4 shrink-0 text-kk-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $event->venue_name }}</p>
                                @if ($event->address)
                                    <p class="tc-pretty mx-auto mt-2 max-w-xs text-sm leading-relaxed whitespace-pre-line text-kk-ink/80">{{ $event->address }}</p>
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

        {{-- Love story: tags on a string --}}
        @if ($stories->isNotEmpty())
            <section class="bg-kk-blush/70 px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Perjalanan Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-kk-deep">Cerita Kami</h2>
                </div>
                <div class="relative mt-12 space-y-8 pl-6">
                    <div class="absolute top-2 bottom-2 left-2 w-px border-l-2 border-dashed border-kk-rose/50" aria-hidden="true"></div>
                    @foreach ($stories as $story)
                        <div class="kk-shadow relative" style="--rot: {{ $loop->odd ? '-1deg' : '1deg' }}" {!! $reveal() !!}>
                        <span class="absolute top-7 -left-[1.2rem] h-3 w-3 rounded-full bg-kk-rose ring-4 ring-kk-blush" aria-hidden="true"></span>
                        <article class="kk-tag px-6 pt-8 pb-6 text-left">
                            @if ($story->story_date)
                                <p class="tc-num font-script text-2xl text-kk-rose">{{ $story->story_date }}</p>
                            @endif
                            <h3 class="font-serif text-2xl text-kk-deep">{{ $story->title }}</h3>
                            @if ($story->photoUrl())
                                <img src="{{ $story->photoUrl() }}" alt="" class="mt-4 w-full rounded-xl object-cover" loading="lazy">
                            @endif
                            <p class="tc-pretty mt-3 text-[0.95rem] leading-[1.9] whitespace-pre-line text-kk-ink/90">{{ $story->body }}</p>
                        </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Gallery: photos with a bow on the corner --}}
        @if ($photos->isNotEmpty())
            <section class="px-5 py-20"
                     x-data="{ show: false, index: 0, photos: @js($photos->map->url()->values()) }"
                     x-on:keydown.escape.window="show = false">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Momen Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-kk-deep">Galeri</h2>
                </div>
                <div class="mt-12 grid grid-cols-2 gap-4">
                    @foreach ($photos as $photo)
                        <div @class(['relative', 'col-span-2' => $loop->index % 5 === 0]) {!! $reveal() !!}>
                            <button type="button" x-on:click="index = {{ $loop->index }}; show = true" aria-label="Buka foto {{ $loop->iteration }}"
                                    @class(['tc-zoom block w-full overflow-hidden rounded-[1.1rem] shadow-[0_14px_28px_-16px_rgb(90_42_53/0.45)]', 'kk-wrapped' => $loop->index % 5 === 0])>
                                <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto '.$loop->iteration }}" loading="lazy" @class(['w-full object-cover', 'aspect-[16/10]' => $loop->index % 5 === 0, 'aspect-square' => $loop->index % 5 !== 0])>
                            </button>
                            @if ($loop->index % 5 === 0)
                                <div class="kk-knot pointer-events-none w-16">@include('themes.kotak-kado.partials.bow', ['class' => 'w-full text-kk-rose drop-shadow-[0_3px_3px_rgb(0_0_0/0.2)]'])</div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <x-invitation.lightbox />
            </section>
        @endif

        {{-- Digital gift --}}
        @if ($giftAccounts->isNotEmpty())
            <section class="bg-kk-blush/70 px-6 py-20 text-center" x-data="{ zoom: null }" x-on:keydown.escape.window="zoom = null">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Tanda Kasih</p>
                    <h2 class="mt-3 font-script text-5xl text-kk-deep">Amplop Digital</h2>
                    <p class="tc-pretty mx-auto mt-4 max-w-xs text-sm leading-relaxed text-kk-ink/80">Doa restu Anda adalah kado terindah bagi kami. Bagi yang ingin memberikan tanda kasih, dapat melalui:</p>
                </div>
                <div class="mt-10 space-y-6">
                    @foreach ($giftAccounts as $account)
                        <div class="kk-shadow" {!! $reveal() !!}>
                            <div class="kk-tag px-6 pt-9 pb-7" x-data="{ copied: false }">
                                <p class="text-[10px] font-medium tracking-[0.3em] text-kk-rose uppercase">{{ $account->provider }}</p>
                                @if ($account->isQris() && $account->qrisUrl())
                                    <button type="button" x-on:click="zoom = @js($account->qrisUrl())" class="mx-auto mt-4 block w-48 overflow-hidden rounded-xl border border-kk-blush bg-white p-2" aria-label="Perbesar QRIS">
                                        <img src="{{ $account->qrisUrl() }}" alt="QRIS {{ $account->account_name }}" class="w-full" loading="lazy">
                                    </button>
                                    <p class="mt-2 text-xs text-kk-ink/70">Ketuk untuk memperbesar, lalu pindai dengan aplikasi pembayaran.</p>
                                @elseif ($account->account_number)
                                    <p class="tc-num mt-4 font-serif text-[1.6rem] tracking-[0.08em] text-kk-deep">{{ $account->account_number }}</p>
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
                    <h2 class="mt-3 font-script text-[2.8rem] leading-tight text-kk-deep">
                        {{ $invitation->sectionEnabled('rsvp') && $invitation->sectionEnabled('wishes') ? 'Konfirmasi & Ucapan' : ($invitation->sectionEnabled('rsvp') ? 'Konfirmasi Kehadiran' : 'Ucapan & Doa') }}
                    </h2>
                    <p class="tc-pretty mx-auto mt-4 mb-10 max-w-xs text-sm leading-relaxed text-kk-ink/80">Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
                </div>
                @if ($demo ?? false)
                    @include('themes.kotak-kado.livewire.wishes', [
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
        <section class="kk-dots px-5 py-20">
            <div class="kk-present relative rounded-[1.5rem] bg-white px-6 pt-14 pb-10 text-center shadow-[0_30px_60px_-30px_rgb(90_42_53/0.45)]" {!! $reveal() !!}>
                <div class="absolute -top-9 left-1/2 w-28 -translate-x-1/2">@include('themes.kotak-kado.partials.bow', ['class' => 'w-full text-kk-rose drop-shadow-[0_3px_3px_rgb(0_0_0/0.15)]'])</div>
                <div class="relative rounded-[1rem] bg-white px-3 py-6">
                    <p class="tc-eyebrow">Terima Kasih</p>
                    @if ($invitation->closing_text)
                        <p class="tc-pretty mx-auto mt-6 max-w-sm text-[0.95rem] leading-[1.95] text-kk-ink/85">{{ $invitation->closing_text }}</p>
                    @endif
                    <p class="mt-10 text-[11px] tracking-[0.25em] text-kk-ink/70 uppercase">Kami yang berbahagia,</p>
                    <p class="mt-2 font-script text-5xl text-kk-deep">{{ $groom }} &amp; {{ $bride }}</p>
                </div>
            </div>
        </section>

        <footer class="bg-kk-deep px-6 py-7 text-center text-[11px] tracking-[0.18em] text-white/80 uppercase">
            Dibuat dengan <a href="{{ config('app.url') }}" class="font-semibold text-white">{{ $siteName ?? config('app.name') }}</a>
        </footer>
    </main>
</x-invitation.layout>
