<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Show;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ReservationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function bookEvent($id)
    {
        $event = Event::findOrFail($id);
        return view('bookevent', compact('event'));
    }

    
    public function storeEvent(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:AR_events,id',
            'no_of_people' => 'required|integer|min:1',
            'booking_date' => 'nullable|date',
        ]);

        $event = Event::findOrFail($request->event_id);

        if ($request->no_of_people > $event->places_available) {
            return back()->withErrors(['no_of_people' => 'Not enough places available'])->withInput();
        }

        $total = $event->price * $request->no_of_people;

        try {
            $reservation = Reservation::create([
                'user_id' => auth()->id(),
                'event_id' => $event->id,
                'no_of_people' => $request->no_of_people,
                'booking_date' => $request->booking_date ?? $event->date_from,
                'total_price' => $total,
                'status' => 'Pending',
            ]);
        } catch (\Throwable $e) {
            Log::error('Reservation storeEvent error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Could not create reservation: ' . $e->getMessage());
        }

        return redirect()->route('checkout.reservation', $reservation->id)->with('success', 'Reservation added to checkout');
    }

    
    public function bookShow($id)
    {
        $show = Show::findOrFail($id);
        return view('bookshow', compact('show'));
    }

    
    public function storeShow(Request $request)
    {
        $request->validate([
            'show_id' => 'required|exists:AR_shows,id',
            'no_of_people' => 'required|integer|min:1',
            'booking_date' => 'nullable|date',
        ]);

        $show = Show::findOrFail($request->show_id);

        if ($request->no_of_people > $show->capacity) {
            return back()->withErrors(['no_of_people' => 'Not enough seats available'])->withInput();
        }

        $total = $show->price * $request->no_of_people;

        try {
            $reservation = Reservation::create([
                'user_id' => auth()->id(),
                'show_id' => $show->id,
                'no_of_people' => $request->no_of_people,
                'booking_date' => $request->booking_date ?? $show->show_date,
                'total_price' => $total,
                'status' => 'Pending',
            ]);
        } catch (\Throwable $e) {
            Log::error('Reservation storeShow error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Could not create reservation: ' . $e->getMessage());
        }

        return redirect()->route('checkout.reservation', $reservation->id)->with('success', 'Reservation added to checkout');
    }

    
    public function checkoutReservation($id)
    {
        $reservation = Reservation::findOrFail($id);
        // only allow owner
        if ($reservation->user_id !== auth()->id()) {
            abort(403);
        }

        $related = null;
        if ($reservation->event_id) {
            $related = Event::find($reservation->event_id);
        } elseif ($reservation->show_id) {
            $related = Show::find($reservation->show_id);
        }

        return view('checkout_reservation', compact('reservation', 'related'));
    }

    
    public function finalizeReservation(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        if ($reservation->user_id !== auth()->id()) {
            abort(403);
        }
        $request->validate([
            'reservation_name' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:2000',
        ]);

        try {
            DB::transaction(function () use ($reservation, $request) {
                if ($reservation->event_id) {
                    $event = Event::findOrFail($reservation->event_id);
                    if ($reservation->no_of_people > $event->places_available) {
                        throw new \Exception('Not enough places available');
                    }
                    $event->places_available = max(0, $event->places_available - $reservation->no_of_people);
                    $event->save();
                }

                if ($reservation->show_id) {
                    $show = Show::findOrFail($reservation->show_id);
                    if ($reservation->no_of_people > $show->capacity) {
                        throw new \Exception('Not enough seats available');
                    }
                    $show->capacity = max(0, $show->capacity - $reservation->no_of_people);
                    $show->save();
                }
                $orderData = [
                    'user_id' => $reservation->user_id,
                    'no_of_people' => $reservation->no_of_people,
                    'items' => '',
                    'booking_date' => $reservation->booking_date,
                    'total_price' => $reservation->total_price,
                    'status' => 'Approved',
                    'reservation_name' => $request->input('reservation_name'),
                    'phone_number' => $request->input('phone_number'),
                    'address' => $request->input('address'),
                ];

               
                if (Schema::hasColumn('AR_orders', 'package_id')) {
                    $orderData['package_id'] = null;
                }
                if (Schema::hasColumn('AR_orders', 'event_id') && $reservation->event_id) {
                    $orderData['event_id'] = $reservation->event_id;
                }
                if (Schema::hasColumn('AR_orders', 'show_id') && $reservation->show_id) {
                    $orderData['show_id'] = $reservation->show_id;
                }

                if (Schema::hasColumn('AR_orders', 'payment_method')) {
                    // enforce cash-on-reservation regardless of submitted value
                    $orderData['payment_method'] = 'Cash on Reservation';
                }

                \App\Models\Order::create($orderData);

                $reservation->status = 'Approved';
                $reservation->save();
               
            });
        } catch (\Throwable $e) {
            Log::error('Reservation finalize error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Could not finalize reservation: ' . $e->getMessage());
        }

        return redirect()->route('myorders')->with('success', 'Reservation confirmed and saved to your orders');
    }
}