@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="table-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Faculties</h2>
        <a href="{{ route('faculties.create') }}" class="btn btn-success mb-3">Add New Faculty</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th class="text-center">Faculty Name</th>
                    <th class="text-center">Room</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($faculties as $faculty)
                <tr>
                    <td class="align-middle">{{ $faculty->name }}</td>
                    <td class="align-middle">{{ $faculty->room->name ?? 'N/A' }}</td>
                    <td class="text-center align-middle">
                        <a href="{{ route('faculties.edit', $faculty->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $faculty->id }}, '{{ $faculty->name }}')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="facultyName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(facultyId, facultyName) {
        document.getElementById('facultyName').textContent = facultyName;
        document.getElementById('deleteForm').action = '/faculties/' + facultyId;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endsection
