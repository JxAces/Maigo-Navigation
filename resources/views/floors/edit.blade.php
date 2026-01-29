@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="form-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Edit Floor</h2>
        <form id="updateForm" action="{{ route('floors.update', $floor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Floor Name</label>
                <input type="text" name="name" class="form-control" value="{{ $floor->name }}" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('floors.index') }}" class="btn btn-secondary">Return</a>
                <button type="button" class="btn btn-primary" onclick="confirmUpdate()">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Update Confirmation Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModalLabel">Confirm Update</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to update <strong>{{ $floor->name }}</strong>?</p>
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
        let updateModal = new bootstrap.Modal(document.getElementById('updateModal'));
        updateModal.show();
    }
</script>

<style>
    .form-container {
        max-width: 600px;
        margin: auto;
    }
</style>
@endsection
