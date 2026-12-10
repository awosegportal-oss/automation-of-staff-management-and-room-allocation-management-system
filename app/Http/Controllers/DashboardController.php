<?php

namespace App\Http\Controllers;

use App\Models\AccommodationRequest;
use App\Models\Complaint;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(Request $request): View
    {
        return view('admin.dashboard', [
            'totalStaff' => User::where('role', 'staff')->count(),
            'pendingRequests' => AccommodationRequest::where('status', 'pending_approval')->count(),
            'activeRequests' => AccommodationRequest::whereIn('status', ['approved', 'awaiting_check_in', 'checked_in'])->count(),
            'vacantRooms' => Room::where('status', 'vacant')->count(),
            'occupiedRooms' => Room::where('status', 'occupied')->count(),
            'unresolvedComplaints' => Complaint::whereIn('status', ['open', 'in_progress'])->count(),
            'recentRequests' => AccommodationRequest::with(['user', 'room.house'])->latest()->limit(5)->get(),
        ]);
    }

    public function staff(Request $request): View
    {
        $user = $request->user();

        return view('staff.dashboard', [
            'requests' => $user->accommodationRequests()->with(['category', 'room.house'])->latest()->limit(10)->get(),
            'complaints' => $user->complaints()->latest()->limit(10)->get(),
            'pendingCount' => $user->accommodationRequests()->where('status', 'pending_approval')->count(),
            'approvedCount' => $user->accommodationRequests()->where('status', 'approved')->count(),
            'activeAllocation' => $user->accommodationRequests()
                ->whereIn('status', ['approved', 'awaiting_check_in', 'checked_in'])
                ->with('room.house')
                ->first(),
        ]);
    }
}
