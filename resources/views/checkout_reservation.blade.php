@extends('header')
@section('content')
<div class="max-w-4xl mx-auto px-6 mt-12 grid grid-cols-1 lg:grid-cols-3 gap-10">

    <div class="lg:col-span-2 group relative bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
        <div class="h-32 bg-gradient-to-r from-brand-500 to-brand-400 flex items-center justify-center">
            <h2 class="text-2xl font-bold text-white">{{ $related->name ?? 'Reservation' }}</h2>
        </div>

        <div class="p-6 text-center">
            <p class="text-3xl font-extrabold text-gray-800">{{ $reservation->total_price }} <span class="text-sm font-medium">TND</span></p>

            <div class="flex justify-center items-center gap-2 mt-2 text-gray-600">
                <i class="ri-user-fill"></i>
                <span>For {{ $reservation->no_of_people }} persons</span>
            </div>

            <p class="mt-4 text-gray-600 text-sm leading-relaxed line-clamp-3">{{ $related->description ?? '' }}</p>

            <div class="my-6 border-t"></div>

            <div class="text-left mt-4">
                <p class="mb-2"><strong>Date:</strong> {{ $reservation->booking_date }}</p>
            </div>
        </div>

        <span class="absolute top-4 right-4 bg-white/90 text-red-600 text-xs font-semibold px-3 py-1 rounded-full shadow">Pending</span>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold mb-4">Confirm Reservation</h2>
        <p class="mb-4">Please confirm your reservation. Once confirmed your reservation will be finalized and availability will be updated.</p>

        <form method="POST" action="{{ route('checkout.reservation.finalize', $reservation->id) }}">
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

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                <p class="mt-2 text-gray-700">Cash on Reservation</p>
                <input type="hidden" name="payment_method" value="Cash on Reservation">
            </div>

            <button type="submit" id="btn-confirm-reservation" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-brand-600 text-white font-semibold hover:bg-brand-500 transition" onclick="return confirm('Confirm reservation?')">Confirm Reservation</button>
        </form>
    </div>

</div>
@endsection
