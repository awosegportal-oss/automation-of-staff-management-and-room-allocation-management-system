@extends('layouts.admin')
@section('title', 'Houses')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Houses</h1>
    <a href="{{ route('admin.houses.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Add House</a>
</div>
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" class="flex gap-3">
        <select name="location" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Locations</option>
            @foreach ($locations as $loc)
                <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
            @endforeach
        </select>
        <select name="category" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-3 py-1.5 bg-gray-200 rounded text-sm hover:bg-gray-300">Filter</button>
        <a href="{{ route('admin.houses.index') }}" class="px-3 py-1.5 text-sm text-gray-500 hover:text-gray-700">Clear</a>
    </form>
</div>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Name</th>
                <th class="px-4 py-2 text-left">Category</th>
                <th class="px-4 py-2 text-left">Location</th>
                <th class="px-4 py-2 text-left">Rooms</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($houses as $house)
                <tr class="border-t">
                    <td class="px-4 py-2 font-medium">{{ $house->name }}</td>
                    <td class="px-4 py-2">{{ $house->category?->name }}</td>
                    <td class="px-4 py-2">{{ $house->location }}</td>
                    <td class="px-4 py-2">{{ $house->rooms_count ?? $house->rooms()->count() }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('admin.houses.edit', $house) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.houses.destroy', $house) }}" class="inline" onsubmit="return confirm('Delete this house?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-4 text-gray-500 text-center">No houses found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
