@extends('header')

@section('content')

<section class="min-h-[80vh] bg-slate-100 py-10">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-slate-200 md:grid-cols-[1fr_1.1fr]">
            <!-- Image Panel -->
            <div class="relative hidden md:block">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1489515217757-5fd1be406fef?auto=format&fit=crop&w=1400&q=80');"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-black/40 to-black/70"></div>
                <div class="relative h-full p-10 flex flex-col justify-end text-white">
                    <p class="text-sm uppercase tracking-widest text-white/70">Welcome back</p>
                    <h2 class="mt-3 text-3xl font-bold">Hello Friend</h2>
                    <p class="mt-3 text-sm text-white/80">To keep connected with us, please login with your information.</p>
                    <a href="{{ route('register') }}" class="mt-6 inline-flex w-max items-center rounded-full bg-white/15 px-5 py-2 text-sm font-semibold text-white ring-1 ring-white/30 hover:bg-white/20">Signup</a>
                </div>
            </div>

            <!-- Form Panel -->
            <div class="p-8 sm:p-12">
                <div class="text-center">
                    <p class="text-xs font-semibold uppercase tracking-widest text-purple-600">Event Planner</p>
                    <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900">Sign In to Event Planner</h1>
                </div>

                <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-600">YOUR EMAIL</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-semibold text-slate-600">PASSWORD</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-slate-500 hover:text-purple-600">Forgot your password?</a>
                        </div>
                        <input
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400 @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full rounded-full bg-purple-600 px-5 py-3 text-sm font-semibold text-white hover:bg-purple-700 transition">Sign In</button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Don’t have an account?
                    <a href="{{ route('register') }}" class="font-semibold text-purple-600 hover:text-purple-700">Sign up</a>
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
