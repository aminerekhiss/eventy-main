@extends('layouts.app')

@section('title', 'Events')

@section('content')
<section class="w-full px-0 py-8">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold text-purple-600">Event Planner</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">List of Events</h1>
        </div>
        <a href="{{ route('events.create') }}" class="rounded-full bg-purple-600 px-5 py-2 text-sm font-semibold text-white hover:bg-purple-700">Create event</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Event name</th>
                        <th class="px-6 py-3 font-semibold">Start date</th>
                        <th class="px-6 py-3 font-semibold">End date</th>
                        <th class="px-6 py-3 font-semibold">Pricing</th>
                        <th class="px-6 py-3 font-semibold">Capacity</th>
                        <th class="px-6 py-3 font-semibold">Place</th>
                        <th class="px-6 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($events as $event)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                @if($event->image)
                                    <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->name }}" class="h-10 w-14 rounded-lg object-cover" />
                                @endif
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $event->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $event->category ? $event->category->name : 'Uncategorized' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-slate-700">{{ $event->date_from ? $event->date_from->format('M d, Y') : '-' }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $event->date_to ? $event->date_to->format('M d, Y') : '-' }}</td>
                        <td class="px-6 py-3 text-slate-700">TND {{ number_format($event->price, 2) }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $event->places_available ?? '-' }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $event->location ?? '-' }}</td>
                        <td class="px-6 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('events.edit', $event->id) }}" class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">Edit</a>
                                <a href="{{ route('events.destroy', $event->id) }}" onclick="return confirm('Are you sure to delete?')" class="rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold text-white">Delete</a>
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
