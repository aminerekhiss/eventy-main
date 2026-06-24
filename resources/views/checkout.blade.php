@extends('header')
@section('content')
<div class="max-w-4xl mx-auto px-6 mt-12 grid grid-cols-1 lg:grid-cols-3 gap-10">

    {{-- Package Card (left) --}}
    <div class="lg:col-span-2 group relative bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
        <div class="h-32 bg-gradient-to-r from-brand-500 to-brand-400 flex items-center justify-center">
            <h2 class="text-2xl font-bold text-white">{{ $cart->package->name }}</h2>
        </div>

        <div class="p-6 text-center">
            <p class="text-3xl font-extrabold text-gray-800">{{ $cart->package->price }} <span class="text-sm font-medium">TND</span></p>

            <div class="flex justify-center items-center gap-2 mt-2 text-gray-600">
                <i class="ri-user-fill"></i>
                <span>Up to {{ $cart->package->capacity }} persons</span>
            </div>

            <p class="mt-4 text-gray-600 text-sm leading-relaxed line-clamp-3">{{ $cart->package->description }}</p>

            <div class="my-6 border-t"></div>

            <div class="text-left mt-4">
                <p class="mb-2"><strong>Booking Date:</strong> {{ $cart->booking_date }}</p>
                <p class="mb-2"><strong>No. of People:</strong> {{ $cart->no_of_people }}</p>
                <p class="mb-2"><strong>Items:</strong></p>
                <div class="flex flex-wrap gap-2">
                    @foreach($cart->itemsList as $item)
                        <span class="inline-block bg-gray-100 px-3 py-1 rounded text-sm">{{ $item }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <span class="absolute top-4 right-4 bg-white/90 text-red-600 text-xs font-semibold px-3 py-1 rounded-full shadow">Selected</span>
    </div>

    {{-- Order Summary / Checkout Form (right) --}}
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold mb-4">Order Summary</h2>
        <div class="flex justify-between mb-2">
            <span>Total Amount</span>
            <span class="font-bold">TND {{ $totalprice }}</span>
        </div>
        <hr class="my-4">
        <form action="{{ route('order.store', [$cart->id, $totalprice]) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="reservation_name" class="block text-sm font-medium text-gray-700">Reservation Name</label>
                <input type="text" name="reservation_name" id="reservation_name" value="{{ old('reservation_name', auth()->user()->name) }}" class="mt-1 block w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', auth()->user()->phone_number) }}" class="mt-1 block w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea name="address" id="address" class="mt-1 block w-full border rounded p-2" rows="3">{{ old('address') }}</textarea>
            </div>

            <button type="submit" 
                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-brand-600 text-white font-semibold hover:bg-brand-500 transition"
                onclick="return confirm('Are you sure you want to book the venue?')">
                Cash on Event Day
            </button>
        </form>
    </div>

</div>
@endsection
