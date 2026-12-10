@extends('layouts.admin')
@section('title', 'Requests')
@section('content')
<h1 class="text-2xl font-bold mb-6">Accommodation Requests</h1>
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3">
        <input name="search" value="{{ request('search') }}" placeholder="Search staff..." class="border rounded px-3 py-1.5 text-sm w-48">
        <select name="status" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Status</option>
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" {{ request('status') == $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>
            @endforeach
        </select>
        <select name="location" class="border rounded px-3 py-1.5 text-sm">
            <option value="">All Locations</option>
            @foreach ($locations as $loc)
                <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-3 py-1.5 bg-gray-200 rounded text-sm hover:bg-gray-300">Filter</button>
        <a href="{{ route('admin.requests.index') }}" class="px-3 py-1.5 text-sm text-gray-500 hover:text-gray-700">Clear</a>
    </form>
</div>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Staff</th>
                <th class="px-4 py-2 text-left">ID</th>
                <th class="px-4 py-2 text-left">Location</th>
                <th class="px-4 py-2 text-left">Category</th>
                <th class="px-4 py-2 text-left">Room</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-left">Dates</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $r)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $r->user->name }}</td>
                    <td class="px-4 py-2 text-gray-500 text-xs">{{ $r->user->staff_id }}</td>
                    <td class="px-4 py-2">{{ $r->preferred_location }}</td>
                    <td class="px-4 py-2">{{ $r->category?->name ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $r->room?->full_name ?? '-' }}</td>
                    <td class="px-4 py-2">
                        <span class="text-xs px-2 py-1 rounded
                            @if($r->status === \App\Enums\AccommodationRequestStatus::PendingApproval) bg-yellow-100 text-yellow-800
                            @elseif($r->status === \App\Enums\AccommodationRequestStatus::Approved) bg-blue-100 text-blue-800
                            @elseif($r->status === \App\Enums\AccommodationRequestStatus::Rejected) bg-red-100 text-red-800
                            @else bg-green-100 text-green-800
                            @endif">{{ $r->status->label() }}</span>
                    </td>
                    <td class="px-4 py-2 text-xs">{{ $r->check_in_date->format('M d') }} - {{ $r->check_out_date->format('M d') }}</td>
                    <td class="px-4 py-2"><a href="{{ route('admin.requests.show', $r) }}" class="text-blue-600 hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-4 text-gray-500 text-center">No requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $requests->links() }}</div>
@endsection
