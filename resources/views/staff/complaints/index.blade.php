@extends('layouts.staff')
@section('title', 'My Complaints')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">My Complaints</h1>
    <a href="{{ route('staff.complaints.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">New Complaint</a>
</div>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Location</th>
                <th class="px-4 py-2 text-left">Category</th>
                <th class="px-4 py-2 text-left">Priority</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-left">Date</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($complaints as $c)
                <tr class="border-t">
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
                    <td class="px-4 py-2 text-xs">{{ $c->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-2"><a href="{{ route('staff.complaints.show', $c) }}" class="text-blue-600 hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-4 text-gray-500 text-center">No complaints yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $complaints->links() }}</div>
@endsection
