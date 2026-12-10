@extends('layouts.admin')
@section('title', 'Complaint Details')
@section('content')
@php $c = $complaint; @endphp
<h1 class="text-2xl font-bold mb-6">Complaint #{{ $c->id }}</h1>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Details</h2>
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Staff:</dt><dd>{{ $c->user->name }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Location:</dt><dd>{{ $c->location }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Category:</dt><dd>{{ $c->category }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Priority:</dt><dd>{{ $c->priority->label() }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Status:</dt><dd>{{ $c->status->label() }}</dd></div>
            @if ($c->resolution)
                <div class="flex justify-between"><dt class="text-gray-500">Resolution:</dt><dd>{{ $c->resolution }}</dd></div>
            @endif
        </dl>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Description</h2>
        <p class="text-sm text-gray-700">{{ $c->description }}</p>
    </div>
</div>
<div class="bg-white rounded-lg shadow p-6 mt-6">
    <h2 class="text-lg font-semibold mb-4">Update Status</h2>
    <form method="POST" action="{{ route('admin.complaints.update', $c) }}">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2 text-sm">
                    @foreach (\App\Enums\ComplaintStatus::cases() as $s)
                        <option value="{{ $s->value }}" {{ $c->status->value == $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Resolution</label>
                <textarea name="resolution" rows="2" class="w-full border rounded px-3 py-2 text-sm">{{ old('resolution', $c->resolution) }}</textarea>
            </div>
        </div>
        <button type="submit" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Update</button>
    </form>
</div>
@endsection
