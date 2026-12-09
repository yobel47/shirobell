<section class="bg-gs-blush/60 px-6 py-20 text-center" x-data="{ zoom: null }" x-on:keydown.escape.window="zoom = null">
    <div {!! $reveal() !!}>
        <p class="tc-eyebrow">Tanda Kasih</p>
        <h2 class="mt-3 font-serif text-[2.6rem] leading-tight text-gs-deep italic">Amplop Digital</h2>
        <p class="tc-pretty mx-auto mt-4 max-w-xs text-sm leading-relaxed text-gs-ink/80">Doa restu Anda adalah karunia terindah bagi kami. Bagi yang ingin memberikan tanda kasih, dapat melalui:</p>
    </div>

    <div class="mt-10 space-y-5">
        @foreach ($giftAccounts as $account)
            <div {!! $reveal() !!}>
                @if ($account->isQris() && $account->qrisUrl())
                    <div class="rounded-[1.75rem] bg-white px-6 py-7 shadow-[0_24px_50px_-30px_rgb(43_26_23/0.5)]">
                        <p class="text-[10px] font-semibold tracking-[0.3em] text-gs-rose uppercase">{{ $account->provider }}</p>
                        <button type="button" x-on:click="zoom = @js($account->qrisUrl())" class="mx-auto mt-4 block w-48 overflow-hidden rounded-2xl border border-gs-blush bg-white p-2" aria-label="Perbesar QRIS">
                            <img src="{{ $account->qrisUrl() }}" alt="QRIS {{ $account->account_name }}" class="w-full" loading="lazy">
                        </button>
                        <p class="mt-2 text-xs text-gs-ink/70">Ketuk untuk memperbesar, lalu pindai dengan aplikasi pembayaran.</p>
                        <p class="mt-2 text-sm font-medium">a.n. {{ $account->account_name }}</p>
                    </div>
                @else
                    {{-- Bank card with a 3D tilt and a champagne sheen. --}}
                    <div x-data="gsTilt(10)" x-on:pointermove="move($event)" x-on:pointerleave="leave()"
                         class="gs-tilt gs-card-shine relative mx-auto aspect-[1.586] w-full max-w-sm overflow-hidden rounded-[1.5rem] p-6 text-left text-gs-cream shadow-[0_30px_50px_-24px_rgb(43_26_23/0.7)]">
                        <div class="gs-grain pointer-events-none absolute inset-0" aria-hidden="true"></div>
                        <div class="gs-pop relative flex h-full flex-col">
                            <div class="flex items-start justify-between">
                                <p class="font-serif text-2xl font-semibold tracking-wide">{{ $account->provider }}</p>
                                <span class="h-8 w-11 rounded-md bg-gradient-to-br from-gs-gold to-gs-gold/60 shadow-inner" aria-hidden="true"></span>
                            </div>
                            @if ($account->account_number)
                                <p class="tc-num mt-auto font-mono text-[1.35rem] tracking-[0.14em]">{{ $account->account_number }}</p>
                            @endif
                            <div class="mt-3 flex items-end justify-between gap-3" x-data="{ copied: false }">
                                <p class="truncate text-xs tracking-[0.18em] uppercase opacity-85">{{ $account->account_name }}</p>
                                @if ($account->account_number)
                                    <button type="button" class="shrink-0 rounded-full bg-gs-cream px-4 py-2 text-[11px] font-semibold text-gs-deep transition active:scale-95"
                                            x-on:click="navigator.clipboard.writeText(@js($account->account_number)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })">
                                        <span x-show="!copied">Salin nomor</span>
                                        <span x-show="copied" x-cloak role="status">Tersalin</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div x-show="zoom" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex flex-col items-center justify-center gap-4 bg-black/85 p-6" x-on:click.self="zoom = null">
        <img x-bind:src="zoom" alt="QRIS" class="max-h-[75vh] w-full max-w-sm rounded-2xl bg-white p-3">
        <div class="flex gap-2">
            <a x-bind:href="zoom" target="_blank" rel="noopener" class="rounded-full bg-white px-5 py-2 text-xs font-semibold text-gs-deep">Buka gambar</a>
            <button type="button" x-on:click="zoom = null" class="rounded-full bg-white/15 px-5 py-2 text-xs font-semibold text-white">Tutup</button>
        </div>
    </div>
</section>
