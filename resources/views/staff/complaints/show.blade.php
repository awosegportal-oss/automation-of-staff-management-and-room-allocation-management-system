@extends('layouts.staff')
@section('title', 'Complaint Details')
@section('content')
@php $c = $complaint; @endphp
<h1 class="text-2xl font-bold mb-6">Complaint #{{ $c->id }}</h1>
<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <dl class="space-y-3 text-sm">
        <div class="flex justify-between"><dt class="text-gray-500">Location:</dt><dd>{{ $c->location }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Category:</dt><dd>{{ $c->category }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Priority:</dt><dd>{{ $c->priority->label() }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Status:</dt><dd>{{ $c->status->label() }}</dd></div>
        <div><dt class="text-gray-500 mb-1">Description:</dt><dd>{{ $c->description }}</dd></div>
        @if ($c->resolution)
            <div><dt class="text-gray-500 mb-1">Resolution:</dt><dd class="text-green-700">{{ $c->resolution }}</dd></div>
        @endif
    </dl>
</div>
<a href="{{ route('staff.complaints.index') }}" class="inline-block mt-4 text-sm text-blue-600 hover:underline">Back to Complaints</a>
@endsection
