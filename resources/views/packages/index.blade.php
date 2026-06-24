@extends('layouts.app')

@section('title', 'Packages')

@section('content')
<section class="w-full px-0 py-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Packages</h1>
            <p class="text-sm text-slate-500">Manage package pricing and capacity tiers.</p>
        </div>
        <a href="{{ route('packages.create') }}" class="rounded-full bg-purple-600 px-5 py-2 text-sm font-semibold text-white hover:bg-purple-700">Add Package</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Package Name</th>
                        <th class="px-6 py-3 font-semibold">Description</th>
                        <th class="px-6 py-3 font-semibold">Price</th>
                        <th class="px-6 py-3 font-semibold">Capacity</th>
                        <th class="px-6 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($packages as $package)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-medium text-slate-900">{{ $package->name }}</td>
                        <td class="px-6 py-3 text-slate-600 truncate max-w-xs" title="{{ $package->description }}">{{ Str::limit($package->description, 50) }}</td>
                        <td class="px-6 py-3 text-slate-700">TND {{ number_format($package->price, 2) }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $package->capacity }} people</td>
                        <td class="px-6 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('packages.edit', $package->id) }}" class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">Edit</a>
                                <a href="{{ route('packages.destroy', $package->id) }}" onclick="return confirm('Are you sure to delete?')" class="rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold text-white">Delete</a>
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
