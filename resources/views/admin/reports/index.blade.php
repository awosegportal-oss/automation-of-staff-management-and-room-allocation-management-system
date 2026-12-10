@extends('layouts.admin')
@section('title', 'Reports')
@section('content')
<h1 class="text-2xl font-bold mb-6">Reports</h1>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach ($definitions as $key => $title)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="font-semibold mb-2">{{ $title }}</h2>
            <div class="flex gap-2 mt-4">
                <a href="{{ route('admin.reports.generate', ['type' => $key, 'format' => 'xlsx']) }}" class="px-3 py-1.5 bg-green-600 text-white rounded text-sm hover:bg-green-700">Excel</a>
                <a href="{{ route('admin.reports.generate', ['type' => $key, 'format' => 'pdf']) }}" class="px-3 py-1.5 bg-red-600 text-white rounded text-sm hover:bg-red-700">PDF</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
