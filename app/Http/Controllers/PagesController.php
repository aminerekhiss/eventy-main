<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Item;
use App\Models\Category;
use App\Models\Package;
use App\Models\Show;
use App\Models\User;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function home(Request $request)
    {
        $banners = Banner::orderBy('priority')->get();
        $packages = Package::paginate(9);
        $shows = Show::where('status', 'Show')->orderBy('show_date', 'asc')->take(6)->get();
        $categories = Category::orderBy('name')->get();

        $search = $request->query('query');
        $weekday = $request->query('weekday');
        $categoryId = $request->query('category');
        $hasFilters = !empty($search) || !empty($weekday) || !empty($categoryId);

        $eventsQuery = \App\Models\Event::where('status', 'Active')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhere('location', 'like', '%' . $search . '%');
                });
            })
            ->when($weekday, function ($query, $weekday) {
                $query->whereRaw('DAYNAME(date_from) = ?', [$weekday]);
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            });

        $events = $eventsQuery->orderBy('date_from', 'asc')
            ->when(!$hasFilters, function ($query) {
                $query->take(6);
            })
            ->get();

        return view('welcome', compact('banners', 'packages', 'shows', 'events', 'categories', 'search', 'weekday', 'categoryId', 'hasFilters'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function viewpackage($id)
    {
        $package = Package::find($id);
        $items = Item::where('status', 'Show')->get();
        return view('viewpackage', compact('package', 'items'));
    }

    public function viewshow($id)
    {
        $show = Show::find($id);
        return view('viewshow', compact('show'));
    }

    public function bookpackage($id)
    {
        $package = Package::find($id);
        $items = Item::where('status', 'Show')->get();
        return view('bookpackage', compact('package', 'items'));
    }

    public function search(Request $request)
    {
       
        $request->validate([
            'query' => 'nullable|string|max:255',
        ]);

        
        $search = $request->query('query');

        
        $packages = Package::select('id', 'name', 'price', 'capacity', 'description')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->paginate(10);

        return view('search', compact('packages'));
    }


   
    public function users()
    {

        $users = User::where('role', 'user')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Delete a user (admin)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // prevent deleting self
        if (auth()->id() == $user->id) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        // prevent deleting admins
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Cannot delete admin user.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully');
    }
    // view oder for user
    public function myorders()
    {
        // Fetch orders with package details
        $orders = auth()->user()->orders()->with('package')->get();
    
        return view('myorders', compact('orders'));
    }
    
}
