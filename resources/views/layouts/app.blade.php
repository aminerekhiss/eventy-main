<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Admin Dashboard') }}</title>

    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

    @include('layouts.alert')

    <div class="flex min-h-screen">

       
        <aside class="w-64 bg-gradient-to-b from-brand-600 to-brand-500 text-white shadow-xl fixed inset-y-0">
            
            <div class="flex items-center justify-center h-20 border-b border-white/20">
                <img src="{{ asset('logo/logo.png') }}" alt="Logo" class="h-12">
            </div>

            
            <nav class="mt-6 space-y-1 px-3">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          hover:bg-white/20 transition">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('items.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          hover:bg-white/20 transition">
                    <i class="fas fa-box"></i>
                    <span>Items</span>
                </a>

                <a href="{{ route('packages.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          hover:bg-white/20 transition">
                    <i class="fas fa-boxes"></i>
                    <span>Packages</span>
                </a>

                <a href="{{ route('category.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          hover:bg-white/20 transition">
                    <i class="fas fa-tags"></i>
                    <span>Categories</span>
                </a>

                     <a href="{{ route('shows.index') }}"
                         class="flex items-center gap-3 px-4 py-3 rounded-lg
                                  hover:bg-white/20 transition">
                          <i class="fas fa-masks-theater"></i>
                          <span>Shows</span>
                     </a>

                     <a href="{{ route('events.index') }}"
                         class="flex items-center gap-3 px-4 py-3 rounded-lg
                                  hover:bg-white/20 transition">
                          <i class="fas fa-calendar-days"></i>
                          <span>Events</span>
                     </a>

                <a href="{{ route('orders.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          hover:bg-white/20 transition">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>

                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          hover:bg-white/20 transition">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>

                
                <div class="border-t border-white/20 my-4"></div>

                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-3 w-full px-4 py-3 rounded-lg
                               hover:bg-red-500 transition">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        
        <main class="flex-1 ml-64">

            
            <header class="bg-white shadow-sm px-0 py-5 flex justify-between items-center border-b border-gray-100">
                <h1 class="text-3xl font-bold text-gray-800">
                    @yield('title')
                </h1>

                <div class="flex items-center gap-4">
                    <i class="fas fa-user-circle text-2xl text-brand-600"></i>
                    <span class="text-gray-700 font-medium">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                </div>
            </header>

            
            <section class="px-0 py-8">
                @yield('content')
            </section>

        </main>
    </div>

</body>

</html>
