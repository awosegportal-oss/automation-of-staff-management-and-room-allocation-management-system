@extends('layouts.admin')
@section('title', 'Edit Staff')
@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Staff: {{ $user->name }}</h1>
<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Staff ID</label>
                <input type="text" name="staff_id" value="{{ old('staff_id', $user->staff_id) }}" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Phone Number</label>
                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Department</label>
                <select name="department" required class="w-full border rounded px-3 py-2 text-sm">
                    @foreach ($departments as $d)
                        <option value="{{ $d }}" {{ old('department', $user->department) == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Grade Level</label>
                <select name="grade_level" required class="w-full border rounded px-3 py-2 text-sm">
                    @foreach ($gradeLevels as $gl)
                        <option value="{{ $gl }}" {{ old('grade_level', $user->grade_level) == $gl ? 'selected' : '' }}>{{ $gl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Gender</label>
                <select name="gender" required class="w-full border rounded px-3 py-2 text-sm">
                    <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Location</label>
                <select name="location" required class="w-full border rounded px-3 py-2 text-sm">
                    @foreach ($locations as $loc)
                        <option value="{{ $loc }}" {{ old('location', $user->location) == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Role</label>
                <select name="role" required class="w-full border rounded px-3 py-2 text-sm">
                    @foreach ($roles as $r)
                        <option value="{{ $r->value }}" {{ old('role', $user->role->value) == $r->value ? 'selected' : '' }}>{{ $r->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">New Password (leave blank to keep)</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2 text-sm">
            </div>
        </div>
        <div class="mt-6">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.users.index') }}" class="ml-2 px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</a>
        </div>
    </form>
</div>
@endsection
