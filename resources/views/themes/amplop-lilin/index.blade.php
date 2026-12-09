{{-- Theme: Amplop Lilin. A wax-sealed paper envelope opens into the invitation. Receives the data contract from App\Services\InvitationRenderer. --}}
<x-invitation.layout
    :invitation="$invitation" :preview="$preview" :demo="$demo ?? false" :music-url="$musicUrl" :cover-url="$coverUrl" :theme-style="$themeStyle ?? null"
    css="resources/css/themes/amplop-lilin.css"
    class="al-table font-sans text-al-ink"
    x-data="{
        opened: {{ request()->boolean('buka') ? 'true' : 'false' }},
        opening: false,
        playing: false,
        open() {
            if (this.opening) return;
            this.opening = true;
            if (this.$refs.music) { this.$refs.music.play().then(() => this.playing = true).catch(() => {}); }
            const instant = matchMedia('(prefers-reduced-motion: reduce)').matches;
            setTimeout(() => { this.opened = true; document.documentElement.style.overflow = ''; }, instant ? 0 : 3600);
        },
        toggleMusic() {
            const audio = this.$refs.music;
            if (!audio) return;
            if (audio.paused) { audio.play(); this.playing = true; } else { audio.pause(); this.playing = false; }
        },
    }"
    x-bind:class="(opened || opening) && 'al-open'"
    x-init="if (!opened) { document.documentElement.style.overflow = 'hidden'; window.scrollTo(0, 0); }"
