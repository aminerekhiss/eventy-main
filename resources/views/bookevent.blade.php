@extends('header')
@section('content')
    <section class="max-w-7xl mx-auto px-6 lg:px-10 py-10">
        <div class="relative overflow-hidden rounded-3xl shadow-2xl">
            @if($event->image)
                <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->name }}" class="h-[360px] w-full object-cover">
            @else
                <div class="h-[360px] w-full bg-gradient-to-br from-purple-600 to-indigo-700"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
            <div class="absolute inset-0 flex items-end">
                <div class="p-8 text-white">
                    <p class="text-xs uppercase tracking-widest text-white/70">Book Event</p>
                    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">{{ $event->name }}</h1>
                    <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-white/90">
                        <span class="inline-flex items-center gap-2"><i class="ri-calendar-line"></i>{{ $event->date_from ? $event->date_from->format('M d, Y') : '-' }}</span>
                        <span class="inline-flex items-center gap-2"><i class="ri-user-fill"></i>{{ $event->places_available }} places</span>
                        <span class="inline-flex items-center gap-2"><i class="ri-ticket-2-line"></i>TND {{ number_format($event->price, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
                <h2 class="text-xl font-semibold">Event overview</h2>
                <p class="mt-4 text-slate-600 leading-relaxed">{{ $event->description }}</p>
            </div>

            <div class="rounded-3xl bg-white p-8 shadow-lg ring-1 ring-slate-100">
                <h2 class="text-xl font-semibold">Reservation</h2>
                <form action="{{ route('reserve.event') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $event->id }}">

                    <div>
                        <label for="people" class="text-sm font-semibold text-slate-700">Number of people</label>
                        <input type="number" name="no_of_people" id="people" min="1" max="{{ $event->places_available }}" required
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400"
                            value="{{ old('no_of_people', 1) }}">
                        @error('no_of_people')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date" class="text-sm font-semibold text-slate-700">Booking date</label>
                        <input type="date" name="booking_date" id="date"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400"
                            value="{{ old('booking_date', $event->date_from?->format('Y-m-d')) }}">
                        @error('booking_date')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-500">Total price</span>
                            <span class="text-lg font-semibold text-slate-900">TND <span id="total">{{ number_format($event->price, 2) }}</span></span>
                        </div>
                    </div>

                    <button type="submit" id="btn-book-now" class="w-full rounded-full bg-purple-600 px-5 py-3 text-sm font-semibold text-white hover:bg-purple-700 transition">Book now</button>
                    <a href="{{ route('events.index') }}" class="block w-full text-center rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:border-purple-200 hover:text-purple-700 transition">Back to events</a>
                </form>
            </div>
        </div>
    </section>

    <script>
        const peopleInput = document.getElementById('people');
        const totalSpan = document.getElementById('total');
        peopleInput?.addEventListener('input', function() {
            const people = parseInt(this.value) || 1;
            totalSpan.textContent = (people * {{ $event->price }}).toFixed(2);
        });
    </script>
@endsection
