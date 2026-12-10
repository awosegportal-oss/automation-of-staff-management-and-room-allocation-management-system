@extends('layouts.staff')
@section('title', 'Dashboard')
@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden mb-6">
    <div class="h-40 bg-cover bg-center relative" style="background-image: url('{{ asset('images/buildingimage002.jpeg') }}')">
        <div class="absolute inset-0 bg-gradient-to-r from-green-900/80 to-transparent flex items-center">
            <div class="p-6 text-white">
                <h1 class="text-2xl font-bold">Staff Dashboard</h1>
                <p class="text-green-200 text-sm mt-1">Welcome, {{ auth()->user()->name }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Pending Requests</p>
        <p class="text-2xl font-bold">{{ $pendingCount }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Approved Requests</p>
        <p class="text-2xl font-bold">{{ $approvedCount }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Active Allocation</p>
        <p class="text-lg font-bold">{{ $activeAllocation?->room?->full_name ?? 'None' }}</p>
    </div>
</div>

@if ($activeAllocation)
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-lg font-semibold mb-2">Active Allocation</h2>
    <p><strong>Room:</strong> {{ $activeAllocation->room?->full_name }}</p>
    <p><strong>House:</strong> {{ $activeAllocation->room?->house?->name }}</p>
    <p><strong>Check-in:</strong> {{ $activeAllocation->check_in_date->format('Y-m-d') }}</p>
    <p><strong>Check-out:</strong> {{ $activeAllocation->check_out_date->format('Y-m-d') }}</p>
    <p><strong>Status:</strong> {{ $activeAllocation->status->label() }}</p>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">My Recent Requests</h2>
        @forelse ($requests as $req)
            <div class="border-t py-2 flex justify-between items-center">
                <div>
                    <span class="text-sm font-medium">{{ $req->preferred_location }}</span>
                    <span class="text-xs text-gray-500 ml-2">{{ $req->check_in_date->format('M d') }} - {{ $req->check_out_date->format('M d') }}</span>
                </div>
                <span class="text-xs px-2 py-1 rounded
                    @if($req->status === \App\Enums\AccommodationRequestStatus::PendingApproval) bg-yellow-100 text-yellow-800
                    @elseif($req->status === \App\Enums\AccommodationRequestStatus::Approved) bg-blue-100 text-blue-800
                    @elseif($req->status === \App\Enums\AccommodationRequestStatus::Rejected) bg-red-100 text-red-800
                    @else bg-green-100 text-green-800
                    @endif">{{ $req->status->label() }}</span>
            </div>
        @empty
            <p class="text-gray-500 text-sm">No requests yet.</p>
        @endforelse
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">My Recent Complaints</h2>
        @forelse ($complaints as $c)
            <div class="border-t py-2 flex justify-between items-center">
                <div>
                    <span class="text-sm font-medium">{{ $c->category }}</span>
                    <span class="text-xs text-gray-500 ml-2">{{ $c->location }}</span>
                </div>
                <span class="text-xs px-2 py-1 rounded
                    @if($c->status === \App\Enums\ComplaintStatus::Open) bg-yellow-100 text-yellow-800
                    @elseif($c->status === \App\Enums\ComplaintStatus::InProgress) bg-blue-100 text-blue-800
                    @elseif($c->status === \App\Enums\ComplaintStatus::Resolved) bg-green-100 text-green-800
                    @else bg-gray-100 text-gray-800
                    @endif">{{ $c->status->label() }}</span>
            </div>
        @empty
            <p class="text-gray-500 text-sm">No complaints yet.</p>
        @endforelse
    </div>
</div>
@endsection
