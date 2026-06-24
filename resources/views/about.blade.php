@extends('header')

@section('content')


<section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-20">
    <div class="container mx-auto px-6 text-center max-w-4xl">
        <h1 class="text-4xl font-extrabold mb-6">
            Simplify Your Events.<br>
            <span class="text-yellow-300">We Handle the Rest.</span>
        </h1>
        <p class="text-lg leading-relaxed opacity-90">
            Our Event Booking System is a powerful and intuitive platform designed to help you
            plan, manage, and execute events effortlessly — from small gatherings to large-scale
            professional events.
        </p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-6 max-w-5xl">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">
            Why Choose Our Platform?
        </h2>
        <p class="text-center text-gray-600 max-w-3xl mx-auto">
            We provide a complete event management solution that combines simplicity, performance,
            and reliability. Everything you need to organize a successful event is available
            in one secure and easy-to-use system.
        </p>
    </div>
</section>

<!-- Features -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 max-w-6xl">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">
            Key Features
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <i class="ri-calendar-event-line text-4xl text-blue-600"></i>
                <h3 class="mt-4 font-semibold text-lg">Event Scheduling</h3>
                <p class="mt-2 text-gray-600">
                    Plan events, set dates, schedules, and reminders with ease.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <i class="ri-group-line text-4xl text-blue-600"></i>
                <h3 class="mt-4 font-semibold text-lg">Guest Management</h3>
                <p class="mt-2 text-gray-600">
                    Manage guest lists, invitations, and RSVP tracking efficiently.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <i class="ri-ticket-line text-4xl text-blue-600"></i>
                <h3 class="mt-4 font-semibold text-lg">Ticketing & Booking</h3>
                <p class="mt-2 text-gray-600">
                    Online ticket booking with secure payment integration.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <i class="ri-building-line text-4xl text-blue-600"></i>
                <h3 class="mt-4 font-semibold text-lg">Venue Management</h3>
                <p class="mt-2 text-gray-600">
                    Organize venues, capacities, and event locations smoothly.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <i class="ri-secure-payment-line text-4xl text-blue-600"></i>
                <h3 class="mt-4 font-semibold text-lg">Secure Payments</h3>
                <p class="mt-2 text-gray-600">
                    Reliable and safe payment processing for all bookings.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md text-center">
                <i class="ri-settings-3-line text-4xl text-blue-600"></i>
                <h3 class="mt-4 font-semibold text-lg">Custom Options</h3>
                <p class="mt-2 text-gray-600">
                    Customize events according to your specific needs.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How it works -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6 max-w-5xl">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-10">
            How It Works
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <div class="text-5xl font-bold text-blue-600">1</div>
                <h3 class="mt-3 font-semibold">Create Your Event</h3>
                <p class="mt-2 text-gray-600">
                    Add event details such as date, location, and description.
                </p>
            </div>

            <div>
                <div class="text-5xl font-bold text-blue-600">2</div>
                <h3 class="mt-3 font-semibold">Manage Bookings</h3>
                <p class="mt-2 text-gray-600">
                    Track registrations, guests, and payments in real time.
                </p>
            </div>

            <div>
                <div class="text-5xl font-bold text-blue-600">3</div>
                <h3 class="mt-3 font-semibold">Enjoy the Event</h3>
                <p class="mt-2 text-gray-600">
                    Focus on the experience while we handle the logistics.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact & Author -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-6 max-w-4xl text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">
            Contact & Developer
        </h2>

        <p class="text-gray-700 mb-4">
            This Event Booking System was designed and developed by
            <span class="font-semibold text-blue-600">Amine Rekhis</span>,
            with a focus on performance, simplicity, and user experience.
        </p>

        <div class="mt-6 space-y-2">
            <p>
                <i class="ri-mail-line text-blue-600"></i>
                <a href="mailto:aminerkhis4@gmail.com" class="text-blue-600 hover:underline">
                    aminerkhis4@gmail.com
                </a>
            </p>
            <p>
                <i class="ri-phone-line text-blue-600"></i>
                <span class="text-blue-600">+216 21 234 306</span>
            </p>
        </div>
    </div>
</section>

@endsection
