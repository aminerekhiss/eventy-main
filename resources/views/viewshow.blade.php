@extends('header')
@section('content')
    <div class="container mx-auto px-6 py-5">
        <h2 class="text-center font-extrabold text-4xl text-gray-800 mb-8">Show Details</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <div class="lg:col-span-2 bg-white p-8 rounded-lg shadow-lg">
                @if($show->image)
                    <img src="{{ asset('storage/'.$show->image) }}" alt="{{ $show->name }}" class="w-full h-64 object-cover rounded mb-6">
                @endif

                <h1 class="text-3xl font-semibold text-gray-800 mb-4">{{ $show->name }}</h1>
                <p class="text-xl font-bold text-blue-600 mb-4">TND. {{ $show->price }}</p>
                <p class="text-gray-600 mb-2">Date: <span class="font-semibold">{{ $show->show_date ? $show->show_date->format('Y-m-d') : '-' }}</span></p>
                <p class="text-gray-600 mb-6">Capacity: <span class="font-semibold">{{ $show->capacity ?? 'N/A' }}</span></p>
                <p class="text-gray-700 text-lg mb-6">{{ $show->description }}</p>

                <div class="mt-6">
                    <a href="{{ route('bookshow', $show->id) }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-700 transition disabled:opacity-50"
                       @if(($show->capacity ?? 0) <= 0) aria-disabled="true" onclick="return false;" @endif>
                        Reserve Show
                    </a>
                </div>
            </div>

            
            <div class="bg-white p-6 rounded-lg shadow-lg mt-8 lg:mt-0">
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Info</h3>
                <ul class="space-y-3 text-gray-600">
                    <li><strong>Status:</strong> {{ $show->status ?? 'N/A' }}</li>
                    <li><strong>Venue:</strong> {{ $show->location ?? 'TBD' }}</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
