@extends('header')
@section('content')
    <div class="grid grid-cols-4 gap-10 mt-5 px-24">
        <div class="border-r">
            <h1 class="text-2xl font-semibold">{{ $show->name }}</h1>
            <p class="text-gray-700 text-xl font-bold">TND. {{ $show->price }}</p>
            <p class="text-gray-700">Capacity: {{ $show->capacity }}</p>
            <p class="text-justify mt-5">{{ $show->description }}</p>
        </div>
        <div class="col-span-3">
            <form action="{{ route('reserve.show') }}" method="POST" class="grid grid-cols-3">
                @csrf
                <input type="hidden" name="show_id" value="{{ $show->id }}">
                <div class="col-span-2 p-4">
                    <h2 class="text-2xl font-semibold">Reservation</h2>
                    <div class="p-2 m-2">
                        <label for="people" class="ml-2">No of People</label>
                        <input type="number" name="no_of_people" id="people" class="w-52 block border rounded p-1 ml-2" min="1" max="{{ $show->capacity }}" value="{{ old('no_of_people', 1) }}">
                        @error('no_of_people')
                        <p class="text-red-500 ml-2 text-xs">{{ $message }}</p>
                        @enderror

                        <label for="date" class="ml-2">For Date</label>
                        <input type="date" name="booking_date" id="date" class="w-52 block border rounded p-1 ml-2" value="{{ old('booking_date', $show->show_date?->format('Y-m-d')) }}">
                        @error('booking_date')
                        <p class="text-red-500 ml-2 text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex flex-col justify-center border-l p-4">
                    <h2 class="text-2xl font-semibold pl-1 ml-2">Checkout</h2>
                    <p class="mt-4 pl-2">Total price: <strong>TND <span id="total">{{ $show->price }}</span></strong></p>
                    <button type="submit" class="bg-blue-600 w-52 text-white px-4 py-2 rounded-lg mt-5 ml-5">Book Now</button>
                    <a href="{{ route('shows.index') }}" class="bg-red-600 w-52 text-center text-white px-4 py-2 rounded-lg mt-5 ml-5">Exit</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const peopleInput = document.getElementById('people');
        const totalSpan = document.getElementById('total');
        peopleInput?.addEventListener('input', function() {
            const people = parseInt(this.value) || 1;
            totalSpan.textContent = (people * {{ $show->price }}).toFixed(2);
        });
    </script>
@endsection
