<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withCount(['reservations as active_reservations' => function($query) {
            $query->whereIn('status', ['confirmed', 'checked_in']);
        }])->get();
        
        return Inertia::render('Rooms/Index', [
            'rooms' => $rooms,
            'meta' => [
                'title' => 'Manage Rooms',
                'description' => 'View and manage all hotel rooms'
            ]
        ]);
    }

    public function create()
    {
        return Inertia::render('Rooms/Create', [
            'meta' => [
                'title' => 'Add New Room',
                'description' => 'Create a new room record for the hotel inventory.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|unique:rooms',
            'room_type' => 'required',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable',
            'status' => 'required|in:available,booked,maintenance'
        ]);

        Room::create($validated);
        
        return redirect()->route('rooms.index')->with('success', 'Room created successfully');
    }

    public function edit(Room $room)
    {
        return Inertia::render('Rooms/Edit', [
            'room' => $room,
            'meta' => [
                'title' => 'Edit Room',
                'description' => 'Update room information and operational status.',
            ],
        ]);
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number' => 'required|unique:rooms,room_number,' . $room->id,
            'room_type' => 'required',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable',
            'status' => 'required|in:available,booked,maintenance'
        ]);

        $room->update($validated);
        
        return redirect()->route('rooms.index')->with('success', 'Room updated successfully');
    }

    public function destroy(Room $room)
    {
        if ($room->reservations()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete a room with reservation history.');
        }

        $room->delete();
        
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully');
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        $availableRooms = Room::where('status', 'available')
            ->get()
            ->filter(function($room) use ($request) {
                return $room->isAvailable($request->check_in, $request->check_out);
            });

        return response()->json([
            'available_rooms' => $availableRooms->values()
        ]);
    }
}
