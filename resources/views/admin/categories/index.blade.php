@extends('layouts.admin')
@section('title', 'Categories')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Accommodation Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Add Category</a>
</div>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Name</th>
                <th class="px-4 py-2 text-left">Description</th>
                <th class="px-4 py-2 text-left">Active</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $c)
                <tr class="border-t">
                    <td class="px-4 py-2 font-medium">{{ $c->name }}</td>
                    <td class="px-4 py-2 text-gray-500">{{ Str::limit($c->description, 50) }}</td>
                    <td class="px-4 py-2">{{ $c->is_active ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('admin.categories.edit', $c) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="inline" onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-4 text-gray-500 text-center">No categories yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
