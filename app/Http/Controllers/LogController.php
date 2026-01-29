<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $query = Log::query();
        $filtersApplied = [];

        // Filter by user/email substring
        if ($request->filled('user')) {
            $query->where('message', 'like', '%' . $request->user . '%');
            $filtersApplied[] = 'User: ' . $request->user;
        }

        // Filter by date range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
            $filtersApplied[] = 'Date: ' . $request->start_date . ' to ' . $request->end_date;
        }

        $logs = $query->latest()->paginate(20);

        // Log access to log viewer with filters
        $filterText = count($filtersApplied) > 0 ? implode(', ', $filtersApplied) : 'No filters';
        Log::create([
            'message' => 'User ' . Auth::user()->email . ' viewed logs (filters: ' . $filterText . ')',
        ]);

        return view('logs.index', compact('logs'));
    }
}
