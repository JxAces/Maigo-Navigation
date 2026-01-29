@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="form-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Add New Room</h2>
        <form action="{{ route('rooms.store') }}" method="POST">
            @csrf

            {{-- Building --}}
            <div class="mb-3">
                <label class="form-label">Building</label>
                <select id="buildingSelect" name="building_id" class="form-control" required>
                    <option value="" disabled selected>— Select Building —</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}">{{ $building->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Floor (filtered by building) --}}
            <div class="mb-3">
                <label class="form-label">Floor</label>
                <select id="floorSelect" name="floor_id" class="form-control" required>
                    <option value="" disabled selected>— Select Floor —</option>
                    @foreach($floors as $floor)
                        <option
                          value="{{ $floor->id }}"
                          data-building-id="{{ $floor->building_id }}"
                          style="display:none;"
                        >{{ $floor->name ?? '—' }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Room Name --}}
            <div class="mb-3">
                <label class="form-label">Room Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Return</a>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

{{-- Filtering script --}}
<script>
    document.getElementById('buildingSelect').addEventListener('change', function() {
        const bId = this.value;
        const floorOptions = document.querySelectorAll('#floorSelect option[data-building-id]');
        // hide all
        floorOptions.forEach(opt => opt.style.display = 'none');
        // show those matching
        floorOptions.forEach(opt => {
            if (opt.getAttribute('data-building-id') === bId) {
                opt.style.display = 'block';
            }
        });
        // reset floor select
        document.getElementById('floorSelect').value = '';
    });
</script>

<style>
    .form-container { max-width:600px; margin:auto; }
</style>
@endsection
