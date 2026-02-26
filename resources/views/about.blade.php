<x-layout heading="About Bombay Wok">

<section
    x-data="{ showTop:false }"
    x-init="setTimeout(() => showTop=true, 200)"
    class="relative overflow-hidden rounded-[2.5rem] border border-white/10"
    style="background-image:url('{{ asset('images/hero-about.jpeg') }}');
           background-size:cover;
           background-position:center;"
>
    <!-- Dark overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/90 via-black/75 to-black/90"></div>

    <!-- Floating glow lights -->
    <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full blur-3xl opacity-20 animate-pulse bg-white"></div>
    <div class="absolute -bottom-24 -right-24 h-96 w-96 rounded-full blur-3xl opacity-15 animate-pulse bg-white"></div>

    <div class="relative max-w-6xl mx-auto px-6 py-16 text-white"
         style="font-family: Inter, sans-serif;">

        <!-- HEADER (animated like menu) -->
        <div class="text-center mb-14"
             x-show="showTop"
             x-transition:enter="transition ease-out duration-700"
             x-transition:enter-start="opacity-0 translate-y-6"
             x-transition:enter-end="opacity-100 translate-y-0">

            <h1 class="text-5xl sm:text-6xl font-extrabold tracking-[0.25em]"
                style="font-family: Cinzel, serif;">
                ABOUT
            </h1>

            <div class="w-44 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent mx-auto mt-6"></div>

            <p class="mt-6 text-zinc-200/90 tracking-[0.25em] uppercase text-sm">
                Bombay Wok • Fresh • Authentic • Family Friendly
            </p>
        </div>

        <!-- GRID (same as menu layout) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT BIG CARD -->
            <div class="lg:col-span-2 group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
                <!-- hover glow -->
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                     style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);">
                </div>

                <!-- top accent line -->
                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                <div class="relative p-6 sm:p-8 space-y-4">
                    <h2 class="text-2xl sm:text-3xl font-bold"
                        style="font-family:'Playfair Display', serif;">
                        Our Story
                    </h2>

                    <p class="text-zinc-200/85 leading-relaxed">
                        Bombay Wok is a neighborhood restaurant serving classic Chinese favorites and chef-inspired specials.
                        We focus on fresh ingredients, traditional techniques, and bold flavors.
                    </p>

                    <p class="text-zinc-200/85 leading-relaxed">
                        From dumplings and noodles to sizzling wok dishes, our menu is designed for families, friends,
                        and anyone who loves authentic Chinese food.
                    </p>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl border border-white/15 bg-black/25 p-4">
                            <div class="font-semibold text-white">Fresh Daily</div>
                            <div class="text-sm text-zinc-200/80 mt-1">Prepared every day</div>
                        </div>

                        <div class="rounded-2xl border border-white/15 bg-black/25 p-4">
                            <div class="font-semibold text-white">Traditional</div>
                            <div class="text-sm text-zinc-200/80 mt-1">Authentic recipes</div>
                        </div>

                        <div class="rounded-2xl border border-white/15 bg-black/25 p-4">
                            <div class="font-semibold text-white">Fast Service</div>
                            <div class="text-sm text-zinc-200/80 mt-1">Dine-in & takeaway</div>
                        </div>
                    </div>
                </div>

                <!-- corner shine -->
                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);">
                </div>
            </div>

            <!-- RIGHT PROMISE CARD -->
            <div class="group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
                <!-- hover glow -->
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                     style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);">
                </div>

                <!-- top accent line -->
                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                <div class="relative p-6 sm:p-8">
                    <h2 class="text-2xl sm:text-3xl font-bold"
                        style="font-family:'Playfair Display', serif;">
                        Our Promise
                    </h2>

                    <p class="mt-3 text-zinc-200/80 text-sm leading-relaxed">
                        Great taste, generous portions, and warm hospitality — every visit.
                    </p>

                    <div class="mt-6 space-y-3 text-sm">
                        <div class="flex items-center justify-between border-b border-dashed border-white/20 pb-2">
                            <span>✅ Vegetarian options</span>
                            <span class="text-zinc-200/70">Available</span>
                        </div>
                        <div class="flex items-center justify-between border-b border-dashed border-white/20 pb-2">
                            <span>✅ Spice levels</span>
                            <span class="text-zinc-200/70">Mild–Hot</span>
                        </div>
                        <div class="flex items-center justify-between border-b border-dashed border-white/20 pb-2">
                            <span>✅ Family friendly</span>
                            <span class="text-zinc-200/70">Seating</span>
                        </div>
                        <div class="flex items-center justify-between border-b border-dashed border-white/20 pb-2">
                            <span>✅ Delivery & pickup</span>
                            <span class="text-zinc-200/70">Fast</span>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('menu') ?? '#' }}"
                           class="rounded-2xl bg-white px-6 py-2.5 text-sm font-bold text-zinc-900 hover:bg-zinc-100 transition">
                            View Menu
                        </a>

                        <a href="{{ route('reservation') ?? '#' }}"
                           class="rounded-2xl border border-white/15 bg-white/10 px-6 py-2.5 text-sm font-semibold text-white hover:bg-white/15 transition">
                            Reserve
                        </a>
                    </div>
                </div>

                <!-- corner shine -->
                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);">
                </div>
            </div>

        </div>

    </div>
</section>

</x-layout>