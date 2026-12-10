@extends('layouts.admin')
@section('title', 'Create House')
@section('content')
<h1 class="text-2xl font-bold mb-6">Create House</h1>
<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form method="POST" action="{{ route('admin.houses.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Category</label>
            <select name="accommodation_category_id" required class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Select</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('accommodation_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Location</label>
            <select name="location" required class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Select</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc }}" {{ old('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="2" class="w-full border rounded px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Create</button>
        <a href="{{ route('admin.houses.index') }}" class="ml-2 px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</a>
    </form>
</div>
@endsection
