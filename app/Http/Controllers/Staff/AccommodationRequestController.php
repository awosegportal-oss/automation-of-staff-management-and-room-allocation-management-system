<?php

namespace App\Http\Controllers\Staff;

use App\Enums\AccommodationRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccommodationRequestRequest;
use App\Models\AccommodationCategory;
use App\Models\AccommodationRequest;
use App\Models\House;
use App\Services\AccommodationAllocationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccommodationRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->user()->accommodationRequests()->with(['category', 'room.house'])->latest();

        return view('staff.requests.index', [
            'requests' => $query->paginate(20),
            'statuses' => AccommodationRequestStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('staff.requests.create', [
            'categories' => AccommodationCategory::where('is_active', true)->orderBy('name')->get(),
            'locations' => config('sams.locations'),
            'houses' => House::with('rooms')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(
        StoreAccommodationRequestRequest $request,
        AccommodationAllocationService $service
    ): RedirectResponse {
        $service->submit($request->user(), $request->validated());

        return redirect()->route('staff.requests.index')->with('status', 'Accommodation request submitted successfully.');
    }

    public function show($id): View
    {
        $accommodationRequest = AccommodationRequest::with(['user', 'category', 'room.house', 'approver'])
            ->findOrFail($id);

        abort_unless($accommodationRequest->user_id === auth()->id(), 403);

        return view('staff.requests.show', [
            'accommodationRequest' => $accommodationRequest,
        ]);
    }
}
