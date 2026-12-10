@extends('layouts.staff')
@section('title', 'Request Details')
@section('content')
@php $req = $accommodationRequest; @endphp
<h1 class="text-2xl font-bold mb-6">Request #{{ $req->id }}</h1>
<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <dl class="space-y-3 text-sm">
        <div class="flex justify-between"><dt class="text-gray-500">Category:</dt><dd>{{ $req->category?->name ?? '-' }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Location:</dt><dd>{{ $req->preferred_location }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Check-in:</dt><dd>{{ $req->check_in_date->format('Y-m-d') }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Check-out:</dt><dd>{{ $req->check_out_date->format('Y-m-d') }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Days:</dt><dd>{{ $req->number_of_days }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Purpose:</dt><dd>{{ $req->purpose_of_visit }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Status:</dt><dd>{{ $req->status->label() }}</dd></div>
        @if ($req->room)
            <div class="flex justify-between"><dt class="text-gray-500">Allocated Room:</dt><dd>{{ $req->room->full_name }}</dd></div>
        @endif
        @if ($req->rejection_reason)
            <div class="flex justify-between"><dt class="text-gray-500">Rejection Reason:</dt><dd class="text-red-600">{{ $req->rejection_reason }}</dd></div>
        @endif
    </dl>
</div>
<a href="{{ route('staff.requests.index') }}" class="inline-block mt-4 text-sm text-blue-600 hover:underline">Back to Requests</a>
@endsection
