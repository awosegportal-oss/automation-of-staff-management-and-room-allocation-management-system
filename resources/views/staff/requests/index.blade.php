@extends('layouts.staff')
@section('title', 'My Requests')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">My Accommodation Requests</h1>
    <a href="{{ route('staff.requests.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">New Request</a>
</div>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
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
                    <td class="px-4 py-2"><a href="{{ route('staff.requests.show', $r) }}" class="text-blue-600 hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-4 text-gray-500 text-center">No requests yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $requests->links() }}</div>
@endsection
