@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="form-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Edit Room</h2>
        <form action="{{ route('rooms.update', $room->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Building --}}
            <div class="mb-3">
                <label class="form-label">Building</label>
                <select id="buildingSelect" name="building_id" class="form-control" required>
                    <option value="" disabled>— Select Building —</option>
                    @foreach($buildings as $building)
                        <option
                          value="{{ $building->id }}"
                          {{ $room->building_id == $building->id ? 'selected' : '' }}
                        >{{ $building->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Floor --}}
            <div class="mb-3">
                <label class="form-label">Floor</label>
                <select id="floorSelect" name="floor_id" class="form-control" required>
                    <option value="" disabled>— Select Floor —</option>
                    @foreach($floors as $floor)
                        <option
                          value="{{ $floor->id }}"
                          data-building-id="{{ $floor->building_id }}"
                          {{ $room->floor_id == $floor->id ? 'selected' : '' }}
                        >{{ $floor->name ?? '—' }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Room Name --}}
            <div class="mb-3">
                <label class="form-label">Room Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $room->name) }}"
                       required>
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control">{{ old('description', $room->description) }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Return</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

{{-- Filtering script (same logic) --}}
<script>
    const buildingSelect = document.getElementById('buildingSelect');
    const floorOptions   = document.querySelectorAll('#floorSelect option[data-building-id]');

    function filterFloors() {
        const bId = buildingSelect.value;
        floorOptions.forEach(opt => opt.style.display = 'none');
        floorOptions.forEach(opt => {
            if (opt.getAttribute('data-building-id') === bId) {
                opt.style.display = 'block';
            }
        });
        // if current floor not in this building, reset
        const sel = document.getElementById('floorSelect');
        if (!sel.querySelector('option[value="'+ sel.value +'"][data-building-id="'+bId+'"]')) {
            sel.value = '';
        }
    }

    buildingSelect.addEventListener('change', filterFloors);
    // on load, filter to initial building
    window.addEventListener('DOMContentLoaded', filterFloors);
</script>

<style>
    .form-container { max-width:600px; margin:auto; }
</style>
@endsection
