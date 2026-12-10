<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateComplaintRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $query = Complaint::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        return view('admin.complaints.index', [
            'complaints' => $query->paginate(20)->withQueryString(),
            'statuses' => ComplaintStatus::cases(),
        ]);
    }

    public function show(Complaint $complaint): View
    {
        return view('admin.complaints.show', [
            'complaint' => $complaint->load(['user', 'resolver']),
        ]);
    }

    public function update(
        UpdateComplaintRequest $request,
        Complaint $complaint,
        ComplaintService $service,
    ): RedirectResponse {
        $service->update($complaint, $request->validated(), $request->user());

        return redirect()->route('admin.complaints.index')->with('status', 'Complaint updated successfully.');
    }
}