>
    @php
        $dateLabel = $mainDate?->translatedFormat('l, d F Y');
        $dateShort = $mainDate?->format('d . m . Y');
        $groom = $invitation->groom_nickname ?: 'Mempelai Pria';
        $bride = $invitation->bride_nickname ?: 'Mempelai Wanita';
        $monogram = mb_strtoupper(mb_substr($groom, 0, 1).mb_substr($bride, 0, 1));
        // Paper-unfold scroll reveal. Off in previews (?buka=1) so the editor frame shows everything.
        $buka = request()->boolean('buka');
        $reveal = fn (string $extra = '') => $buka ? '' : 'x-data="{ v: false }" x-intersect.once.margin.-60px.0px="v = true" x-bind:class="v ? \'al-in\' : \'al-r '.$extra.'\'"';
    @endphp

    {{-- Cover: a wax-sealed envelope --}}
    <section x-show="!opened" @if ($buka) x-cloak @endif
             class="al-cover al-table fixed inset-0 z-40" x-bind:class="opening && 'is-open'" aria-label="Sampul undangan">
        <div class="al-cover-fade absolute inset-0 flex flex-col items-center justify-center gap-[max(1.75rem,5svh)] px-5 py-8">
            <div class="al-cover-chrome text-center text-al-cream">
                <p class="tc-rise text-[11px] font-medium tracking-[0.42em] text-al-gold uppercase" style="--i: 0">The Wedding of</p>
                <h1 class="tc-rise mt-2 font-script text-[3.1rem] leading-[1.15]" style="--i: 1">{{ $groom }} <span class="text-al-gold">&amp;</span> {{ $bride }}</h1>
            </div>

            <div class="al-env tc-rise" style="--i: 2">
                <div class="al-piece al-env-back al-drop">
                    <div class="al-liner absolute inset-x-0 top-0 h-[52%] rounded-t-[6px]" style="clip-path: polygon(0 0, 100% 0, 50% 100%)"></div>
                </div>

                {{-- The card inside: it slides out and becomes the page. --}}
                <div class="al-card al-paper-white flex flex-col items-center justify-center px-4 text-center">
                    <div class="pointer-events-none absolute inset-2 border border-al-gold/50"></div>
                    <p class="text-[8px] font-medium tracking-[0.38em] text-al-rose uppercase">The Wedding of</p>
                    <p class="mt-1 font-script text-[2rem] leading-tight text-al-deep">{{ $groom }} &amp; {{ $bride }}</p>
                    @if ($dateShort)
                        <p class="tc-num mt-1 text-[9px] tracking-[0.3em] text-al-ink/80">{{ $dateShort }}</p>
                    @endif
                </div>

                <div class="al-piece al-env-front al-drop flex items-end justify-center pb-[5%]">
                    <div class="relative text-center">
                        <p class="text-[9px] tracking-[0.24em] text-al-ink/75 uppercase">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                        <p class="mt-0.5 font-script text-[1.75rem] leading-tight text-al-deep">{{ $guestName ?: 'Tamu Undangan' }}</p>
                    </div>
                </div>

                <div class="al-flap">
                    <div class="al-flap-face"></div>
                    <div class="al-flap-in al-liner"></div>
                </div>

                <button type="button" x-on:click="open()" class="al-seal al-seal-btn" aria-label="Buka undangan">
                    <span class="al-tap absolute inset-0 block">
                        <span class="al-seal-half"></span>
                        <span class="al-seal-half"></span>
                        <span class="al-seal-mark">{{ $monogram }}</span>
                    </span>
                </button>
            </div>

            <div class="al-cover-chrome text-center">
                <button type="button" x-on:click="open()"
                        class="tc-rise inline-flex min-h-12 items-center gap-2 rounded-full border border-al-gold/60 bg-al-cream px-7 py-3 text-xs font-semibold tracking-[0.22em] text-al-deep uppercase shadow-lg transition active:scale-[0.97]" style="--i: 3">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                    Buka Undangan
                </button>
                <p class="tc-rise mt-3 text-[11px] tracking-[0.15em] text-al-cream/75" style="--i: 4">atau ketuk segel lilinnya</p>
            </div>
        </div>
    </section>

    @include('themes.amplop-lilin.partials.desktop-panel')

    <main id="mulai" class="al-paper relative z-10 mx-auto max-w-md overflow-x-clip shadow-[0_0_80px_rgb(0_0_0/0.5)] lg:mr-0">
        {{-- Hero: the card that came out of the envelope --}}
        <section class="flex min-h-svh items-center justify-center px-5 py-10">
            <div class="al-hero-card al-paper-white al-deckle relative w-full px-6 pt-14 pb-14 text-center shadow-[0_30px_60px_-35px_rgb(59_42_34/0.6)]">
                <div class="pointer-events-none absolute inset-3 border border-al-gold/40"></div>
                <div class="pointer-events-none absolute inset-[18px] border border-al-gold/20"></div>
                @include('themes.amplop-lilin.partials.sprig', ['class' => 'al-hero-in mx-auto h-8 w-32 text-al-gold', 'style' => '--i: 0'])
                <p class="al-hero-in mt-4 text-[11px] font-medium tracking-[0.42em] text-al-rose uppercase" style="--i: 0">The Wedding of</p>
                <div class="al-hero-in relative mx-auto mt-7 w-52" style="--i: 1">
                    <div class="al-arch absolute -inset-2 border border-al-gold/60"></div>
                    <div class="al-arch relative h-64 w-52 overflow-hidden bg-al-blush">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="Foto {{ $invitation->coupleName() }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center font-script text-7xl text-al-rose">{{ $monogram }}</div>
                        @endif
                    </div>
                </div>
                <h2 class="al-hero-in mt-8 font-script text-[3.6rem] leading-[1.1] text-al-deep" style="--i: 2">{{ $groom }}<span class="block text-3xl text-al-gold">&amp;</span>{{ $bride }}</h2>
                @if ($dateLabel)
                    <div class="al-hero-in mt-6 flex items-center justify-center gap-3 text-al-gold" style="--i: 3">
                        <span class="al-rule w-6 shrink-0"></span>
                        <p class="tc-num text-[11px] tracking-[0.18em] whitespace-nowrap text-al-ink/85 uppercase">{{ $dateLabel }}</p>
                        <span class="al-rule w-6 shrink-0"></span>
                    </div>
                @endif
            </div>
        </section>

        {{-- Opening & quote --}}
        <section class="px-8 pt-6 pb-16 text-center">
            <div {!! $reveal() !!}>
                @if ($invitation->quote_text)
                    @include('themes.amplop-lilin.partials.sprig', ['class' => 'mx-auto h-7 w-28 text-al-gold', 'style' => ''])
                    <blockquote class="tc-pretty mt-5 font-serif text-[1.35rem] leading-snug text-al-deep italic">&ldquo;{{ $invitation->quote_text }}&rdquo;</blockquote>
                    @if ($invitation->quote_source)
                        <p class="tc-eyebrow mt-5">{{ $invitation->quote_source }}</p>
                    @endif
                @endif
            </div>
            @if ($invitation->opening_text)
                <p @class(['tc-pretty mx-auto max-w-sm text-[0.95rem] leading-[1.85] text-al-ink/85', 'mt-12' => $invitation->quote_text]) {!! $reveal() !!}>{{ $invitation->opening_text }}</p>
            @endif
        </section>

        {{-- Couple --}}
        <section class="px-6 pb-20 text-center">
            <p class="tc-eyebrow" {!! $reveal() !!}>Mempelai</p>
            <div class="mt-10 space-y-8">
                @include('themes.amplop-lilin.partials.person', ['side' => 'groom', 'photo' => $groomPhotoUrl, 'rot' => '-2deg'])
                <p class="font-script text-6xl text-al-rose" aria-hidden="true">&amp;</p>
                @include('themes.amplop-lilin.partials.person', ['side' => 'bride', 'photo' => $bridePhotoUrl, 'rot' => '2deg'])
            </div>
        </section>

        {{-- Countdown: four stamps --}}
        @if ($countdownTarget)
            <section class="bg-al-blush/70 px-6 py-16 text-center"
                     x-data="{
                        target: new Date('{{ $countdownTarget }}').getTime(), d: 0, h: 0, m: 0, s: 0,
                        tick() {
                            const diff = Math.max(0, this.target - Date.now());
                            this.d = Math.floor(diff / 864e5); this.h = Math.floor(diff / 36e5) % 24;
                            this.m = Math.floor(diff / 6e4) % 60; this.s = Math.floor(diff / 1e3) % 60;
                        },
                        init() { this.tick(); setInterval(() => this.tick(), 1000); },
                     }">
                <p class="tc-eyebrow">Save the Date</p>
                <h2 class="mt-3 font-script text-5xl text-al-deep">Menuju Hari Bahagia</h2>
                <div class="mt-10 grid grid-cols-4 gap-2" {!! $reveal() !!}>
                    @foreach (['d' => 'Hari', 'h' => 'Jam', 'm' => 'Menit', 's' => 'Detik'] as $unit => $label)
                        <div class="al-stamp" style="rotate: {{ ['-3deg', '2deg', '-1deg', '3deg'][$loop->index] }}">
                            <div class="al-paper-white border border-al-rose/25 py-3">
                                <p class="tc-num font-serif text-3xl leading-none font-semibold text-al-rose" x-text="String({{ $unit }}).padStart(2, '0')">00</p>
                                <p class="mt-1.5 text-[9px] tracking-[0.18em] text-al-ink/80 uppercase">{{ $label }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Events: stamped cards with a postmark --}}
        @if ($events->isNotEmpty())
            <section class="px-5 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Waktu &amp; Tempat</p>
                    <h2 class="mt-3 font-script text-5xl text-al-deep">Rangkaian Acara</h2>
                </div>
                <div class="mt-10 space-y-8">
                    @foreach ($events as $event)
                        <div {!! $reveal() !!}>
                            <article class="al-stamp">
                                <div class="al-paper-white relative border border-al-gold/40 px-6 pt-9 pb-8 text-center">
                                    <div class="al-postmark absolute top-4 right-4 flex h-14 w-14 flex-col items-center justify-center text-al-rose" aria-hidden="true">
                                        <span class="tc-num font-serif text-xl leading-none font-semibold">{{ $event->date?->format('d') }}</span>
                                        <span class="text-[8px] font-semibold tracking-widest uppercase">{{ $event->date?->translatedFormat('M') }}</span>
                                    </div>
                                    <h3 class="font-serif text-3xl font-semibold text-al-deep">{{ $event->name }}</h3>
                                    <x-invitation.event-date :date="$event->date" class="mx-auto mt-6 max-w-[17rem]" />
                                    <p class="tc-num mt-5 inline-flex items-center gap-2 text-sm text-al-ink/85"><svg class="h-4 w-4 text-al-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Pukul {{ $event->timeLabel() }}</p>
                                    <span class="al-rule mx-auto my-6 block w-24 text-al-gold"></span>
                                    <p class="inline-flex items-start gap-2 font-semibold text-al-deep"><svg class="mt-0.5 h-4 w-4 shrink-0 text-al-rose" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $event->venue_name }}</p>
                                    @if ($event->address)
                                        <p class="tc-pretty mx-auto mt-2 max-w-xs text-sm leading-relaxed whitespace-pre-line text-al-ink/80">{{ $event->address }}</p>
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

        {{-- Love story: letters --}}
        @if ($stories->isNotEmpty())
            <section class="bg-al-blush/70 px-6 py-20">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Perjalanan Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-al-deep">Cerita Kami</h2>
                </div>
                <div class="mt-12 space-y-10">
                    @foreach ($stories as $story)
                        <article class="relative" style="--rot: {{ $loop->odd ? '-1.2deg' : '1.2deg' }}" {!! $reveal() !!}>
                            <div class="al-paper-white al-deckle relative px-6 pt-9 pb-8 shadow-[0_18px_40px_-28px_rgb(59_42_34/0.55)]">
                                <span class="al-tape"></span>
                                @if ($story->story_date)
                                    <p class="tc-num text-[11px] font-semibold tracking-[0.25em] text-al-rose uppercase">{{ $story->story_date }}</p>
                                @endif
                                <h3 class="mt-1 font-serif text-2xl font-semibold text-al-deep">{{ $story->title }}</h3>
                                @if ($story->photoUrl())
                                    <img src="{{ $story->photoUrl() }}" alt="" class="mt-3 w-full object-cover" loading="lazy">
                                @endif
                                <p class="tc-pretty mt-3 font-serif text-[1.05rem] leading-[1.7] whitespace-pre-line text-al-ink/90">{{ $story->body }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Gallery: polaroids --}}
        @if ($photos->isNotEmpty())
            <section class="px-5 py-20"
                     x-data="{ show: false, index: 0, photos: @js($photos->map->url()->values()) }"
                     x-on:keydown.escape.window="show = false">
                <div class="text-center" {!! $reveal() !!}>
                    <p class="tc-eyebrow">Momen Kami</p>
                    <h2 class="mt-3 font-script text-5xl text-al-deep">Galeri</h2>
                </div>
                <div class="mt-12 grid grid-cols-2 gap-x-4 gap-y-7">
                    @foreach ($photos as $photo)
                        @php $rot = [-4, 3, 2, -3, -2, 4][$loop->index % 6].'deg'; @endphp
                        <div class="al-polaroid" style="--rot: {{ $rot }}" {!! $reveal('al-drop-in') !!}>
                            <button type="button" x-on:click="index = {{ $loop->index }}; show = true" aria-label="Buka foto {{ $loop->iteration }}"
                                    class="tc-zoom relative block w-full bg-white p-2 pb-8 shadow-[0_14px_28px_-14px_rgb(0_0_0/0.45)]">
                                @if ($loop->index % 3 === 0)
                                    <span class="al-tape"></span>
                                @endif
                                <span class="block overflow-hidden">
                                    <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: 'Foto '.$loop->iteration }}" loading="lazy" class="aspect-square w-full object-cover">
                                </span>
                                @if ($photo->caption)
                                    <span class="absolute inset-x-2 bottom-1.5 truncate font-script text-lg text-al-deep">{{ $photo->caption }}</span>
                                @endif
                            </button>
                        </div>
                    @endforeach
                </div>
                <x-invitation.lightbox />
            </section>
        @endif

        {{-- Digital gift --}}
        @if ($giftAccounts->isNotEmpty())
            @include('themes.amplop-lilin.partials.gift')
        @endif

        @if ($ticketQr ?? null)
            <x-invitation.ticket :qr="$ticketQr" :guest="$guest" />
        @endif

        {{-- RSVP & wishes --}}
        @if ($showInteraction)
            <section id="rsvp" class="px-6 py-20 text-center">
                <div {!! $reveal() !!}>
                    <p class="tc-eyebrow">Kehadiran</p>
                    <h2 class="mt-3 font-script text-5xl text-al-deep">
                        {{ $invitation->sectionEnabled('rsvp') && $invitation->sectionEnabled('wishes') ? 'Konfirmasi & Ucapan' : ($invitation->sectionEnabled('rsvp') ? 'Konfirmasi Kehadiran' : 'Ucapan & Doa') }}
                    </h2>
                    <p class="tc-pretty mx-auto mt-4 mb-10 max-w-xs text-sm leading-relaxed text-al-ink/80">Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
                </div>
                @if ($demo ?? false)
                    @include('themes.amplop-lilin.livewire.wishes', [
                        'submitted' => false, 'rsvpEnabled' => true, 'wishesEnabled' => true, 'attendance' => 'yes',
                        'attendanceOptions' => \App\Enums\Attendance::cases(), 'maxPax' => 2, 'preview' => true,
                        'wishes' => $demoWishes, 'total' => $demoWishes->count(),
                    ])
                @else
                    <livewire:invitation.public-wishes :invitation="$invitation" :guest-id="$guest?->id" :guest-name="$guestName" :preview="$preview" />
                @endif
            </section>
        @endif

        {{-- Closing: sealed again --}}
        <section class="px-5 pt-6 pb-16">
            <div class="al-paper-white al-deckle relative px-8 py-14 text-center shadow-[0_30px_60px_-35px_rgb(59_42_34/0.6)]" {!! $reveal() !!}>
                <div class="pointer-events-none absolute inset-3 border border-al-gold/40"></div>
                <div class="relative mx-auto h-16 w-16">
                    <span class="al-seal-half" style="clip-path: none"></span>
                    <span class="al-seal-mark">{{ $monogram }}</span>
                </div>
                <p class="tc-eyebrow mt-7">Terima Kasih</p>
                @if ($invitation->closing_text)
                    <p class="tc-pretty mx-auto mt-5 max-w-sm text-[0.95rem] leading-[1.85] text-al-ink/85">{{ $invitation->closing_text }}</p>
                @endif
                <p class="mt-10 text-[11px] tracking-[0.25em] text-al-ink/70 uppercase">Kami yang berbahagia,</p>
                <p class="mt-2 font-script text-5xl text-al-deep">{{ $groom }} &amp; {{ $bride }}</p>
            </div>
        </section>

        <footer class="bg-al-deep px-6 py-7 text-center text-[11px] tracking-[0.18em] text-white/80 uppercase">
            Dibuat dengan <a href="{{ config('app.url') }}" class="font-semibold text-white">{{ $siteName ?? config('app.name') }}</a>
        </footer>
    </main>
</x-invitation.layout>
