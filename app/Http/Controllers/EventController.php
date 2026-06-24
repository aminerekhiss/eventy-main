<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')->orderBy('date_from', 'desc')->get();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::orderBy('priority')->get();
        return view('events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:AR_categories,id',
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'places_available' => 'nullable|integer',
            'location' => 'nullable|string',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'image' => 'nullable|image|max:2048',
        ], [], [
            'category_id' => 'category',
            'name' => 'event title',
            'price' => 'price',
        ]);

        $data = $request->only(['category_id', 'name', 'price', 'description', 'places_available', 'location', 'date_from', 'date_to']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($data);
        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function edit($id)
    {
        $event = Event::find($id);
        $categories = Category::orderBy('priority')->get();
        return view('events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:AR_categories,id',
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'places_available' => 'nullable|integer',
            'location' => 'nullable|string',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'image' => 'nullable|image|max:2048',
        ]);

        $event = Event::find($id);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($data);
        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy($id)
    {
        $event = Event::find($id);
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }
}
