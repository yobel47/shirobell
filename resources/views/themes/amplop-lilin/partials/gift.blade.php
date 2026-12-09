<section class="bg-al-blush/70 px-5 py-20 text-center" x-data="{ zoom: null }" x-on:keydown.escape.window="zoom = null">
    <div {!! $reveal() !!}>
        <p class="tc-eyebrow">Tanda Kasih</p>
        <h2 class="mt-3 font-script text-5xl text-al-deep">Amplop Digital</h2>
        <p class="tc-pretty mx-auto mt-4 max-w-xs text-sm leading-relaxed text-al-ink/80">Doa restu Anda adalah karunia terindah bagi kami. Bagi yang ingin memberikan tanda kasih, dapat melalui:</p>
    </div>

    <div class="mt-10 space-y-6">
        @foreach ($giftAccounts as $account)
            <div {!! $reveal() !!}>
                <div class="al-stamp" x-data="{ copied: false }">
                    <div class="al-paper-white relative border border-al-gold/40 px-6 py-7">
                        <div class="al-postmark absolute top-4 right-4 flex h-11 w-11 items-center justify-center font-serif text-sm text-al-rose italic" aria-hidden="true">{{ $monogram }}</div>
                        <p class="text-[10px] font-semibold tracking-[0.3em] text-al-rose uppercase">{{ $account->provider }}</p>
                        @if ($account->isQris() && $account->qrisUrl())
                            <button type="button" x-on:click="zoom = @js($account->qrisUrl())" class="mx-auto mt-4 block w-48 overflow-hidden border border-al-blush bg-white p-2" aria-label="Perbesar QRIS">
                                <img src="{{ $account->qrisUrl() }}" alt="QRIS {{ $account->account_name }}" class="w-full" loading="lazy">
                            </button>
                            <p class="mt-2 text-xs text-al-ink/70">Ketuk untuk memperbesar, lalu pindai dengan aplikasi pembayaran.</p>
                        @elseif ($account->account_number)
                            <p class="tc-num mt-4 font-serif text-[1.7rem] font-semibold tracking-[0.08em] text-al-deep">{{ $account->account_number }}</p>
                        @endif
                        <p class="mt-1 text-sm">a.n. {{ $account->account_name }}</p>
                        @if ($account->account_number)
                            <button type="button" class="tc-btn-outline mt-5"
                                    x-on:click="navigator.clipboard.writeText(@js($account->account_number)).then(() => { copied = true; setTimeout(() => copied = false, 1800) })">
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
        <div class="flex gap-2">
            <a x-bind:href="zoom" target="_blank" rel="noopener" class="rounded-full bg-white px-5 py-2 text-xs font-semibold text-al-deep">Buka gambar</a>
            <button type="button" x-on:click="zoom = null" class="rounded-full bg-white/15 px-5 py-2 text-xs font-semibold text-white">Tutup</button>
        </div>
    </div>
</section>
