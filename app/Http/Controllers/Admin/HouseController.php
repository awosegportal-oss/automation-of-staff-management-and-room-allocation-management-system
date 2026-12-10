<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHouseRequest;
use App\Http\Requests\UpdateHouseRequest;
use App\Models\AccommodationCategory;
use App\Models\House;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HouseController extends Controller
{
    public function index(Request $request): View
    {
        $query = House::with('category');

        if ($request->filled('location')) {
            $query->where('location', $request->input('location'));
        }

        if ($request->filled('category')) {
            $query->where('accommodation_category_id', $request->input('category'));
        }

        return view('admin.houses.index', [
            'houses' => $query->latest()->get(),
            'categories' => AccommodationCategory::orderBy('name')->get(),
            'locations' => config('sams.locations'),
        ]);
    }

    public function create(): View
    {
        return view('admin.houses.create', [
            'categories' => AccommodationCategory::orderBy('name')->get(),
            'locations' => config('sams.locations'),
        ]);
    }

    public function store(StoreHouseRequest $request): RedirectResponse
    {
        House::create($request->validated());

        return redirect()->route('admin.houses.index')->with('status', 'House created successfully.');
    }

    public function edit(House $house): View
    {
        return view('admin.houses.edit', [
            'house' => $house,
            'categories' => AccommodationCategory::orderBy('name')->get(),
            'locations' => config('sams.locations'),
        ]);
    }

    public function update(UpdateHouseRequest $request, $id): RedirectResponse
    {
        $house = House::findOrFail($id);
        $house->update($request->validated());

        return redirect()->route('admin.houses.index')->with('status', 'House updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $house = House::findOrFail($id);

        if ($house->rooms()->exists()) {
            return back()->withErrors(['name' => 'Cannot delete a house that has rooms.']);
        }

        $house->delete();

        return redirect()->route('admin.houses.index')->with('status', 'House deleted successfully.');
    }
}
