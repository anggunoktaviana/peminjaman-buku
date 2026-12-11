<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query()->latest();

        // Filter action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter model
        if ($request->filled('model')) {
            $query->where('model', $request->model);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $logs = $query->paginate(20)->withQueryString();

        // Statistik
        $stats = [
            'total'    => ActivityLog::count(),
            'today'    => ActivityLog::whereDate('created_at', today())->count(),
            'created'  => ActivityLog::where('action', 'created')->count(),
            'deleted'  => ActivityLog::where('action', 'deleted')->count(),
        ];

        return view('logs.index', compact('logs', 'stats'));
    }

    /**
     * Hapus semua log (opsional)
     */
    public function clear()
    {
        ActivityLog::truncate();

        return redirect()->route('logs.index')
            ->with('success', 'Semua log aktivitas berhasil dihapus.');
    }
}