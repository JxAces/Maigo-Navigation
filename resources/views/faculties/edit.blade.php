@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="form-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Edit Faculty</h2>

        <form id="updateForm" action="{{ route('faculties.update', $faculty->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Faculty Name</label>
                <input type="text" name="name" class="form-control" value="{{ $faculty->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Room</label>
                <select name="room_id" class="form-control" required>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ $faculty->room_id == $room->id ? 'selected' : '' }}>
                            {{ $room->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('faculties.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="button" class="btn btn-primary" onclick="confirmUpdate()">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Update Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Update</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to update <strong>{{ $faculty->name }}</strong>?</p>
                <p class="text-warning"><small>Please confirm all information is correct.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" onclick="document.getElementById('updateForm').submit();">Confirm Update</button>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmUpdate() {
        new bootstrap.Modal(document.getElementById('updateModal')).show();
    }
</script>

<style>
    .form-container {
        max-width: 600px;
        margin: auto;
    }
</style>
@endsection
