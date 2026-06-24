<?php

namespace App\Http\Controllers;

use App\Models\Show;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function index()
    {
        $shows = Show::orderBy('show_date', 'desc')->get();
        return view('shows.index', compact('shows'));
    }

    public function create()
    {
        return view('shows.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'capacity' => 'nullable|integer',
            'show_date' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('shows', 'public');
            $data['image'] = $path;
        }

        Show::create($data);
        return redirect()->route('shows.index')->with('success', 'Show created successfully.');
    }

    public function edit($id)
    {
        $show = Show::find($id);
        return view('shows.edit', compact('show'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'capacity' => 'nullable|integer',
            'show_date' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ]);

        $show = Show::find($id);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('shows', 'public');
            $data['image'] = $path;
        }

        $show->update($data);
        return redirect()->route('shows.index')->with('success', 'Show updated successfully.');
    }

    public function destroy($id)
    {
        $show = Show::find($id);
        $show->delete();
        return redirect()->route('shows.index')->with('success', 'Show deleted successfully.');
    }
}
