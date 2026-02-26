@props([
    'heading' => 'Page',
    'showHeader' => true,
])

<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-950">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $heading ?? 'Bombay Wok' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Alpine -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Alpine Intersect -->
    <script defer src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full text-zinc-100">
<div class="min-h-full flex flex-col">

    <!-- TOP BAR -->
    <div class="bg-black/60 backdrop-blur border-b border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 text-sm text-zinc-200">
            <div>📍 HanworthROad, Hounslow • ⏰ Mon–Sun: 11:00–22:30</div>
            <div>☎️ +44 7570474398 • 🚚 Delivery available</div>
        </div>
    </div>

    <!-- NAV -->
    <nav class="sticky top-0 z-50 bg-zinc-950/70 backdrop-blur border-b border-white/10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">

                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-emerald-400 to-amber-300 grid place-items-center text-zinc-950 font-black">
                        🐉
                    </div>
                    <div class="leading-tight">
                        <div class="text-white font-bold tracking-wide">Bombay Wok</div>
                        <div class="text-xs text-zinc-300">Chinese Restaurant</div>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-2">
                    <a class="px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:text-white hover:bg-white/10 transition"
                       href="{{ route('home') }}">Home</a>

                    <a class="px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:text-white hover:bg-white/10 transition"
                       href="{{ route('menu') }}">Menu</a>

                    <a class="px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:text-white hover:bg-white/10 transition"
                       href="{{ route('about') }}">About</a>

                    <a class="px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:text-white hover:bg-white/10 transition"
                       href="{{ route('contact') }}">Contact</a>

                    <a class="px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:text-white hover:bg-white/10 transition"
                       href="{{ route('reservation') }}">Reservation</a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('reservation') }}"
                       class="inline-flex items-center rounded-xl bg-gradient-to-r from-amber-300 to-emerald-300 px-4 py-2 text-sm font-semibold text-zinc-950 hover:opacity-90 transition shadow-lg shadow-emerald-500/10">
                        Book a Table
                    </a>
                </div>

            </div>
        </div>
    </nav>

    @if($showHeader)
        <header class="bg-zinc-950">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight">
                    {{ $heading }}
                </h1>
                <p class="text-zinc-300 mt-2">
                    Authentic Chinese flavors • Fresh ingredients • Fast service
                </p>
            </div>
        </header>
    @endif

    <!-- MAIN -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- FOOTER -->
    <footer class="bg-black/50 border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="text-white font-bold text-lg">Bombay Wok</div>
                <p class="text-zinc-300 mt-2 text-sm">
                    Dumplings, noodles, wok specials and signature duck — made with love.
                </p>
            </div>

            <div>
                <div class="text-white font-semibold">Hours</div>
                <ul class="mt-2 space-y-1 text-zinc-300 text-sm">
                    <li>Mon–Fri: 11:00 – 22:30</li>
                    <li>Sat–Sun: 11:00 – 23:00</li>
                </ul>
            </div>

            <div>
                <div class="text-white font-semibold">Contact</div>
                <ul class="mt-2 space-y-1 text-zinc-300 text-sm">
                    <li>Hanworth Road,Hounslow</li>
                    <li>+44 7570474398</li>
                    <li>prabinbhandhari@gmail.com</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="mx-auto max-w-7xl px-4 py-4 text-sm text-zinc-400 flex items-center justify-between">
                <span>© {{ date('Y') }} Bombay Wok</span>
                <span>Thanks for visiting</span>
            </div>
        </div>
    </footer>

</div>
</body>
</html>