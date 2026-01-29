<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Log;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::with('room')->get();
        return view('faculties.index', compact('faculties'));
    }

    public function create()
    {
        $rooms = Room::all();
        return view('faculties.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'name' => 'required|string|max:255',
        ]);

        Faculty::create($request->all());

        Log::create([
            'message' => 'User ' . Auth::user()->email . ' created faculty: ' . $request->name,
        ]);

        return redirect()->route('faculties.index')->with('success', 'Faculty created.');
    }

    public function edit(Faculty $faculty)
    {
        $rooms = Room::all();
        return view('faculties.edit', compact('faculty', 'rooms'));
    }

    public function update(Request $request, Faculty $faculty)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'name' => 'required|string|max:255',
        ]);

        $faculty->update($request->all());

        Log::create([
            'message' => 'User ' . Auth::user()->email . ' updated faculty: ' . $faculty->name,
        ]);

        return redirect()->route('faculties.index')->with('success', 'Faculty updated.');
    }

    public function destroy(Faculty $faculty)
    {
        $faculty->delete();

        Log::create([
            'message' => 'User ' . Auth::user()->email . ' deleted faculty: ' . $faculty->name,
        ]);

        return redirect()->route('faculties.index')->with('success', 'Faculty deleted.');
    }
}
