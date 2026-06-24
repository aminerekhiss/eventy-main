@extends('layouts.app')
@section('title')
    Create Item
@endsection
@section('content')
    <section class="w-full px-0 py-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Create Item</h1>
                <p class="text-sm text-slate-500">Add a new item and set its visibility.</p>
            </div>
            <a href="{{route('items.index')}}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:border-purple-200 hover:text-purple-700">Back</a>
        </div>

        <form action="{{route('items.store')}}" method="POST" class="mt-6 rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-600">ITEM NAME</label>
                    <input type="text" name="name" placeholder="Item name" value="{{old('name')}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('name')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">RATE</label>
                    <input type="text" name="rate" placeholder="Enter rate" value="{{old('rate')}}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-purple-400 focus:ring-purple-400">
                    @error('rate')
                        <span class="mt-1 block text-xs text-red-600">{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600">STATUS</label>
                    <select name="status" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-600 focus:border-purple-400 focus:ring-purple-400">
                        <option value="Show">Show</option>
                        <option value="Hide">Hide</option>
                    </select>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-end gap-3">
                <a href="{{route('items.index')}}" class="rounded-full border border-slate-200 px-6 py-2 text-sm font-semibold text-slate-600">Cancel</a>
                <button type="submit" class="rounded-full bg-purple-600 px-6 py-2 text-sm font-semibold text-white hover:bg-purple-700">Add Item</button>
            </div>
        </form>
    </section>
@endsection
