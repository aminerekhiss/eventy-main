<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Notice;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Models\Show;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $totalusers = User::count();
        $totalorders = Order::count();
        $totalitems = Item::count();
        $totalpackages = Package::count();
        $totalshows = Show::count();
        $totalevents = Event::count();

        
        $orderStatusData = Order::select(DB::raw('count(*) as count, status'))
            ->groupBy('status')
            ->get();

        
        $monthlyPackages = Order::select(DB::raw('MONTH(booking_date) as month, count(*) as count'))
            ->groupBy(DB::raw('MONTH(booking_date)'))
            ->get();

        $recentOrders = Order::with(['user', 'package'])->latest()->take(5)->get();
        $totalRevenue = Order::sum('total_price');

        return view('dashboard', compact('totalusers', 'totalorders', 'totalitems', 'totalpackages', 'totalshows', 'totalevents', 'orderStatusData', 'monthlyPackages', 'recentOrders', 'totalRevenue'));
    }
}
