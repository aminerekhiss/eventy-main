@extends('layouts.app')
@section('title')
    Edit Event
@endsection
@section('content')
    <section class="w-full px-0 py-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Edit Event</h1>
                <p class="text-sm text-slate-500">Update event details and refresh media.</p>
            </div>
            <a href="{{route('events.index')}}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-purple-200 hover:text-purple-700">Back to events</a>
        </div>

        <form action="{{route('events.update', $event->id)}}" method="POST" enctype="multipart/form-data" class="mt-6 rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
            @csrf

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-600">EVENT TITLE</label>
                    <input type="text" name="name" placeholder="Event title" value="{{old('name', $event->name)}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('name')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600">CATEGORY</label>
                    <select name="category_id" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-600 focus:border-purple-400 focus:ring-purple-400">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600">START DATE</label>
                    <input type="date" name="date_from" value="{{old('date_from', $event->date_from ? $event->date_from->format('Y-m-d') : '')}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('date_from')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600">END DATE</label>
                    <input type="date" name="date_to" value="{{old('date_to', $event->date_to ? $event->date_to->format('Y-m-d') : '')}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('date_to')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600">LOCATION</label>
                    <input type="text" name="location" placeholder="Event location" value="{{old('location', $event->location)}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('location')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600">PLACES AVAILABLE</label>
                    <input type="text" name="places_available" placeholder="Capacity" value="{{old('places_available', $event->places_available)}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('places_available')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600">PRICE</label>
                    <input type="text" name="price" placeholder="Pricing" value="{{old('price', $event->price)}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('price')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-10">
                <h2 class="text-lg font-semibold text-slate-900">Event Description</h2>
                <div class="mt-4 grid gap-6 md:grid-cols-[1.1fr_0.9fr]">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600">EVENT DESCRIPTION</label>
                        <textarea name="description" rows="5" placeholder="Type here..."
                            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">{{old('description', $event->description)}}</textarea>
                        @error('description')
                            <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600">EVENT IMAGE</label>
                        <div class="mt-2 flex h-40 items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50">
                            @if($event->image)
                                <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->name }}" class="h-32 w-full object-cover rounded-xl" />
                            @else
                                <div class="text-center text-xs text-slate-500">
                                    <i class="ri-image-add-line text-2xl"></i>
                                    <p class="mt-2">Upload event cover</p>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="image" accept="image/*" class="mt-3 block w-full text-sm" />
                        @error('image')
                            <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-end gap-3">
                <a href="{{route('events.index')}}" class="rounded-full border border-slate-200 px-6 py-2 text-sm font-semibold text-slate-600">Cancel</a>
                <button type="submit" class="rounded-full bg-purple-600 px-6 py-2 text-sm font-semibold text-white hover:bg-purple-700">Update event</button>
            </div>
        </form>
    </section>
@endsection
