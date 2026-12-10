<?php

namespace App\Http\Controllers\Staff;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        return view('staff.complaints.index', [
            'complaints' => $request->user()->complaints()->latest()->paginate(20),
            'statuses' => ComplaintStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('staff.complaints.create', [
            'locations' => config('sams.locations'),
            'categories' => config('sams.complaint_categories'),
            'priorities' => ComplaintPriority::cases(),
        ]);
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $request->user()->complaints()->create($request->validated());

        return redirect()->route('staff.complaints.index')->with('status', 'Complaint submitted successfully.');
    }

    public function show(Complaint $complaint): View
    {
        abort_unless($complaint->user_id === auth()->id(), 403);

        return view('staff.complaints.show', [
            'complaint' => $complaint->load('resolver'),
        ]);
    }
}
