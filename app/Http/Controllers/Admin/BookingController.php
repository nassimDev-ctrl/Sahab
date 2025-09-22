<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MyFatoorahController;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookingsmut = Booking::all();
        if (!auth('admin')->user()->hasPermissionTo('booking_list'))
            abort(403);
        $bookings = Booking::orderBy('created_at', 'desc')->get();
        return view('admin.booking.list', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        return view('admin.booking.view', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateStatus(Request $request, Booking $bookings)
    {
        $status = $request->query('status');

        if ($status == 'canceled') {
            $myFatoorahController = new MyFatoorahController();
            $response = $myFatoorahController->refundBooking($bookings->id);

            if ($response->getData()->status == 400) {
                Log::debug($response);
                return back()->with('message', 'Booking not found');
            }
        }
        $bookings->status = $status;
        $bookings->save();

        return back()->with('message', 'status updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
