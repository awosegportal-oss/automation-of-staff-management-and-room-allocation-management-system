@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden mb-6">
    <div class="h-40 bg-cover bg-center relative" style="background-image: url('{{ asset('images/buildingimage001.jpeg') }}')">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/80 to-transparent flex items-center">
            <div class="p-6 text-white">
                <h1 class="text-2xl font-bold">Admin Dashboard</h1>
                <p class="text-blue-200 text-sm mt-1">Mainstream Energy Solutions - Staff Accommodation Management</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Total Staff</p>
        <p class="text-2xl font-bold">{{ $totalStaff }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Pending Requests</p>
        <p class="text-2xl font-bold">{{ $pendingRequests }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Active Requests</p>
        <p class="text-2xl font-bold">{{ $activeRequests }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Vacant / Occupied</p>
        <p class="text-2xl font-bold">{{ $vacantRooms }} / {{ $occupiedRooms }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Unresolved Complaints</p>
        <p class="text-2xl font-bold">{{ $unresolvedComplaints }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold mb-4">Recent Requests</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">Staff</th>
                    <th class="px-4 py-2">Location</th>
                    <th class="px-4 py-2">Room</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentRequests as $req)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $req->user->name }}</td>
                        <td class="px-4 py-2">{{ $req->preferred_location }}</td>
                        <td class="px-4 py-2">{{ $req->room?->full_name ?? '-' }}</td>
                        <td class="px-4 py-2">
                            <span class="text-xs px-2 py-1 rounded
                                @if($req->status === \App\Enums\AccommodationRequestStatus::PendingApproval) bg-yellow-100 text-yellow-800
                                @elseif($req->status === \App\Enums\AccommodationRequestStatus::Approved) bg-blue-100 text-blue-800
                                @elseif($req->status === \App\Enums\AccommodationRequestStatus::Rejected) bg-red-100 text-red-800
                                @else bg-green-100 text-green-800
                                @endif">{{ $req->status->label() }}</span>
                        </td>
                        <td class="px-4 py-2">{{ $req->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-4 text-gray-500 text-center">No requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
