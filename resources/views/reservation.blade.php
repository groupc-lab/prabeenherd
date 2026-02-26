<x-layout heading="Reserve a Table">

<section
    x-data="{ showTop:false }"
    x-init="setTimeout(() => showTop=true, 200)"
    class="relative overflow-hidden rounded-[2.5rem] border border-white/10"
    style="background-image:url('{{ asset('images/hero-reservation.jpeg') }}');
           background-size:cover;
           background-position:center;"
>
    <!--  for Dark overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/90 via-black/75 to-black/90"></div>

    <!--for Floating glow lights -->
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
                RESERVE
            </h1>

            <div class="w-44 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent mx-auto mt-6"></div>

            <p class="mt-6 text-zinc-200/90 tracking-[0.25em] uppercase text-sm">
                Book your table • Fast confirmation
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- LEFT: FORM CARD -->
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
                        Book your seat
                    </h2>
                    <p class="text-zinc-200/80 text-sm mt-2">
                        Fill details and we’ll confirm.
                    </p>

                    <form class="mt-6 space-y-4">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-zinc-200">Name</label>
                                <input class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-white/30"
                                       type="text" placeholder="Full name">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-200">Phone</label>
                                <input class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-white/30"
                                       type="text" placeholder="+44 ...">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-zinc-200">Date</label>
                                <input class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-white/30"
                                       type="date">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-200">Time</label>
                                <input class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-white/30"
                                       type="time">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-zinc-200">Guests</label>
                                <select class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-white/30">
                                    <option>1</option><option>2</option><option>3</option><option>4</option>
                                    <option>5</option><option>6</option><option>7</option><option>8+</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-200">Occasion</label>
                                <select class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-white/30">
                                    <option>None</option>
                                    <option>Birthday</option>
                                    <option>Anniversary</option>
                                    <option>Business</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-zinc-200">Notes</label>
                            <textarea class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-white/30"
                                      rows="3" placeholder="Any special request?"></textarea>
                        </div>

                        <button type="button"
                                class="w-full rounded-2xl bg-white px-6 py-3 text-sm font-bold text-zinc-900 hover:bg-zinc-100 transition">
                            Submit Reservation
                        </button>

                        <p class="text-xs text-zinc-200/70 text-center tracking-[0.18em] uppercase">
                            UI only now • We can connect DB later
                        </p>

                    </form>
                </div>

                <!-- corner shine -->
                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);">
                </div>
            </div>

            <!-- RIGHT: TIPS CARD -->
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
                        Reservation Tips
                    </h2>

                    <ul class="mt-5 space-y-3 text-zinc-200/85 text-sm">
                        <li class="border-b border-dashed border-white/20 pb-2">• For groups 8+, please call us.</li>
                        <li class="border-b border-dashed border-white/20 pb-2">• Peak hours: 7pm–9pm</li>
                        <li class="border-b border-dashed border-white/20 pb-2">• We keep tables for 10 minutes.</li>
                        <li class="border-b border-dashed border-white/20 pb-2">• Tell us about allergies in notes.</li>
                    </ul>

                    <div class="mt-8 rounded-2xl border border-white/15 bg-black/25 p-5">
                        <div class="font-semibold text-white">Need help?</div>
                        <div class="text-zinc-200/80 text-sm mt-2">
                            Call: <a class="hover:text-white transition" href="tel:+447570474398">+44 7570 474398</a>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="tel:+447570474398"
                               class="rounded-2xl bg-white px-6 py-2.5 text-sm font-bold text-zinc-900 hover:bg-zinc-100 transition">
                                Call Now
                            </a>
                            <a href="{{ route('contact') ?? '#' }}"
                               class="rounded-2xl border border-white/15 bg-white/10 px-6 py-2.5 text-sm font-semibold text-white hover:bg-white/15 transition">
                                Contact Page
                            </a>
                        </div>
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