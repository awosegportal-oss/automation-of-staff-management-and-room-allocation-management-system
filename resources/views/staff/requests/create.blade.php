@extends('layouts.staff')
@section('title', 'New Request')
@section('content')
<h1 class="text-2xl font-bold mb-6">New Accommodation Request</h1>
<div class="bg-white rounded-lg shadow p-6 max-w-lg">
    <form method="POST" action="{{ route('staff.requests.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Accommodation Category</label>
            <select name="accommodation_category_id" id="category_id" required class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Select</option>
                @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('accommodation_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Preferred Location</label>
            <select name="preferred_location" id="location" required class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Select</option>
                @foreach ($locations as $loc)
                <option value="{{ $loc }}" {{ old('preferred_location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Number of Days</label>
            <input type="number" name="number_of_days" value="{{ old('number_of_days') }}" min="1" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Purpose of Visit</label>
            <textarea name="purpose_of_visit" rows="2" required class="w-full border rounded px-3 py-2 text-sm">{{ old('purpose_of_visit') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Check-in Date</label>
            <input type="date" name="check_in_date" id="check_in_date" value="{{ old('check_in_date') }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Check-out Date</label>
            <input type="date" name="check_out_date" id="check_out_date" value="{{ old('check_out_date') }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Room (optional)</label>
            <select name="room_id" id="room_id" class="w-full border rounded px-3 py-2 text-sm">
                <option value="">Select room (optional)</option>
            </select>
            <p class="text-xs text-gray-500 mt-1">You can select a preferred room or leave it blank for admin to assign.</p>
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Submit</button>
        <a href="{{ route('staff.requests.index') }}" class="ml-2 px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</a>
    </form>
</div>

@php
$housesArr = $houses->map(function ($h) {
return [
'id' => $h->id,
'name' => $h->name,
'category_id' => $h->accommodation_category_id,
'location' => $h->location,
'rooms' => $h->rooms->map(function ($r) {
return [
'id' => $r->id,
'number' => $r->number,
'capacity' => $r->capacity,
];
})->values()->toArray(),
];
})->values()->toArray();

$houseJson = json_encode($housesArr, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$oldRoomId = json_encode(old('room_id'));
@endphp

@push('scripts')
<script>
    <?php echo 'var houses = ' . $houseJson . ";\n"; ?>
    <?php echo 'var oldRoomId = ' . $oldRoomId . ";\n"; ?>

    var roomSelect = document.getElementById('room_id');
    var categorySelect = document.getElementById('category_id');
    var locationSelect = document.getElementById('location');

    function filterRooms() {
        var catId = categorySelect.value;
        var loc = locationSelect.value;

        roomSelect.innerHTML = '<option value="">Select room (optional)</option>';

        var matchingHouses = houses.filter(function(h) {
            var catMatch = !catId || String(h.category_id) === String(catId);
            var locMatch = !loc || h.location === loc;
            return catMatch && locMatch;
        });

        var hasRooms = false;

        matchingHouses.forEach(function(house) {
            if (house.rooms.length === 0) return;

            var group = document.createElement('optgroup');
            group.label = house.name;

            house.rooms.forEach(function(room) {
                var option = document.createElement('option');
                option.value = room.id;
                option.textContent = 'Room ' + room.number + ' (Capacity: ' + room.capacity + ')';
                if (String(room.id) === String(oldRoomId)) {
                    option.selected = true;
                }
                group.appendChild(option);
                hasRooms = true;
            });

            roomSelect.appendChild(group);
        });

        if (!hasRooms) {
            var option = document.createElement('option');
            option.value = '';
            option.disabled = true;
            option.textContent = 'No rooms available for selected criteria';
            roomSelect.appendChild(option);
        }
    }

    categorySelect.addEventListener('change', filterRooms);
    locationSelect.addEventListener('change', filterRooms);

    filterRooms();

    var checkInInput = document.getElementById('check_in_date');
    var numberOfDaysInput = document.querySelector('input[name="number_of_days"]');
    var checkOutInput = document.getElementById('check_out_date');

    function calculateCheckOut() {
        var checkIn = checkInInput.value;
        var days = parseInt(numberOfDaysInput.value, 10);
        if (checkIn && days > 0) {
            var date = new Date(checkIn);
            date.setDate(date.getDate() + days);
            var y = date.getFullYear();
            var m = String(date.getMonth() + 1).padStart(2, '0');
            var d = String(date.getDate()).padStart(2, '0');
            checkOutInput.value = y + '-' + m + '-' + d;
        }
    }

    checkInInput.addEventListener('change', calculateCheckOut);
    numberOfDaysInput.addEventListener('input', calculateCheckOut);
</script>
@endpush
@endsection