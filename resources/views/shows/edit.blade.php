@extends('layouts.app')
@section('title')
    Edit Show
@endsection
@section('content')
    <section class="w-full px-0 py-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Edit Show</h1>
                <p class="text-sm text-slate-500">Update show details, schedule, and media.</p>
            </div>
            <a href="{{route('shows.index')}}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-purple-200 hover:text-purple-700">Back</a>
        </div>

        <form action="{{route('shows.update', $show->id)}}" method="POST" enctype="multipart/form-data" class="mt-6 rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-600">SHOW NAME</label>
                    <input type="text" name="name" placeholder="Show name" value="{{old('name', $show->name)}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('name')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">PRICE</label>
                    <input type="text" name="price" placeholder="Price" value="{{old('price', $show->price)}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('price')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">CAPACITY</label>
                    <input type="text" name="capacity" placeholder="Optional" value="{{old('capacity', $show->capacity)}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('capacity')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">SHOW DATE</label>
                    <input type="date" name="show_date" value="{{old('show_date', $show->show_date ? $show->show_date->format('Y-m-d') : '')}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('show_date')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <label class="block text-xs font-semibold text-slate-600">DESCRIPTION</label>
                    <textarea name="description" rows="5" placeholder="Type here..."
                        class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">{{old('description', $show->description)}}</textarea>
                    @error('description')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">SHOW IMAGE</label>
                    <div class="mt-2 flex h-40 items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50">
                        @if($show->image)
                            <img src="{{ asset('storage/'.$show->image) }}" alt="{{ $show->name }}" class="h-32 w-full object-cover rounded-xl" />
                        @else
                            <div class="text-center text-xs text-slate-500">
                                <i class="ri-image-add-line text-2xl"></i>
                                <p class="mt-2">Upload show cover</p>
                            </div>
                        @endif
                    </div>
                    <input type="file" name="image" accept="image/*" class="mt-3 block w-full text-sm" />
                    @error('image')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-end gap-3">
                <a href="{{route('shows.index')}}" class="rounded-full border border-slate-200 px-6 py-2 text-sm font-semibold text-slate-600">Cancel</a>
                <button type="submit" class="rounded-full bg-purple-600 px-6 py-2 text-sm font-semibold text-white hover:bg-purple-700">Update Show</button>
            </div>
        </form>
    </section>
@endsection
