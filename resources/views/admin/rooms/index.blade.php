@extends('layouts.admin')
@section('title', 'Rooms')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Rooms</h1>
    <a href="{{ route('admin.rooms.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Add Room</a>
</div>
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" class="flex gap-3">
        <select name="house" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Houses</option>
            @foreach ($houses as $h)
                <option value="{{ $h->id }}" {{ request('house') == $h->id ? 'selected' : '' }}>{{ $h->name }} ({{ $h->location }})</option>
            @endforeach
        </select>
        <select name="status" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Status</option>
            <option value="vacant" {{ request('status') == 'vacant' ? 'selected' : '' }}>Vacant</option>
            <option value="occupied" {{ request('status') == 'occupied' ? 'selected' : '' }}>Occupied</option>
            <option value="under_maintenance" {{ request('status') == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
        </select>
        <button type="submit" class="px-3 py-1.5 bg-gray-200 rounded text-sm hover:bg-gray-300">Filter</button>
        <a href="{{ route('admin.rooms.index') }}" class="px-3 py-1.5 text-sm text-gray-500 hover:text-gray-700">Clear</a>
    </form>
</div>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">House</th>
                <th class="px-4 py-2 text-left">Location</th>
                <th class="px-4 py-2 text-left">Number</th>
                <th class="px-4 py-2 text-left">Capacity</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rooms as $room)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $room->house->name }}</td>
                    <td class="px-4 py-2">{{ $room->house->location }}</td>
                    <td class="px-4 py-2 font-medium">{{ $room->number }}</td>
                    <td class="px-4 py-2">{{ $room->capacity }}</td>
                    <td class="px-4 py-2">
                        <span class="text-xs px-2 py-1 rounded
                            @if($room->status === \App\Enums\RoomStatus::Vacant) bg-green-100 text-green-800
                            @elseif($room->status === \App\Enums\RoomStatus::Occupied) bg-blue-100 text-blue-800
                            @else bg-red-100 text-red-800
                            @endif">{{ $room->status->label() }}</span>
                    </td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="inline" onsubmit="return confirm('Delete this room?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-4 text-gray-500 text-center">No rooms found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
