@extends('layouts.admin')
@section('title', 'Users')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Staff Users</h1>
    <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Register Staff</a>
</div>

<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3">
        <input name="search" value="{{ request('search') }}" placeholder="Search name, ID, email..." class="border rounded px-3 py-1.5 text-sm w-48">
        <select name="role" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Roles</option>
            @foreach ($roles as $r)
                <option value="{{ $r->value }}" {{ request('role') == $r->value ? 'selected' : '' }}>{{ $r->label() }}</option>
            @endforeach
        </select>
        <select name="location" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Locations</option>
            @foreach ($locations as $loc)
                <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-3 py-1.5 bg-gray-200 rounded text-sm hover:bg-gray-300">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 text-sm text-gray-500 hover:text-gray-700">Clear</a>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Name</th>
                <th class="px-4 py-2 text-left">Staff ID</th>
                <th class="px-4 py-2 text-left">Email</th>
                <th class="px-4 py-2 text-left">Department</th>
                <th class="px-4 py-2 text-left">Location</th>
                <th class="px-4 py-2 text-left">Role</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $u->name }}</td>
                    <td class="px-4 py-2 text-gray-500">{{ $u->staff_id }}</td>
                    <td class="px-4 py-2">{{ $u->email }}</td>
                    <td class="px-4 py-2">{{ $u->department }}</td>
                    <td class="px-4 py-2">{{ $u->location }}</td>
                    <td class="px-4 py-2"><span class="text-xs px-2 py-1 rounded bg-gray-100">{{ $u->role->label() }}</span></td>
                    <td class="px-4 py-2"><a href="{{ route('admin.users.edit', $u->id) }}" class="text-blue-600 hover:underline">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-4 text-gray-500 text-center">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
