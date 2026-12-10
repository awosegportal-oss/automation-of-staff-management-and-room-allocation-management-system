<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\House;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $query = Room::with('house.category')->latest();

        if ($request->filled('house')) {
            $query->where('house_id', $request->input('house'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('admin.rooms.index', [
            'rooms' => $query->get(),
            'houses' => House::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.rooms.create', [
            'houses' => House::with('category')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        Room::create($request->validated());

        return redirect()->route('admin.rooms.index')->with('status', 'Room created successfully.');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', [
            'room' => $room,
            'houses' => House::with('category')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateRoomRequest $request, $id): RedirectResponse
    {
        $room = Room::findOrFail($id);
        $room->update($request->validated());

        return redirect()->route('admin.rooms.index')->with('status', 'Room updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $room = Room::findOrFail($id);

        if ($room->accommodationRequests()->exists()) {
            return back()->withErrors(['number' => 'Cannot delete a room with accommodation requests.']);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')->with('status', 'Room deleted successfully.');
    }
}
