<x-layout heading="Welcome" :showHeader="false">

    {{-- HERO --}}
    <section
        x-data="{
            show:false,
            onScroll(){
                const y = window.scrollY || 0;
                // simple parallax effect on the background layer
                const el = this.$refs.bg;
                if(el) el.style.transform = `translateY(${y * 0.12}px) scale(1.06)`;
            }
        }"
        x-init="show=true; window.addEventListener('scroll', () => onScroll()); onScroll();"
        class="relative overflow-hidden"
    >
        {{-- Background --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute inset-0"
                 x-ref="bg"
                 style="background-image:url('{{ asset('images/hero-about.jpeg') }}');
                        background-size:cover;
                        background-position:center;
                        transform:scale(1.06);">
            </div>

            {{-- Luxury overlays --}}
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/55 to-zinc-950"></div>

            {{-- Floating glow lights --}}
            <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full blur-3xl opacity-20 animate-pulse bg-white"></div>
            <div class="absolute -bottom-28 -right-28 h-96 w-96 rounded-full blur-3xl opacity-15 animate-pulse bg-white"></div>

            {{-- Subtle grid --}}
            <div class="absolute inset-0 opacity-[0.06]"
                 style="background-image:linear-gradient(rgba(255,255,255,0.12) 1px, transparent 1px),
                                        linear-gradient(90deg, rgba(255,255,255,0.12) 1px, transparent 1px);
                        background-size:52px 52px;">
            </div>
        </div>

        {{-- Content --}}
        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="max-w-2xl">

                <div
                    x-show="show"
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 translate-y-6"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs sm:text-sm text-zinc-200 border border-white/10 backdrop-blur"
                    style="font-family: Inter, sans-serif;"
                >
                    ⭐ Top-rated Chinese Restaurant • Fresh • Authentic
                </div>

                <h1
                    x-show="show"
                    x-transition:enter="transition ease-out delay-100 duration-700"
                    x-transition:enter-start="opacity-0 translate-y-8"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-6 text-4xl sm:text-6xl font-extrabold tracking-tight text-white"
                    style="font-family: Cinzel, serif;"
                >
                    Taste the
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-emerald-300">
                        real
                    </span>
                    Chinese flavors
                </h1>

                <p
                    x-show="show"
                    x-transition:enter="transition ease-out delay-200 duration-700"
                    x-transition:enter-start="opacity-0 translate-y-8"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-4 text-base sm:text-lg text-zinc-200"
                    style="font-family: Inter, sans-serif;"
                >
                    Handmade dumplings, wok-fired noodles, spicy Sichuan classics — served hot and fast.
                </p>

                <div
                    x-show="show"
                    x-transition:enter="transition ease-out delay-300 duration-700"
                    x-transition:enter-start="opacity-0 translate-y-8"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-8 flex flex-wrap gap-3"
                >
                    <a href="{{ route('menu') }}"
                       class="group relative overflow-hidden rounded-2xl bg-white text-zinc-950 px-7 py-3 font-bold shadow-[0_20px_60px_rgba(0,0,0,0.45)] hover:bg-zinc-100 transition"
                       style="font-family: Inter, sans-serif;">
                        <span class="relative z-10">Explore Menu</span>
                        <span class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                              style="background:radial-gradient(circle at 30% 20%, rgba(0,0,0,0.10), transparent 55%);"></span>
                    </a>

                    <a href="{{ route('reservation') }}"
                       class="rounded-2xl bg-white/10 text-white px-7 py-3 font-semibold hover:bg-white/15 transition border border-white/15 backdrop-blur"
                       style="font-family: Inter, sans-serif;">
                        Reserve a Table
                    </a>
                    <a href="{{ route('reviews') }}"
                       class="rounded-2xl border border-white/15 bg-white/10 text-white px-7 py-3 font-semibold hover:bg-white/15 transition backdrop-blur"
                       style="font-family: Inter, sans-serif;">
                        Reviews
                    </a>
                </div>

                {{-- Quick features --}}
                <div class="mt-12 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @php
                        $quick = [
                            ['title' => 'Dine-in',  'desc' => 'Comfort seating'],
                            ['title' => 'Pickup',  'desc' => 'Ready in 20–30 mins'],
                            ['title' => 'Delivery','desc' => 'Hot & fresh'],
                        ];
                    @endphp

                    @foreach($quick as $i => $q)
                        <div
                            x-data="{show:false}"
                            x-init="setTimeout(() => show=true, {{ 350 + $i*120 }} )"
                            x-show="show"
                            x-transition:enter="transition ease-out duration-700"
                            x-transition:enter-start="opacity-0 translate-y-6"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="group relative overflow-hidden rounded-3xl bg-white/10 backdrop-blur border border-white/10 p-5 hover:bg-white/15 transition"
                        >
                            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                                 style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.18), transparent 55%);">
                            </div>

                            <div class="relative">
                                <div class="font-semibold text-white" style="font-family:'Playfair Display', serif;">
                                    {{ $q['title'] }}
                                </div>
                                <div class="text-sm text-zinc-200 mt-1" style="font-family: Inter, sans-serif;">
                                    {{ $q['desc'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>


    {{-- HIGHLIGHTS --}}
    <section
        x-data
        class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8"
    >
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white"
                    style="font-family:'Playfair Display', serif;">
                    Today’s Highlights
                </h2>
                <p class="text-zinc-300 mt-1" style="font-family: Inter, sans-serif;">
                    Chef picks you’ll love
                </p>
            </div>

            <a href="{{ route('menu') }}"
               class="text-sm font-semibold text-emerald-200 hover:text-emerald-100 transition"
               style="font-family: Inter, sans-serif;">
                View full menu →
            </a>
        </div>

        <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($featured as $idx => $dish)
                <div
                    x-data="{show:false}"
                    x-init="setTimeout(() => show=true, {{ 120 + $idx*120 }} )"
                    x-show="show"
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 translate-y-6"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="group relative overflow-hidden rounded-3xl bg-white/5 border border-white/10 p-6 hover:bg-white/10 transition shadow-[0_18px_60px_rgba(0,0,0,0.35)]"
                >
                    {{-- hover glow --}}
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                         style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.18), transparent 55%);">
                    </div>

                    <div class="relative">
                        <div class="flex items-center justify-between gap-3">
                            <div class="text-lg font-bold text-white"
                                 style="font-family:'Playfair Display', serif;">
                                {{ $dish['name'] }}
                            </div>
                            <div class="text-white font-extrabold"
                                 style="font-family: Inter, sans-serif;">
                                £{{ number_format($dish['price'], 2) }}
                            </div>
                        </div>

                        <div class="text-zinc-300 text-sm mt-2" style="font-family: Inter, sans-serif;">
                            {{ $dish['desc'] }}
                        </div>

                        @if(!empty($dish['tag']))
                            <div class="mt-4 inline-flex rounded-full bg-amber-300/20 text-amber-200 px-3 py-1 text-xs border border-amber-300/20"
                                 style="font-family: Inter, sans-serif;">
                                {{ $dish['tag'] }}
                            </div>
                        @endif

                        <div class="mt-5 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>

                        <a href="{{ route('menu') }}"
                           class="mt-4 inline-flex text-sm font-semibold text-white/90 hover:text-white transition"
                           style="font-family: Inter, sans-serif;">
                            Order this →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</x-layout>