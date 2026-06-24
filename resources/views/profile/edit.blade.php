@extends('header')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded shadow mt-10">
    <h1 class="text-2xl font-semibold mb-6">Manage Profile</h1>

    @if(session('success'))
        <div class="mb-4 text-brand-600">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-white p-6 rounded shadow-sm">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="space-y-6">
            <div class="bg-white p-6 rounded shadow-sm">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-white p-6 rounded shadow-sm">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection
