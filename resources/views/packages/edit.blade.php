@extends('layouts.app')
@section('title')
    Edit Package
@endsection
@section('content')
    <section class="w-full px-0 py-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Edit Package</h1>
                <p class="text-sm text-slate-500">Update pricing and package details.</p>
            </div>
            <a href="{{route('packages.index')}}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-purple-200 hover:text-purple-700">Back</a>
        </div>

        <form action="{{route('packages.update',$package->id)}}" method="POST" class="mt-6 rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-600">PACKAGE NAME</label>
                    <input type="text" name="name" placeholder="Package name" value="{{$package->name}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('name')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">PRICE</label>
                    <input type="text" name="price" placeholder="Price" value="{{$package->price}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('price')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">CAPACITY</label>
                    <input type="text" name="capacity" placeholder="No of persons" value="{{$package->capacity}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('capacity')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-8">
                <label class="block text-xs font-semibold text-slate-600">DESCRIPTION</label>
                <textarea name="description" rows="4" placeholder="Package details"
                    class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">{{$package->description}}</textarea>
                @error('description')
                    <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                @enderror
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-end gap-3">
                <a href="{{route('packages.index')}}" class="rounded-full border border-slate-200 px-6 py-2 text-sm font-semibold text-slate-600">Cancel</a>
                <button type="submit" class="rounded-full bg-purple-600 px-6 py-2 text-sm font-semibold text-white hover:bg-purple-700">Update Package</button>
            </div>
        </form>
    </section>
@endsection
