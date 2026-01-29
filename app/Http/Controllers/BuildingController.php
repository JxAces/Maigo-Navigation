<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Coordinate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Log;


class BuildingController extends Controller
{
    public function index()
    {
        $buildings = Building::with('coordinate')->get();
        return view('buildings.index', compact('buildings'));
    }

    public function showMap()
    {
        $buildings = Building::whereHas('coordinate')
            ->with(['coordinate','rooms.faculties'])
            ->get();

        return view('public.home', compact('buildings'));
    }


    public function create()
    {
        return view('buildings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'long'        => 'required|numeric',
            'lat'         => 'required|numeric',
            'floors'      => 'required|array|min:1',
            'floors.*'    => 'required|string|max:255',
        ]);

        // store image
        $path = $request->hasFile('image')
            ? $request->file('image')->store('images','public')
            : null;

        // create coordinate
        $coord = Coordinate::create([
            'long' => $validated['long'],
            'lat'  => $validated['lat'],
        ]);

        // create building
        $building = Building::create([
            'name'           => $validated['name'],
            'description'    => $validated['description'],
            'image'          => $path,
            'coordinates_id' => $coord->id,
        ]);

        Log::create([
            'message' => 'User ' . Auth::user()->email . ' created building: ' . $building->name,
        ]);

        // create each floor
        foreach ($validated['floors'] as $floorName) {
            $building->floors()->create([
                'name'        => $floorName,
                'building_id' => $building->id,
            ]);
        }

        return redirect()
            ->route('buildings.index')
            ->with('success', 'Building (and its floors) created successfully!');
    }

    public function show(Building $building)
    {
        return view('buildings.show', compact('building'));
    }

    public function edit(Building $building)
    {
        return view('buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'long'        => 'required|numeric',
            'lat'         => 'required|numeric',
            'floors'      => 'required|array|min:1',
            'floors.*'    => 'required|string|max:255',
        ]);

        // 1) Image handling (same as before)…
        if ($request->hasFile('image')) {
            if ($building->image) {
                Storage::delete('public/' . $building->image);
            }
            $imagePath = $request->file('image')->store('images','public');
        } else {
            $imagePath = $building->image;
        }

        // 2) Coordinates
        if ($building->coordinate) {
            $building->coordinate->update([
                'long' => $validated['long'],
                'lat'  => $validated['lat'],
            ]);
        } else {
            $coord = Coordinate::create([
                'long' => $validated['long'],
                'lat'  => $validated['lat'],
            ]);
            $building->coordinates_id = $coord->id;
        }

        // 3) Building basic fields
        $building->update([
            'name'        => $validated['name'],
            'description' => $validated['description'],
            'image'       => $imagePath,
        ]);

        Log::create([
            'message' => 'User ' . Auth::user()->email . ' updated building: ' . $building->name,
        ]);

        // 4) Update floors: delete old & create new
        $building->floors()->delete();
        foreach ($validated['floors'] as $floorName) {
            $building->floors()->create([
                'name' => $floorName,
            ]);
        }

        return redirect()
            ->route('buildings.index')
            ->with('success','Building (and its floors) updated successfully!');
    }


    public function destroy(Building $building)
    {
        try {
            \DB::transaction(function () use ($building) {
                $building->floors()->delete();

                if (!empty($building->image)) {
                    Storage::disk('public')->delete($building->image);
                }

                $building->delete();

                if ($building->coordinate) {
                    $building->coordinate->delete();
                }

                Log::create([
                    'message' => 'User ' . Auth::user()->email . ' deleted building: ' . $building->name,
                ]);

            });

            return redirect()
                ->route('buildings.index')
                ->with('success', 'Building and its associated data deleted successfully!');
        } catch (\Throwable $e) {
            // \Log::error('Building Deletion Failed', [
            //     'building_id' => $building->id,
            //     'error' => $e->getMessage()
            // ]);

            return redirect()
                ->back()
                ->with('error', 'An error occurred while deleting the building.');
        }
    }

}
