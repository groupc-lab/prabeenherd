<x-layout heading="Contact Us">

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

        <!-- HEADER (animated like menu) -->
        <div class="text-center mb-14"
             x-show="showTop"
             x-transition:enter="transition ease-out duration-700"
             x-transition:enter-start="opacity-0 translate-y-6"
             x-transition:enter-end="opacity-100 translate-y-0">

            <h1 class="text-5xl sm:text-6xl font-extrabold tracking-[0.25em]"
                style="font-family: Cinzel, serif;">
                CONTACT
            </h1>

            <div class="w-44 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent mx-auto mt-6"></div>

            <p class="mt-6 text-zinc-200/90 tracking-[0.25em] uppercase text-sm">
                We’d love to hear from you
            </p>
        </div>

        @php
            // ✅ Edit these values
            $address = "Main Road, Your City";
            $phone = "+44 7570 474398";
            $email = "Prabinbhandhari@gmail.com";
            $whatsappNumber = "447570474398"; // no +, no spaces
            $hours = [
                "Mon–Fri" => "11:00 – 22:30",
                "Sat–Sun" => "11:00 – 23:00",
            ];

            // ✅ Replace this with your real Google Maps embed link if you want
            // Go Google Maps -> Share -> Embed a map -> copy src URL
            $mapEmbedSrc = "https://www.google.com/maps?q=London&output=embed";
        @endphp

        <!-- GRID (same as menu cards style) -->
        <div class="grid gap-6 lg:grid-cols-2">

            <!-- LEFT: Contact Info + Hours -->
            <div class="group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
                <!-- subtle hover glow -->
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                     style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);">
                </div>
                <!-- top accent line -->
                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                <div class="relative p-6 sm:p-8">
                    <h2 class="text-2xl sm:text-3xl font-bold"
                        style="font-family:'Playfair Display', serif;">
                        Get in touch
                    </h2>
                    <p class="mt-2 text-zinc-200/80 text-sm">
                        Contact us anytime — we’ll respond as soon as possible.
                    </p>

                    <div class="mt-6 space-y-3">
                        <div class="flex gap-3 border-b border-dashed border-white/25 pb-2">
                            <span class="w-24 text-white font-semibold">Address</span>
                            <span class="text-zinc-100/95">{{ $address }}</span>
                        </div>
                        <div class="flex gap-3 border-b border-dashed border-white/25 pb-2">
                            <span class="w-24 text-white font-semibold">Phone</span>
                            <a href="tel:{{ $phone }}" class="text-zinc-100/95 hover:text-white transition">
                                {{ $phone }}
                            </a>
                        </div>
                        <div class="flex gap-3 border-b border-dashed border-white/25 pb-2">
                            <span class="w-24 text-white font-semibold">Email</span>
                            <a href="mailto:{{ $email }}" class="text-zinc-100/95 hover:text-white transition break-all">
                                {{ $email }}
                            </a>
                        </div>
                    </div>

                    <div class="mt-7">
                        <div class="text-white font-semibold">Hours</div>
                        <div class="mt-3 space-y-2 text-sm text-zinc-200/80">
                            @foreach($hours as $day => $time)
                                <div class="flex justify-between border-b border-dashed border-white/20 pb-2">
                                    <span>{{ $day }}</span>
                                    <span class="text-zinc-100">{{ $time }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="https://wa.me/{{ $whatsappNumber }}"
                           target="_blank"
                           class="rounded-2xl bg-white px-6 py-2.5 text-sm font-bold text-zinc-900 hover:bg-zinc-100 transition">
                            WhatsApp Us
                        </a>

                        <a href="mailto:{{ $email }}"
                           class="rounded-2xl border border-white/15 bg-white/10 px-6 py-2.5 text-sm font-semibold text-white hover:bg-white/15 transition">
                            Email Us
                        </a>
                    </div>
                </div>

                <!-- corner shine -->
                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);">
                </div>
            </div>

            <!-- RIGHT: Contact Form -->
            <div class="group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
                <!-- subtle hover glow -->
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                     style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);">
                </div>
                <!-- top accent line -->
                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                <div class="relative p-6 sm:p-8">
                    <h2 class="text-2xl sm:text-3xl font-bold"
                        style="font-family:'Playfair Display', serif;">
                        Send a Message
                    </h2>
                    <p class="mt-2 text-zinc-200/80 text-sm">
                        Fill the form and we’ll get back to you.
                    </p>

                    <form class="mt-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-200">Name</label>
                            <input type="text" placeholder="Your name"
                                   class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-white/30">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-zinc-200">Email</label>
                            <input type="email" placeholder="you@example.com"
                                   class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-white/30">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-zinc-200">Message</label>
                            <textarea rows="5" placeholder="Write your message..."
                                      class="mt-1 w-full rounded-xl border border-white/15 bg-black/30 px-4 py-3 text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-white/30"></textarea>
                        </div>

                        <button type="button"
                                class="w-full rounded-2xl bg-white px-6 py-3 text-sm font-bold text-zinc-900 hover:bg-zinc-100 transition">
                            Send Message
                        </button>

                        <p class="text-xs text-zinc-200/70 text-center tracking-[0.18em] uppercase">
                            The real taste of Bombay
                        </p>
                    </form>
                </div>

                <!-- corner shine -->
                <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                     style="background:radial-gradient(circle, white, transparent 60%);">
                </div>
            </div>

        </div>

        <!-- MAP (same card style) -->
        <div class="mt-6 group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">
            <!-- subtle hover glow -->
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                 style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);">
            </div>
            <!-- top accent line -->
            <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

            <div class="relative p-3 sm:p-4">
                <iframe
                    src="{{ $mapEmbedSrc }}"
                    class="w-full h-[320px] rounded-2xl border border-white/10"
                    style="filter: grayscale(0.2) contrast(1.05) brightness(0.9);"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>

            <!-- corner shine -->
            <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                 style="background:radial-gradient(circle, white, transparent 60%);">
            </div>
        </div>

    </div>
</section>

</x-layout>