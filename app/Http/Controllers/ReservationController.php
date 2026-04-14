<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['room', 'guest'])->latest()->get();
        
        return Inertia::render('Reservations/Index', [
            'reservations' => $reservations,
            'meta' => [
                'title' => 'Manage Reservations',
                'description' => 'View and manage all hotel reservations'
            ]
        ]);
    }

    public function create()
    {
        $rooms = Room::where('status', 'available')->get();
        $guests = Guest::all();
        
        return Inertia::render('Reservations/Create', [
            'rooms' => $rooms,
            'guests' => $guests,
            'meta' => [
                'title' => 'Create Reservation',
                'description' => 'Book a room and assign it to a guest.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'guest_id' => 'required|exists:guests,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable',
            'status' => 'nullable|in:pending,confirmed,checked_in,checked_out,cancelled',
        ]);

        $room = Room::find($validated['room_id']);
        
        // Check availability
        if (!$room->isAvailable($validated['check_in_date'], $validated['check_out_date'])) {
            return back()->withErrors(['room_id' => 'Room is not available for selected dates']);
        }

        $checkIn = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $nights * $room->price_per_night;

        $validated['total_price'] = $totalPrice;
        $validated['status'] = $validated['status'] ?? 'confirmed';

        Reservation::create($validated);
        
        if (in_array($validated['status'], ['confirmed', 'checked_in'], true)) {
            $room->update(['status' => 'booked']);
        }
        
        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully');
    }

    public function edit(Reservation $reservation)
    {
        $rooms = Room::where('status', 'available')
            ->orWhere('id', $reservation->room_id)
            ->get();

        return Inertia::render('Reservations/Edit', [
            'reservation' => $reservation->load(['room', 'guest']),
            'rooms' => $rooms,
            'guests' => Guest::all(),
            'meta' => [
                'title' => 'Edit Reservation',
                'description' => 'Update booking dates, guest assignment, and reservation details.',
            ],
        ]);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'guest_id' => 'required|exists:guests,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        $roomIsChanging = (int) $reservation->room_id !== (int) $room->id;
        $datesAreChanging = $reservation->check_in_date->toDateString() !== $validated['check_in_date']
            || $reservation->check_out_date->toDateString() !== $validated['check_out_date'];

        if (($roomIsChanging || $datesAreChanging) && ! $room->isAvailable($validated['check_in_date'], $validated['check_out_date'], $reservation->id)) {
            return back()->withErrors(['room_id' => 'Room is not available for selected dates']);
        }

        $checkIn = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);
        $validated['total_price'] = $checkIn->diffInDays($checkOut) * $room->price_per_night;

        $previousRoom = $reservation->room;
        $reservation->update($validated);

        if ($roomIsChanging && $previousRoom) {
            $previousRoom->update(['status' => 'available']);
        }

        if (in_array($reservation->status, ['confirmed', 'checked_in'], true)) {
            $room->update(['status' => 'booked']);
        } elseif ($room->reservations()->whereIn('status', ['confirmed', 'checked_in'])->doesntExist()) {
            $room->update(['status' => 'available']);
        }

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully');
    }

    public function destroy(Reservation $reservation)
    {
        $room = $reservation->room;
        $reservation->delete();

        if ($room && $room->reservations()->whereIn('status', ['confirmed', 'checked_in'])->doesntExist()) {
            $room->update(['status' => 'available']);
        }

        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled'
        ]);

        $oldStatus = $reservation->status;
        $reservation->update(['status' => $request->status]);

        // Update room status based on reservation status
        if ($request->status === 'checked_in') {
            $reservation->room->update(['status' => 'booked']);
        } elseif ($request->status === 'checked_out' || $request->status === 'cancelled') {
            $reservation->room->update(['status' => 'available']);
        }

        return redirect()->back()->with('success', 'Reservation status updated');
    }

    public function checkIn(Reservation $reservation)
    {
        if ($reservation->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Cannot check in: Reservation not confirmed');
        }

        $reservation->update(['status' => 'checked_in']);
        $reservation->room->update(['status' => 'booked']);
        
        return redirect()->back()->with('success', 'Guest checked in successfully');
    }

    public function checkOut(Reservation $reservation)
    {
        if ($reservation->status !== 'checked_in') {
            return redirect()->back()->with('error', 'Cannot check out: Guest not checked in');
        }

        $reservation->update(['status' => 'checked_out']);
        $reservation->room->update(['status' => 'available']);
        
        return redirect()->back()->with('success', 'Guest checked out successfully');
    }
}
