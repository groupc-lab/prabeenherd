<div class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            <!-- Left Side Links -->
            <div class="flex items-center">
                <div class="ml-2 flex items-baseline space-x-2">
                    <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                        Home
                    </x-nav-link>

                    <x-nav-link href="{{ route('about') }}" :active="request()->routeIs('about')">
                        About
                    </x-nav-link>

                    <x-nav-link href="{{ route('contact') }}" :active="request()->routeIs('contact')">
                        Contact
                    <x-nav-link href="{{ route('reviews') }}" :active="request()->routeIs('reviews')">
                        Reviews
                    </x-nav-link>
                    
         