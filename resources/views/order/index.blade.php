@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <section class="w-full px-0 py-8">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-purple-600">Event Planner</p>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">List of registrations</h1>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">S.N.</th>
                            <th class="px-6 py-3 font-semibold">User</th>
                            <th class="px-6 py-3 font-semibold">Package</th>
                            <th class="px-6 py-3 font-semibold">Reservation</th>
                            <th class="px-6 py-3 font-semibold">Phone</th>
                            <th class="px-6 py-3 font-semibold">Address</th>
                            <th class="px-6 py-3 font-semibold">Total</th>
                            <th class="px-6 py-3 font-semibold">Payment</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                            <th class="px-6 py-3 font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-3 font-medium text-slate-900">{{ $order->user?->name ?? 'N/A' }}</td>
                                <td class="px-6 py-3 text-slate-700">{{ $order->package?->name ?? 'N/A' }}</td>
                                <td class="px-6 py-3 text-slate-700">{{ $order->reservation_name ?? '—' }}</td>
                                <td class="px-6 py-3 text-slate-700">{{ $order->phone_number ?? '—' }}</td>
                                <td class="px-6 py-3 text-slate-600">{!! $order->address ? nl2br(e($order->address)) : '—' !!}</td>
                                <td class="px-6 py-3 text-slate-700">TND {{ number_format($order->total_price, 2) }}</td>
                                <td class="px-6 py-3 text-slate-700">{{ $order->payment_method }}</td>
                                <td class="px-6 py-3">
                                    <span id="order-status-{{ $order->id }}" class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $order->status }}</span>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <button data-id="{{ $order->id }}" data-status="Pending" class="order-status-btn rounded-full bg-amber-500 px-3 py-1 text-xs font-semibold text-white hover:bg-amber-600">Pending</button>
                                        <button data-id="{{ $order->id }}" data-status="Confirmed" class="order-status-btn rounded-full bg-purple-600 px-3 py-1 text-xs font-semibold text-white hover:bg-purple-700">Confirmed</button>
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
