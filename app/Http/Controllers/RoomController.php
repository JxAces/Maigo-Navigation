<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Building;
use App\Models\Floor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Log;


class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('building', 'floor', 'faculties')->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $buildings = Building::all();
        $floors = Floor::all();
        return view('rooms.create', compact('buildings', 'floors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'floor_id' => 'required|exists:floors,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Room::create([
            'building_id' => $request->building_id,
            'floor_id' => $request->floor_id,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        Log::create([
            'message' => 'User ' . Auth::user()->email . ' created room: ' . $request->name,
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully!');
    }

    public function edit(Room $room)
    {
        $buildings = Building::all();
        $floors = Floor::all();
        return view('rooms.edit', compact('room', 'buildings', 'floors'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'floor_id' => 'required|exists:floors,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $room->update([
            'building_id' => $request->building_id,
            'floor_id' => $request->floor_id,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        Log::create([
            'message' => 'User ' . Auth::user()->email . ' updated room: ' . $room->name,
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        Log::create([
            'message' => 'User ' . Auth::user()->email . ' deleted room: ' . $room->name,
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully!');
    }
}
