@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <section class="w-full px-0 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-2">
                <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
                <p class="text-sm text-slate-500">Monitor key metrics and manage your event operations efficiently.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('events.create') }}" class="rounded-full bg-indigo-600 px-4 py-2 font-semibold text-white">Create Event</a>
                <a href="{{ route('shows.create') }}" class="rounded-full bg-purple-600 px-4 py-2 font-semibold text-white">Create Show</a>
                <a href="{{ route('packages.create') }}" class="rounded-full border border-slate-200 px-4 py-2 font-semibold text-slate-600">New Package</a>
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('users.index') }}" class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Users</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalusers }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <i class="ri-user-3-line text-2xl"></i>
                    </span>
                </div>
                <p class="mt-4 text-xs font-semibold text-blue-600">Manage users</p>
            </a>

            <a href="{{ route('orders.index') }}" class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Orders</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalorders }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <i class="ri-shopping-cart-line text-2xl"></i>
                    </span>
                </div>
                <p class="mt-4 text-xs font-semibold text-amber-600">View all orders</p>
            </a>

            <div class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Revenue</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">TND {{ number_format($totalRevenue, 2) }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="ri-funds-line text-2xl"></i>
                    </span>
                </div>
                <p class="mt-4 text-xs font-semibold text-emerald-600">Revenue overview</p>
            </div>

            <a href="{{ route('items.index') }}" class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Available Items</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalitems }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                        <i class="ri-box-line text-2xl"></i>
                    </span>
                </div>
                <p class="mt-4 text-xs font-semibold text-rose-600">Manage inventory</p>
            </a>

            <a href="{{ route('packages.index') }}" class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Packages</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalpackages }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="ri-archive-line text-2xl"></i>
                    </span>
                </div>
                <p class="mt-4 text-xs font-semibold text-emerald-600">Configure packages</p>
            </a>

            <div class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Shows</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalshows }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <i class="ri-calendar-event-line text-2xl"></i>
                    </span>
                </div>
                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                    <a href="{{ route('shows.create') }}" class="rounded-full bg-purple-600 px-3 py-1 font-semibold text-white">Create New</a>
                    <a href="{{ route('shows.index') }}" class="rounded-full border border-slate-200 px-3 py-1 font-semibold text-slate-600">View All</a>
                </div>
            </div>

            <div class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100 hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Events</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalevents }}</p>
                    </div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <i class="ri-map-pin-line text-2xl"></i>
                    </span>
                </div>
                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                    <a href="{{ route('events.create') }}" class="rounded-full bg-indigo-600 px-3 py-1 font-semibold text-white">Create New</a>
                    <a href="{{ route('events.index') }}" class="rounded-full border border-slate-200 px-3 py-1 font-semibold text-slate-600">View All</a>
                </div>
            </div>
        </div>

        <div class="mt-8 grid gap-4 lg:grid-cols-3">
            <div class="rounded-3xl bg-gradient-to-r from-slate-900 to-slate-800 p-8 text-white">
                <div class="flex flex-col gap-2">
                    <h3 class="text-xl font-semibold">Welcome to Event Planner Admin</h3>
                    <p class="text-sm text-white/70">Create, edit, and manage events with a premium, streamlined workflow.</p>
                </div>
                <div class="mt-6 flex flex-wrap gap-2 text-xs">
                    <a href="{{ route('orders.index') }}" class="rounded-full bg-white/10 px-3 py-1 font-semibold text-white">Review Orders</a>
                    <a href="{{ route('category.index') }}" class="rounded-full bg-white/10 px-3 py-1 font-semibold text-white">Manage Categories</a>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Order Status</h3>
                    <span class="text-xs text-slate-400">Breakdown</span>
                </div>
                <div class="mt-4 space-y-3">
                    @php $ordersTotal = max(1, $totalorders); @endphp
                    @forelse($orderStatusData as $status)
                        @php $percent = round(($status->count / $ordersTotal) * 100); @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-700">{{ $status->status }}</span>
                                <span class="text-slate-500">{{ $status->count }} ({{ $percent }}%)</span>
                            </div>
                            <div class="mt-2 h-2 w-full rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-purple-600" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No orders yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Monthly Bookings</h3>
                    <span class="text-xs text-slate-400">This year</span>
                </div>
                <div class="mt-4 space-y-3">
                    @forelse($monthlyPackages as $row)
                        <div class="flex items-center justify-between text-xs text-slate-600">
                            <span class="font-semibold">{{ \Carbon\Carbon::createFromDate(null, $row->month, 1)->format('M') }}</span>
                            <span>{{ $row->count }} orders</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No bookings recorded.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="mt-8 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-semibold text-slate-900">Recent Orders</h3>
                <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-purple-600 hover:text-purple-700">View all</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs text-slate-400">
                        <tr>
                            <th class="py-2">Customer</th>
                            <th class="py-2">Package</th>
                            <th class="py-2">Total</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="py-3 text-slate-700">{{ $order->user?->name ?? 'N/A' }}</td>
                                <td class="py-3 text-slate-600">{{ $order->package?->name ?? 'N/A' }}</td>
                                <td class="py-3 text-slate-600">TND {{ number_format($order->total_price, 2) }}</td>
                                <td class="py-3">
                                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $order->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-xs text-slate-500">No recent orders.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
