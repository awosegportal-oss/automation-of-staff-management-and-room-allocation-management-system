@extends('layouts.admin')
@section('title', 'Request Details')
@section('content')
@php $req = $accommodationRequest; @endphp
<h1 class="text-2xl font-bold mb-6">Request #{{ $req->id }} Details</h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Staff Information</h2>
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between">
                <dt class="text-gray-500">Name:</dt>
                <dd>{{ $req->user->name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Staff ID:</dt>
                <dd>{{ $req->user->staff_id }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Email:</dt>
                <dd>{{ $req->user->email }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Department:</dt>
                <dd>{{ $req->user->department }}</dd>
            </div>
        </dl>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Request Information</h2>
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between">
                <dt class="text-gray-500">Category:</dt>
                <dd>{{ $req->category?->name ?? '-' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Location:</dt>
                <dd>{{ $req->preferred_location }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Check-in:</dt>
                <dd>{{ $req->check_in_date->format('Y-m-d') }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Check-out:</dt>
                <dd>{{ $req->check_out_date->format('Y-m-d') }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Days:</dt>
                <dd>{{ $req->number_of_days }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Purpose:</dt>
                <dd>{{ $req->purpose_of_visit }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Status:</dt>
                <dd>{{ $req->status->label() }}</dd>
            </div>
            @if ($req->room)
            <div class="flex justify-between">
                <dt class="text-gray-500">Allocated Room:</dt>
                <dd>{{ $req->room->full_name }}</dd>
            </div>
            @endif
            @if ($req->rejection_reason)
            <div class="flex justify-between">
                <dt class="text-gray-500">Rejection Reason:</dt>
                <dd class="text-red-600">{{ $req->rejection_reason }}</dd>
            </div>
            @endif
        </dl>
    </div>
</div>

@if ($req->status === \App\Enums\AccommodationRequestStatus::PendingApproval)
<div class="bg-white rounded-lg shadow p-6 mt-6">
    <h2 class="text-lg font-semibold mb-4">Approve Request</h2>
    <form method="POST" action="{{ route('admin.requests.update-status', $req) }}">
        @csrf @method('PUT')
        <input type="hidden" name="status" value="approved">
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Select Room</label>
            <select name="room_id" required class="w-full max-w-lg border rounded px-3 py-2 text-sm">
                <option value="">Choose a room...</option>
                @foreach ($availableRooms as $room)
                <option value="{{ $room->id }}">{{ $room->full_name }} ({{ $room->house->location }})</option>
                @endforeach
            </select>
            @if ($availableRooms->isEmpty())
            <p class="text-sm text-red-600 mt-1">No rooms available for this location and dates.</p>
            @endif
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Notes (optional)</label>
            <textarea name="admin_notes" rows="2" class="w-full max-w-lg border rounded px-3 py-2 text-sm"></textarea>
        </div>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">Approve</button>
    </form>

    <div class="mt-6 pt-6 border-t">
        <h3 class="font-medium mb-2 text-red-600">Reject Request</h3>
        <form method="POST" action="{{ route('admin.requests.update-status', $req) }}">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="rejected">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Rejection Reason</label>
                <textarea name="rejection_reason" rows="2" required class="w-full max-w-lg border rounded px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">Reject</button>
        </form>
    </div>
</div>
@endif

@if (in_array($req->status, [\App\Enums\AccommodationRequestStatus::Approved, \App\Enums\AccommodationRequestStatus::AwaitingCheckIn, \App\Enums\AccommodationRequestStatus::CheckedIn]))
<div class="bg-white rounded-lg shadow p-6 mt-6">
    <h2 class="text-lg font-semibold mb-4">Update Status</h2>
    <div class="flex flex-wrap gap-2">
        @if ($req->status === \App\Enums\AccommodationRequestStatus::Approved)
        <form method="POST" action="{{ route('admin.requests.update-status', $req) }}">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="awaiting_check_in">
            <button class="px-3 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Mark Awaiting Check-in</button>
        </form>
        @endif
        @if ($req->status === \App\Enums\AccommodationRequestStatus::AwaitingCheckIn)
        <form method="POST" action="{{ route('admin.requests.update-status', $req) }}">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="checked_in">
            <button class="px-3 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Check In</button>
        </form>
        @endif
        @if ($req->status === \App\Enums\AccommodationRequestStatus::CheckedIn)
        <form method="POST" action="{{ route('admin.requests.update-status', $req) }}">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="checked_out">
            <button class="px-3 py-2 bg-gray-600 text-white rounded text-sm hover:bg-gray-700">Check Out</button>
        </form>
        @endif
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6 mt-6">
    <h2 class="text-lg font-semibold mb-4">Change Room Allocation</h2>
    <p class="text-sm text-gray-600 mb-4">Current: <strong>{{ $req->room ? $req->room->full_name : 'Not allocated' }}</strong></p>
    <form method="POST" action="{{ route('admin.requests.change-room', $req) }}">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Select Room</label>
            <select name="room_id" class="w-full max-w-lg border rounded px-3 py-2 text-sm">
                <option value="">Remove allocation (no room)</option>
                @foreach ($houses as $house)
                @if ($house->rooms->isNotEmpty())
                <optgroup label="{{ $house->name }}">
                    @foreach ($house->rooms as $room)
                    <option value="{{ $room->id }}" {{ $req->room_id === $room->id ? 'selected' : '' }}>
                        Room {{ $room->number }} (Capacity: {{ $room->capacity }})
                    </option>
                    @endforeach
                </optgroup>
                @endif
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg text-sm hover:bg-amber-700">Update Room</button>
    </form>
</div>
@endif
@endsection