@extends('layouts.staff')
@section('title', 'New Complaint')
@section('content')
<h1 class="text-2xl font-bold mb-6">New Complaint</h1>
<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form method="POST" action="{{ route('staff.complaints.store') }}">
        @csrf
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
            <label class="block text-sm font-medium mb-1">Complaint Category</label>
            <select name="category" required class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Select</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Priority Level</label>
            <select name="priority" required class="w-full border rounded px-3 py-2 text-sm">
                @foreach ($priorities as $p)
                    <option value="{{ $p->value }}" {{ old('priority') == $p->value ? 'selected' : '' }}>{{ $p->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="4" required class="w-full border rounded px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Submit</button>
        <a href="{{ route('staff.complaints.index') }}" class="ml-2 px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</a>
    </form>
</div>
@endsection
