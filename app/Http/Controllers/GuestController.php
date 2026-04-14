<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::withCount('reservations')->get();
        
        return Inertia::render('Guests/Index', [
            'guests' => $guests,
            'meta' => [
                'title' => 'Manage Guests',
                'description' => 'View and manage all hotel guests'
            ]
        ]);
    }

    public function create()
    {
        return Inertia::render('Guests/Create', [
            'meta' => [
                'title' => 'Add Guest',
                'description' => 'Register a new hotel guest profile.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:guests',
            'phone' => 'required',
            'address' => 'nullable',
            'id_card_number' => 'nullable|unique:guests'
        ]);

        Guest::create($validated);
        
        return redirect()->route('guests.index')->with('success', 'Guest added successfully');
    }

    public function edit(Guest $guest)
    {
        return Inertia::render('Guests/Edit', [
            'guest' => $guest,
            'meta' => [
                'title' => 'Edit Guest',
                'description' => 'Update guest profile details.',
            ],
        ]);
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:guests,email,' . $guest->id,
            'phone' => 'required',
            'address' => 'nullable',
            'id_card_number' => 'nullable|unique:guests,id_card_number,' . $guest->id
        ]);

        $guest->update($validated);
        
        return redirect()->route('guests.index')->with('success', 'Guest updated successfully');
    }

    public function destroy(Guest $guest)
    {
        if ($guest->reservations()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete guest with existing reservations');
        }
        
        $guest->delete();
        
        return redirect()->route('guests.index')->with('success', 'Guest deleted successfully');
    }
}
