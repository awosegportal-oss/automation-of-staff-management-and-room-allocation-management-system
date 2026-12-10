@extends('layouts.admin')
@section('title', 'Complaints')
@section('content')
<h1 class="text-2xl font-bold mb-6">Complaints</h1>
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3">
        <input name="search" value="{{ request('search') }}" placeholder="Search staff..." class="border rounded px-3 py-1.5 text-sm w-48">
        <select name="status" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Status</option>
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" {{ request('status') == $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>
            @endforeach
        </select>
        <select name="priority" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Priority</option>
            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
        </select>
        <button type="submit" class="px-3 py-1.5 bg-gray-200 rounded text-sm hover:bg-gray-300">Filter</button>
        <a href="{{ route('admin.complaints.index') }}" class="px-3 py-1.5 text-sm text-gray-500 hover:text-gray-700">Clear</a>
    </form>
</div>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Staff</th>
                <th class="px-4 py-2 text-left">Location</th>
                <th class="px-4 py-2 text-left">Category</th>
                <th class="px-4 py-2 text-left">Priority</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($complaints as $c)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $c->user->name }}</td>
                    <td class="px-4 py-2">{{ $c->location }}</td>
                    <td class="px-4 py-2">{{ $c->category }}</td>
                    <td class="px-4 py-2">
                        <span class="text-xs px-2 py-1 rounded
                            @if($c->priority === \App\Enums\ComplaintPriority::High) bg-red-100 text-red-800
                            @elseif($c->priority === \App\Enums\ComplaintPriority::Medium) bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800
                            @endif">{{ $c->priority->label() }}</span>
                    </td>
                    <td class="px-4 py-2">
                        <span class="text-xs px-2 py-1 rounded
                            @if($c->status === \App\Enums\ComplaintStatus::Open) bg-yellow-100 text-yellow-800
                            @elseif($c->status === \App\Enums\ComplaintStatus::InProgress) bg-blue-100 text-blue-800
                            @elseif($c->status === \App\Enums\ComplaintStatus::Resolved) bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800
                            @endif">{{ $c->status->label() }}</span>
                    </td>
                    <td class="px-4 py-2"><a href="{{ route('admin.complaints.show', $c) }}" class="text-blue-600 hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-4 text-gray-500 text-center">No complaints found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $complaints->links() }}</div>
@endsection
