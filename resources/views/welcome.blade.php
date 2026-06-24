@extends('header')

@section('content')
<!-- Banner -->
<section class="w-full px-5 py-6">
    <div class="relative w-full overflow-hidden rounded-2xl shadow-2xl">
        <div class="h-[420px] md:h-[520px] w-full bg-center bg-cover" style="background-image: url('{{ asset('rave.jpg') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-wide text-center px-6">MADE FOR THOSE<br>WHO DO</h1>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="w-full px-5 py-12">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold">Upcoming <span class="text-purple-600">Events</span></h2>
            @if($hasFilters)
                <p class="mt-1 text-xs text-slate-500">Showing {{ $events->count() }} result{{ $events->count() === 1 ? '' : 's' }} for your filters</p>
            @endif
        </div>
        <form action="{{ route('home') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2 rounded-full bg-white px-4 py-2 shadow-sm ring-1 ring-slate-100">
                <i class="ri-search-line text-slate-400"></i>
                <input type="text" name="query" value="{{ $search }}" placeholder="Search" class="w-40 bg-transparent text-xs outline-none placeholder:text-slate-400">
            </div>
            <div class="flex items-center gap-2 rounded-full bg-white px-3 py-2 shadow-sm ring-1 ring-slate-100">
                <select name="weekday" class="bg-transparent text-xs text-slate-600 outline-none">
                    <option value="">Weekdays</option>
                    @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                        <option value="{{ $day }}" @selected($weekday === $day)>{{ $day }}</option>
                    @endforeach
                </select>
                <i class="ri-arrow-down-s-line text-slate-400"></i>
            </div>
            <div class="flex items-center gap-2 rounded-full bg-white px-3 py-2 shadow-sm ring-1 ring-slate-100">
                <select name="category" class="bg-transparent text-xs text-slate-600 outline-none">
                    <option value="">Any category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <i class="ri-arrow-down-s-line text-slate-400"></i>
            </div>
            <button type="submit" class="rounded-full bg-purple-600 px-4 py-2 text-xs font-semibold text-white hover:bg-purple-700 transition">Apply</button>
            @if($hasFilters)
                <a href="{{ route('home') }}" class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:border-slate-300">Clear</a>
            @endif
        </form>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse($events as $event)
            <div class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100 hover:shadow-2xl transition">
                <div class="relative">
                    @if($event->image)
                        <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->name }}" class="h-48 w-full object-cover" />
                    @else
                        <div class="h-48 w-full bg-gradient-to-br from-purple-500 to-indigo-600"></div>
                    @endif
                    <span class="absolute top-4 left-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-purple-700">Featured</span>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $event->date_from ? $event->date_from->format('M d, Y') : '-' }}</span>
                        <span class="font-semibold text-slate-800">TND {{ number_format($event->price, 2) }}</span>
                    </div>
                    <h3 class="mt-2 text-lg font-semibold text-slate-900">{{ $event->name }}</h3>
                    <p class="mt-2 text-sm text-slate-500 line-clamp-2">{{ Str::limit($event->description, 100) }}</p>
                    <div class="mt-4 flex items-center justify-between">
                        @auth
                            <a href="{{ route('bookevent', $event->id) }}" class="rounded-full bg-purple-600 px-4 py-2 text-xs font-semibold text-white hover:bg-purple-700 transition">Book Event</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full bg-purple-600 px-4 py-2 text-xs font-semibold text-white hover:bg-purple-700 transition">Login to Book</a>
                        @endauth
                        <span class="text-xs text-slate-500">Places: {{ $event->places_available }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white p-8 text-center text-sm text-slate-500 shadow-sm ring-1 ring-slate-100">
                No events found. Try changing the filters.
            </div>
        @endforelse
    </div>
</section>

<!-- Upcoming Shows -->
@if(isset($shows) && $shows->count() > 0)
<section class="w-full px-5 pb-16">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold">Upcoming Shows</h2>
            <p class="text-sm text-slate-500">Live experiences with premium seating</p>
        </div>
        <a href="{{ route('shows.index') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700">View all shows</a>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($shows as $show)
            <a href="{{ route('viewshow', $show->id) }}" class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100 hover:shadow-2xl transition">
                <div class="relative">
                    @if($show->image)
                        <img src="{{ asset('storage/'.$show->image) }}" alt="{{ $show->name }}" class="h-48 w-full object-cover" />
                    @else
                        <div class="h-48 w-full bg-gradient-to-br from-slate-700 to-slate-900"></div>
                    @endif
                    <span class="absolute top-4 right-4 rounded-full bg-black/60 px-3 py-1 text-xs font-semibold text-white">Live</span>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $show->show_date ? $show->show_date->format('M d, Y') : '-' }}</span>
                        <span class="font-semibold text-slate-800">TND {{ number_format($show->price, 2) }}</span>
                    </div>
                    <h3 class="mt-2 text-lg font-semibold text-slate-900">{{ $show->name }}</h3>
                    <p class="mt-2 text-sm text-slate-500 line-clamp-2">{{ Str::limit($show->description, 90) }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

<!-- Packages -->
<section id="packages" class="bg-slate-50">
    <div class="w-full px-5 py-16">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Premium Packages</h2>
                <p class="text-sm text-slate-500">All-inclusive options for every event size</p>
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $package)
                <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 hover:shadow-2xl transition">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900">{{ $package->name }}</h3>
                        <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700">Popular</span>
                    </div>
                    <p class="mt-4 text-4xl font-extrabold text-slate-900">
                        {{ $package->price }} <span class="text-sm font-medium text-slate-500">TND</span>
                    </p>
                    <div class="mt-2 flex items-center gap-2 text-sm text-slate-500">
                        <i class="ri-user-fill"></i>
                        <span>Up to {{ $package->capacity }} persons</span>
                    </div>
                    <p class="mt-4 text-sm text-slate-500 line-clamp-3">{{ $package->description }}</p>
                    <a href="{{ route('viewpackage', $package->id) }}" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-purple-600 px-5 py-3 text-sm font-semibold text-white hover:bg-purple-700 transition">
                        <i class="ri-shopping-bag-fill"></i>
                        Get Package
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pagination -->
<section class="w-full px-5 pb-12 flex justify-center">
    {{ $packages->links() }}
</section>

@endsection
