<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GardenReservation;

class GardenReservationController extends Controller
{
    public function index()
    {
        $page_title = __('Garden Reservations');
        $reservations = GardenReservation::with('garden','user')->orderBy('id','desc')->paginate(25);
        return view('admin.sections.garden.reservations.index', compact('reservations','page_title'));
    }

    public function show($id)
    {
        $reservation = GardenReservation::with('garden','categories','user')->findOrFail($id);
        $page_title = __('Reservation #') . $reservation->id;
        return view('admin.sections.garden.reservations.show', compact('reservation','page_title'));
    }

    public function statusUpdate(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'target' => 'required|integer|exists:garden_reservations,id',
            'status' => 'required|string|in:pending,confirmed,cancelled',
        ]);

        $reservation = GardenReservation::find($request->input('target'));
        if (!$reservation) {
            return back()->with(['error' => [__('Reservation not found')]]);
        }

        $reservation->status = $request->input('status');
        try {
            $reservation->save();
        } catch (\Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Reservation status updated successfully!')]]);
    }
}
