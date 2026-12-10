@extends('layouts.admin')
@section('title', 'Create Room')
@section('content')
<h1 class="text-2xl font-bold mb-6">Create Room</h1>
<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form method="POST" action="{{ route('admin.rooms.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">House</label>
            <select name="house_id" required class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Select</option>
                @foreach ($houses as $h)
                    <option value="{{ $h->id }}" {{ old('house_id') == $h->id ? 'selected' : '' }}>{{ $h->name }} ({{ $h->location }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Room Number</label>
            <input type="text" name="number" value="{{ old('number') }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Capacity</label>
            <input type="number" name="capacity" value="{{ old('capacity', 1) }}" min="1" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" required class="w-full border rounded px-3 py-2 text-sm">
                <option value="vacant" {{ old('status') == 'vacant' ? 'selected' : '' }}>Vacant</option>
                <option value="occupied" {{ old('status') == 'occupied' ? 'selected' : '' }}>Occupied</option>
                <option value="under_maintenance" {{ old('status') == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Create</button>
        <a href="{{ route('admin.rooms.index') }}" class="ml-2 px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</a>
    </form>
</div>
@endsection
