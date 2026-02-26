<x-layout heading="Menu">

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

        <!-- HEADER (animated) -->
        <div class="text-center mb-14"
             x-show="showTop"
             x-transition:enter="transition ease-out duration-700"
             x-transition:enter-start="opacity-0 translate-y-6"
             x-transition:enter-end="opacity-100 translate-y-0">

            <h1 class="text-5xl sm:text-6xl font-extrabold tracking-[0.25em]"
                style="font-family: Cinzel, serif;">
                MENU
            </h1>

            <div class="w-44 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent mx-auto mt-6"></div>

            <p class="mt-6 text-zinc-200/90 tracking-[0.25em] uppercase text-sm">
                Authentic • Fresh • Premium
            </p>
        </div>

        @php
        $sections = [
            ['title' => 'Mains', 'price' => '£10.45', 'items' => [
                "Sweet & Sour Chicken",
                "Chicken Curry",
                "Beef in Black Bean Sauce",
                "King Prawn Curry",
                "Vegetable Chow Mein",
                "Chicken Chow Mein",
                "Special Fried Rice",
                "Singapore Noodles"
            ]],
            ['title' => "Chef’s Recommendations", 'price' => '£12.95', 'items' => [
                "Crispy Shredded Beef",
                "Salt & Pepper Chicken",
                "Kung Po Chicken",
                "Aromatic Duck",
                "House Special Curry"
            ]],
            ['title' => "Rice & Noodles", 'price' => '£4.95', 'items' => [
                "Egg Fried Rice",
                "Boiled Rice",
                "Chicken Fried Rice",
                "Beef Fried Rice",
                "Singapore Fried Rice",
                "Vegetable Noodles"
            ]],
            ['title' => "Dessert", 'price' => '£4.50', 'items' => [
                "Banana Fritters",
                "Pineapple Fritters",
                "Ice Cream",
                "Chocolate Fudge Cake"
            ]],
        ];
        @endphp

        <!-- MENU GRID -->
        <div class="grid gap-6 lg:grid-cols-2">
            @foreach($sections as $sec)
                <div class="group relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 shadow-[0_30px_90px_rgba(0,0,0,0.65)]">

                    <!-- subtle hover glow -->
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                         style="background:radial-gradient(circle at 30% 20%, rgba(255,255,255,0.20), transparent 55%);">
                    </div>

                    <!-- top accent line -->
                    <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-white/50 to-transparent"></div>

                    <div class="relative p-6 sm:p-8">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-2xl sm:text-3xl font-bold"
                                style="font-family:'Playfair Display', serif;">
                                {{ $sec['title'] }}
                            </h2>
                            <span class="px-4 py-2 bg-white/10 rounded-xl font-semibold">
                                {{ $sec['price'] }}
                            </span>
                        </div>

                        <div class="space-y-3">
                            @foreach($sec['items'] as $item)
                                <div class="flex justify-between border-b border-dashed border-white/25 pb-2">
                                    <span class="text-zinc-100/95 group-hover:text-white transition">{{ $item }}</span>
                                    <span class="text-white font-semibold">{{ $sec['price'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- corner shine -->
                    <div class="absolute -right-24 -top-24 h-48 w-48 rotate-12 opacity-10 group-hover:opacity-20 transition duration-500"
                         style="background:radial-gradient(circle, white, transparent 60%);">
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

</x-layout>