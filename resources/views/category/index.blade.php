@extends('layouts.app')
@section('title') Categories @endsection
@section('content')
    <section class="w-full px-0 py-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Categories</h1>
                <p class="text-sm text-slate-500">Organize event categories and display priority.</p>
            </div>
            <a href="{{route('category.create')}}" class="rounded-full bg-purple-600 px-5 py-2 text-sm font-semibold text-white hover:bg-purple-700">Add Category</a>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Order</th>
                            <th class="px-6 py-3 font-semibold">Category Name</th>
                            <th class="px-6 py-3 font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($categories as $category)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 text-slate-700">{{$category->priority}}</td>
                            <td class="px-6 py-3 font-medium text-slate-900">{{$category->name}}</td>
                            <td class="px-6 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{route('category.edit',$category->id)}}" class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">Edit</a>
                                    <a href="{{route('category.destroy',$category->id)}}" class="rounded-full bg-rose-600 px-3 py-1 text-xs font-semibold text-white" onclick="return confirm('Are you sure to Delete?')">Delete</a>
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
