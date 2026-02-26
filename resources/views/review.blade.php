<x-layout heading="Reviews">

<section
    x-data="{ showTop:false }"
    x-init="setTimeout(() => showTop=true, 200)"
    class="relative overflow-hidden rounded-[2.5rem] border border-white/10"
    style="background-image:url('{{ asset('images/hero-menu.jpeg') }}');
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

        <!-- HEADER-->
        <div class="text-center mb-14"
             x-show="showTop"
             x-transition:enter="transition ease-out duration-700"
             x-transition:enter-start="opacity-0 translate-y-6"
             x-transition:enter-end="opacity-100 translate-y-0">

            <h1 class="text-5xl sm:text-6xl font-extrabold tracking-[0.25em]"
                style="font-family: Cinzel, serif;">
                REVIEWS
            </h1>

            <div class="w-44 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent mx-auto mt-6"></div>

            <p class="mt-6 text-zinc-200/90 tracking-[0.25em] uppercase text-sm">
                What customers say about Bombay Wok
            </p>
        </div>

        @php
           
            $ratingAvg = 4.7;
            $ratingCount = 328;

            $stats = [
                ['label' => 'Food', 'value' => '4.8'],
                ['label' => 'Service', 'value' => '4.6'],
                ['label' => 'Ambience', 'value' => '4.5'],
            ];

            $highlights = [
                ['title' => 'Fresh ingredients', 'desc' => 'Prepared daily with authentic flavours.'],
                ['title' => 'Fast service', 'desc' => 'Quick dine-in, takeaway & delivery.'],
                ['title' => 'Spice levels', 'desc' => 'Mild, medium, hot — just how you like it.'],
                ['title' => 'Family friendly', 'desc' => 'Comfort seating, warm hospitality.'],
            ];

            $reviews = [
                ['name' => 'Ayesha', 'stars' => 5, 'date' => '2 days ago', 'text' => 'Amazing flavours and great portion sizes. The noodles were perfect!'],
                ['name' => 'James', 'stars' => 5, 'date' => '1 week ago', 'text' => 'Fast service and the food was hot and fresh. Highly recommend the chef specials.'],
                ['name' => 'Priya', 'stars' => 4, 'date' => '2 weeks ago', 'text' => 'Great taste and friendly staff. Spice level was exactly how I wanted.'],
            ];

            $starBar = function($stars) {
                return str_repeat("★", $stars) . str_repeat("☆", 5 - $stars);
            };
        @endphp

        <!-- TOP GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT: Rating Summary -->
            <div class="lg:col-span-2 group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
                <!-- hover glow -->
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                     style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);"></div>
                <!-- top accent line -->
                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                <div class="relative p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-bold"
                                style="font-family:'Playfair Display', serif;">
                                Customer Rating
                            </h2>
                            <p class="mt-2 text-zinc-200/80 text-sm">
                                Based on {{ number_format($ratingCount) }} reviews
                            </p>
                        </div>

                        <div class="text-right">
                            <div class="text-5xl font-extrabold text-white leading-none"
                                 style="font-family:'Playfair Display', serif;">
                                {{ number_format($ratingAvg, 1) }}
                            </div>
                            <div class="mt-2 text-amber-200 text-lg tracking-wide">
                                ★★★★★
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($stats as $s)
                            <div class="rounded-2xl border border-white/15 bg-black/25 p-4">
                                <div class="text-sm text-zinc-200/80">{{ $s['label'] }}</div>
                                <div class="mt-1 text-xl font-bold text-white">{{ $s['value'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-7 rounded-2xl border border-white/15 bg-black/25 p-5">
                        <div class="font-semibold text-white">About Bombay Wok</div>
                        <p class="mt-2 text-sm text-zinc-200/80 leading-relaxed">
                            Bombay Wok is your neighbourhood spot for authentic Chinese favourites and chef-inspired specials.
                            We focus on fresh ingredients, traditional techniques, and bold flavours — served with warm hospitality.
                        </p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs text-zinc-200">Fresh Daily</span>
                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs text-zinc-200">Spice Levels</span>
                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs text-zinc-200">Family Friendly</span>
                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs text-zinc-200">Delivery & Pickup</span>
                        </div>
                    </div>
                </div>

                <!-- corner shine -->
                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);"></div>
            </div>

            <!-- RIGHT: Why People Love Us -->
            <div class="group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                     style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);"></div>
                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                <div class="relative p-6 sm:p-8">
                    <h2 class="text-2xl sm:text-3xl font-bold"
                        style="font-family:'Playfair Display', serif;">
                        Why People Love Us
                    </h2>

                    <div class="mt-6 space-y-3 text-sm">
                        @foreach($highlights as $h)
                            <div class="border-b border-dashed border-white/20 pb-3">
                                <div class="font-semibold text-white">{{ $h['title'] }}</div>
                                <div class="text-zinc-200/80 mt-1">{{ $h['desc'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-7 flex flex-wrap gap-3">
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

                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);"></div>
            </div>
        </div>


        <!-- BOTTOM GRID -->
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- LEFT: Review Form -->
            <div class="group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                     style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);"></div>
                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                <div class="relative p-6 sm:p-8">
                    <h2 class="text-2xl sm:text-3xl font-bold"
                        style="font-family:'Playfair Display', serif;">
                        Leave a Review
                    </h2>
                    <p class="mt-2 text-sm text-zinc-200/80">
                        (UI only for now — we can connect database later.)
                    </p>

                    <form class="mt-6 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-zinc-200">Name</label>
                                <input type="text" placeholder="Your name"
                                       class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-white/30">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-zinc-200">Rating</label>
                                <select class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-white/30">
                                    <option>5 - Excellent</option>
                                    <option>4 - Good</option>
                                    <option>3 - Ok</option>
                                    <option>2 - Poor</option>
                                    <option>1 - Bad</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-zinc-200">Message</label>
                            <textarea rows="5" placeholder="Write your review..."
                                      class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-white/30"></textarea>
                        </div>

                        <button type="button"
                                class="w-full rounded-2xl bg-white px-6 py-3 text-sm font-bold text-zinc-900 hover:bg-zinc-100 transition">
                            Submit Review
                        </button>

                        <p class="text-xs text-zinc-200/70 text-center tracking-[0.18em] uppercase">
                            The real taste of Bombay
                        </p>
                    </form>
                </div>

                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);"></div>
            </div>

            <!-- RIGHT: Reviews List -->
            <div class="group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                     style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);"></div>
                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                <div class="relative p-6 sm:p-8">
                    <h2 class="text-2xl sm:text-3xl font-bold"
                        style="font-family:'Playfair Display', serif;">
                        Latest Reviews
                    </h2>

                    <div class="mt-6 space-y-4">
                        @foreach($reviews as $r)
                            <div class="rounded-2xl border border-white/15 bg-black/25 p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="font-semibold text-white">{{ $r['name'] }}</div>
                                        <div class="text-amber-200 text-sm tracking-wide">
                                            {{ $starBar($r['stars']) }}
                                        </div>
                                    </div>
                                    <div class="text-xs text-zinc-200/70">{{ $r['date'] }}</div>
                                </div>
                                <p class="mt-3 text-sm text-zinc-200/80 leading-relaxed">
                                    {{ $r['text'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('contact') ?? '#' }}"
                           class="rounded-2xl border border-white/15 bg-white/10 px-6 py-2.5 text-sm font-semibold text-white hover:bg-white/15 transition">
                            Contact Us
                        </a>
                        <a href="{{ route('reservation') ?? '#' }}"
                           class="rounded-2xl bg-white px-6 py-2.5 text-sm font-bold text-zinc-900 hover:bg-zinc-100 transition">
                            Reserve
                        </a>
                    </div>
                </div>

                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);"></div>
            </div>

        </div>

    </div>
</section>

</x-layout>