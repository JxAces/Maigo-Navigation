<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Building;
use App\Models\Room;
use App\Models\Faculty;
use App\Models\Log;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBuildings' => Building::count(),
            'totalFaculties' => Faculty::count(),
            'totalRooms' => Room::count(),
            'buildings' => Building::with(['coordinate', 'rooms'])->get(),
            'logs' => Log::latest()->latest()->take(50)->get(),
        ]);
    }
}
