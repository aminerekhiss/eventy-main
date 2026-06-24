@extends('layouts.app')

@section('title', 'Shows')

@section('content')
<section class="w-full px-0 py-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Shows</h1>
            <p class="text-sm text-slate-500">Manage show listings, pricing, and capacity.</p>
        </div>
        <a href="{{ route('shows.create') }}" class="rounded-full bg-purple-600 px-5 py-2 text-sm font-semibold text-white hover:bg-purple-700">Add Show</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Show Name</th>
                        <th class="px-6 py-3 font-semibold">Description</th>
                        <th class="px-6 py-3 font-semibold">Price</th>
                        <th class="px-6 py-3 font-semibold">Capacity</th>
                        <th class="px-6 py-3 font-semibold">Date</th>
                        <th class="px-6 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($shows as $show)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                @if($show->image)
                                    <img src="{{ asset('storage/'.$show->image) }}" alt="{{ $show->name }}" class="w-16 h-10 object-cover rounded-lg" />
                                @endif
                                <a href="{{ route('viewshow', $show->id) }}" class="font-medium text-slate-900 hover:text-purple-700">{{ $show->name }}</a>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-slate-600 truncate max-w-xs" title="{{ $show->description }}">{{ Str::limit($show->description, 50) }}</td>
                        <td class="px-6 py-3 text-slate-700">TND {{ number_format($show->price, 2) }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $show->capacity ?? '-' }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $show->show_date ? $show->show_date->format('Y-m-d') : '-' }}</td>
                        <td class="px-6 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('shows.edit', $show->id) }}" class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">Edit</a>
                                <a href="{{ route('shows.destroy', $show->id) }}" onclick="return confirm('Are you sure to delete?')" class="rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold text-white">Delete</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
