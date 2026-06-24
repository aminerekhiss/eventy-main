<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;


class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('order.index', compact('orders'));
    }

    public function store(Request $request, $cartid, $totalprice)
    {
       
        $validated = $request->validate([
            'reservation_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:2000',
            'phone_number' => 'nullable|string|max:50',
        ]);

        
        if (!$request->has('data')) {
            return $this->placeOrder($cartid, $totalprice, 'Cash on Event Day', $validated);
        }
    }

    
    private function placeOrder($cartid, $totalprice, $paymentMethod, $reservation = [])
    {
        $cart = Cart::findOrFail($cartid);
        $order = [
            'user_id' => auth()->id(),
            'package_id' => $cart->package_id,
            'reservation_name' => $reservation['reservation_name'] ?? null,
            'phone_number' => $reservation['phone_number'] ?? null,
            'address' => $reservation['address'] ?? null,
            'no_of_people' => $cart->no_of_people,
            'items' => $cart->items,
            'booking_date' => $cart->booking_date,
            'total_price' => $totalprice,
            'status' => 'Approved',
            'payment_method' => $paymentMethod,
        ];

        Order::create($order);
        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Order placed successfully via ' . $paymentMethod);
    }


    public function status($id, $status)
    {
        $order = Order::find($id);
        $order->status = $status;
        $order->save();
        // Note: status updated without sending email
        return redirect()->back()->with('success', 'Order status updated successfully');
    }

    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->input('status');
        $order->save();

        return response()->json([
            'success' => true,
            'status' => $order->status,
        ]);
    }
}
