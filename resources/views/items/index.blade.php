@extends('layouts.app')

@section('title', 'Items')

@section('content')
<section class="w-full px-0 py-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Items</h1>
            <p class="text-sm text-slate-500">Manage inventory items and visibility.</p>
        </div>
        <a href="{{ route('items.create') }}" class="rounded-full bg-purple-600 px-5 py-2 text-sm font-semibold text-white hover:bg-purple-700">Add Item</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Name</th>
                        <th class="px-6 py-3 font-semibold">Rate</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                        <th class="px-6 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($items as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-medium text-slate-900">{{ $item->name }}</td>
                        <td class="px-6 py-3 text-slate-700">TND {{ number_format($item->rate, 2) }}</td>
                        <td class="px-6 py-3">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->status === 'Show' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('items.edit', $item->id) }}" class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">Edit</a>
                                <a href="{{ route('items.destroy', $item->id) }}" class="rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold text-white" onclick="return confirm('Are you sure to Delete?')">Delete</a>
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
