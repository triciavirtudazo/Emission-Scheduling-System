<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = Schedule::with(['user', 'vehicle'])->latest();
        if ($status) {
            $query->where('status', $status);
        }
        $schedules = $query->paginate(10);

        $counts = [
            'pending' => Schedule::where('status', 'pending')->count(),
            'confirmed' => Schedule::where('status', 'confirmed')->count(),
            'completed' => Schedule::where('status', 'completed')->count(),
            'cancelled' => Schedule::where('status', 'cancelled')->count(),
        ];

        return view('admin.index', compact('schedules', 'counts', 'status'));
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['user', 'vehicle']);
        return view('admin.show', compact('schedule'));
    }

    public function confirm(Schedule $schedule)
    {
        $schedule->update([
            'status' => 'confirmed',
            'payment_notes' => trim(($schedule->payment_notes ? $schedule->payment_notes.' ' : '').'[Admin] Booking confirmed on '.now()->format('M d, Y g:i A')),
        ]);
        return redirect()->route('admin.schedules.show', $schedule)->with('status', 'Schedule confirmed');
    }

    public function reject(Schedule $schedule)
    {
        $schedule->update([
            'status' => 'cancelled',
            'payment_notes' => trim(($schedule->payment_notes ? $schedule->payment_notes.' ' : '').'[Admin] Booking rejected on '.now()->format('M d, Y g:i A')),
        ]);
        return redirect()->route('admin.schedules.show', $schedule)->with('status', 'Schedule rejected');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.index')->with('status', 'Schedule deleted');
    }
}
