<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MealPrep Katering - Portal Admin & Katalog Menu</title>
    <meta name="description" content="Kelola pesanan, pembayaran, dan katalog paket meal-prep dari satu portal admin.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Tailwind via CDN agar langsung jalan tanpa build. Untuk produksi, pindahkan ke Vite. --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Bricolage Grotesque"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        body: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        paper: '#F1F6F2',
                        lid: '#DCE9E1',
                        ink: '#12251D',
                        leaf: '#2E7D52',
                        chili: '#E4452E',
                        kunyit: '#F2B33D',
                    },
                },
            },
        }
    </script>
    <style>
        body { font-family: Figtree, ui-sans-serif, system-ui, sans-serif; }
        @media (prefers-reduced-motion: no-preference) {
            .lid-open { animation: lid 900ms cubic-bezier(.2,.8,.2,1) both; transform-origin: left center; }
            @keyframes lid { from { transform: rotate(-6deg) translateY(-10px); opacity: .0; } to { transform: none; opacity: 1; } }
        }
    </style>
</head>
<body class="bg-paper text-ink font-body antialiased">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-30 border-b border-ink/10 bg-paper/90 backdrop-blur">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-3">
            <a href="#" class="font-display text-xl font-extrabold tracking-tight">MealPrep<span class="text-chili">.</span>Katering</a>
            <div class="flex items-center gap-1 sm:gap-4 text-sm font-medium">
                <a href="#statistik" class="hidden rounded-lg px-3 py-2 hover:bg-lid sm:inline">Statistik</a>
                <a href="#katalog" class="hidden rounded-lg px-3 py-2 hover:bg-lid sm:inline">Katalog</a>
                <a href="{{ url('/admin') }}" class="rounded-xl bg-ink px-4 py-2 text-paper hover:bg-leaf focus:outline-none focus-visible:ring-2 focus-visible:ring-kunyit">Masuk Admin</a>
            </div>
        </nav>
    </header>

    {{-- HERO --}}
    <section class="mx-auto grid max-w-6xl items-center gap-12 px-5 pb-16 pt-14 lg:grid-cols-[1.05fr_1fr] lg:pb-24 lg:pt-20">
        <div>
            <p class="mb-4 inline-flex items-center gap-2 rounded-full bg-lid px-3 py-1 text-sm font-medium text-leaf">
                <span class="h-2 w-2 rounded-full bg-leaf"></span> Portal admin dapur meal-prep
            </p>
            <h1 class="font-display text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl">
                Satu portal untuk menu, pesanan, dan pembayaran katering Anda.
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-ink/75">
                Atur paket Diet, Bulking, Keto, dan Harian, pantau pesanan dari dapur sampai kurir, lalu verifikasi bukti transfer tanpa pindah aplikasi.
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ url('/admin') }}" class="rounded-xl bg-chili px-6 py-3 font-semibold text-white shadow-lg shadow-chili/25 hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-ink">Buka Dashboard Admin</a>
                <a href="#katalog" class="rounded-xl border-2 border-ink px-6 py-3 font-semibold hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-chili">Lihat Katalog Menu</a>
            </div>
        </div>

        {{-- Wadah meal-prep: tiap sekat menampilkan angka asli dari database --}}
        <div id="statistik" class="lid-open relative" aria-label="Statistik ringkas">
            <div class="rounded-[2rem] border-4 border-ink bg-lid p-4 shadow-[10px_10px_0_0_#12251D]">
                <div class="grid grid-cols-2 grid-rows-[auto_auto] gap-3">
                    <div class="row-span-2 flex flex-col justify-between rounded-[1.5rem] bg-white p-5">
                        <span class="text-sm font-medium text-ink/70">Porsi sudah dipesan</span>
                        <span class="font-display text-6xl font-extrabold leading-none text-leaf">{{ number_format($totalPorsi, 0, ',', '.') }}</span>
                    </div>
                    <div class="rounded-2xl bg-kunyit p-5">
                        <span class="block text-sm font-medium">Paket menu</span>
                        <span class="font-display text-4xl font-extrabold">{{ $totalPaket }}</span>
                    </div>
                    <div class="rounded-[1.75rem_0.75rem_1.75rem_0.75rem] bg-chili p-5 text-white">
                        <span class="block text-sm font-medium">Total pesanan</span>
                        <span class="font-display text-4xl font-extrabold">{{ $totalPesanan }}</span>
                    </div>
                    <div class="col-span-2 flex items-center justify-between rounded-full bg-ink px-6 py-4 text-paper">
                        <span class="text-sm font-medium">Pengguna terdaftar</span>
                        <span class="font-display text-3xl font-extrabold">{{ $totalPengguna }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KATALOG --}}
    <section id="katalog" class="border-y border-ink/10 bg-white py-16 lg:py-24">
        <div class="mx-auto max-w-6xl px-5">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Paket menu terbaru</h2>
                    <p class="mt-2 max-w-lg text-ink/70">Enam paket terakhir yang ditambahkan ke katalog. Harga per porsi, stok selalu mengikuti data di dashboard.</p>
                </div>
                <a href="/admin/paket-menus" class="rounded-xl bg-lid px-4 py-2 text-sm font-semibold hover:bg-leaf hover:text-white">Kelola semua paket</a>
            </div>

            @php
                $warna = [
                    'Diet' => ['bg' => 'bg-leaf', 'badge' => 'bg-leaf/10 text-leaf'],
                    'Bulking' => ['bg' => 'bg-chili', 'badge' => 'bg-chili/10 text-chili'],
                    'Keto' => ['bg' => 'bg-kunyit', 'badge' => 'bg-kunyit/25 text-ink'],
                    'Harian' => ['bg' => 'bg-ink', 'badge' => 'bg-ink/10 text-ink'],
                ];
            @endphp

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($paketTerbaru as $paket)
                    @php $c = $warna[$paket->jenis] ?? $warna['Harian']; @endphp
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-ink/10 bg-paper">
                        @if ($paket->foto_menu)
                            <img src="{{ asset('storage/' . $paket->foto_menu) }}" alt="Foto {{ $paket->nama_paket }}" class="h-48 w-full object-cover" loading="lazy">
                        @else
                            <div class="flex h-48 items-end p-5 {{ $c['bg'] }}">
                                <span class="font-display text-5xl font-extrabold text-white/90">{{ $paket->jenis }}</span>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-display text-xl font-bold leading-snug">{{ $paket->nama_paket }}</h3>
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $c['badge'] }}">{{ $paket->jenis }}</span>
                            </div>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-ink/70">{{ \Illuminate\Support\Str::limit($paket->deskripsi_isi, 110) }}</p>

                            <div class="mt-5 flex items-end justify-between border-t border-ink/10 pt-4">
                                <div>
                                    <p class="font-display text-2xl font-extrabold">Rp {{ number_format($paket->harga_per_porsi, 0, ',', '.') }}</p>
                                    <p class="text-xs text-ink/60">per porsi</p>
                                </div>
                                @if ($paket->stok_porsi > 0)
                                    <p class="text-sm font-medium text-leaf">Stok {{ $paket->stok_porsi }} porsi</p>
                                @else
                                    <p class="text-sm font-medium text-chili">Stok habis</p>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border-2 border-dashed border-ink/20 p-10 text-center">
                        <p class="font-display text-xl font-bold">Katalog masih kosong</p>
                        <p class="mt-1 text-ink/70">Tambahkan paket pertama lewat dashboard admin.</p>
                        <a href="{{ url('/admin') }}" class="mt-4 inline-block rounded-xl bg-ink px-5 py-2.5 font-semibold text-paper">Tambah paket menu</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA ADMIN --}}
    <section class="mx-auto max-w-6xl px-5 py-16 lg:py-24">
        <div class="grid items-center gap-8 rounded-[2rem] bg-leaf p-8 text-white sm:p-12 lg:grid-cols-[1.4fr_1fr]">
            <div>
                <h2 class="font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Pesanan baru menunggu diverifikasi?</h2>
                <p class="mt-3 max-w-lg text-white/85">Masuk ke dashboard untuk mengecek bukti transfer, mengubah status pesanan, dan melihat pendapatan terbaru.</p>
            </div>
            <div class="lg:text-right">
                <a href="{{ url('/admin') }}" class="inline-block rounded-xl bg-kunyit px-7 py-3.5 font-bold text-ink hover:brightness-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Masuk ke /admin</a>
            </div>
        </div>
    </section>

    <footer class="border-t border-ink/10 py-8 text-center text-sm text-ink/60">
        &copy; {{ date('Y') }} MealPrep Katering. Dibangun dengan Laravel 11 dan Filament v3.
    </footer>
</body>
</html>
