<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Booking System</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>

<body class="flex flex-col min-h-screen bg-slate-50 text-slate-900 antialiased">

    
    <nav class="bg-white/90 backdrop-blur border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">
            <div class="flex h-20 items-center justify-between">
                
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('logo/logo.png') }}" alt="Logo" class="h-12 w-auto">
                </a>

                
                <div class="hidden md:flex items-center gap-8 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="hover:text-purple-600 transition">Home</a>
                    <a href="{{ route('about') }}" class="hover:text-purple-600 transition">About</a>
                    <a href="{{ route('contact') }}" class="hover:text-purple-600 transition">Contact</a>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        
                        <div class="relative group">
                            <button type="button" class="flex items-center gap-2 rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-purple-600 text-white text-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>

                            <div
                                class="absolute right-0 mt-3 w-60 rounded-2xl bg-white p-2 shadow-2xl ring-1 ring-slate-200 opacity-0 group-hover:opacity-100 invisible group-hover:visible transition-all duration-200 z-50">
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-xl px-4 py-3 text-sm hover:bg-slate-50">
                                    <i class="ri-user-settings-line"></i> Profile
                                </a>
                                <a href="{{ route('cart.index') }}" class="flex items-center gap-2 rounded-xl px-4 py-3 text-sm hover:bg-slate-50">
                                    <i class="ri-shopping-cart-fill"></i> My Cart
                                </a>
                                <a href="{{ route('myorders') }}" class="flex items-center gap-2 rounded-xl px-4 py-3 text-sm hover:bg-slate-50">
                                    <i class="ri-shopping-bag-fill"></i> My Orders
                                </a>
                                <form action="{{ route('logout') }}" method="post" class="pt-2">
                                    @csrf
                                    <button type="submit"
                                        class="w-full rounded-xl px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">
                                        <i class="ri-logout-box-line"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-purple-600">Login</a>
                        <a href="{{ route('register') }}"
                            class="rounded-full bg-purple-600 px-5 py-2 text-sm font-semibold text-white hover:bg-purple-700 transition">
                            Signup
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    
    <main class="flex-grow">
        @yield('content')
    </main>
    <footer class="mt-auto bg-gradient-to-r from-purple-600 to-purple-900 text-white py-8 px-10">
        <p class="text-center text-sm">
            &copy; {{ date('Y') }} Eventy. All Rights Reserved.
        </p>
    </footer>

</body>

</html>
