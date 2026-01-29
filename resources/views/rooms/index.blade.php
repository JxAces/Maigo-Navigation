@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="table-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Rooms</h2>
        <a href="{{ route('rooms.create') }}" class="btn btn-success mb-3">Add New Room</a>

        <table class="table table-bordered table-striped table-fixed-layout">
            <thead class="table-dark">
                <tr>
                    <th style="width: 20%;">Building</th>
                    <th style="width: 15%;">Floor</th>
                    <th style="width: 20%;">Room Name</th>
                    <th style="width: 30%;">Description</th>
                    <th style="width: 15%;" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                <tr style="height: 80px;">
                    <td>{{ $room->building->name }}</td>
                    <td>{{ optional($room->floor)->name ?? '—' }}</td>
                    <td>{{ $room->name }}</td>
                    <td>{{ $room->description }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" title="Delete"
                                onclick="confirmDelete({{ $room->id }}, '{{ $room->name }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                            <a href="#" class="btn btn-info btn-sm" title="View Faculties"
                                onclick="showFacultiesModal({{ $room->id }})">
                                <i class="fas fa-users"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="roomName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Faculties Modal -->
<div class="modal fade" id="facultiesModal" tabindex="-1" aria-labelledby="facultiesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Room Faculties</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul id="facultiesList" class="list-group mb-3">
                    <!-- Filled by JS -->
                </ul>
                <a href="{{ route('faculties.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Faculty
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(roomId, roomName) {
        let form = document.getElementById('deleteForm');
        form.action = '/rooms/' + roomId;
        document.getElementById('roomName').textContent = roomName;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    const roomFaculties = @json($rooms->mapWithKeys(fn($r) => [$r->id => $r->faculties->pluck('name')]));

    function showFacultiesModal(roomId) {
        const faculties = roomFaculties[roomId] || [];
        const list = document.getElementById('facultiesList');
        list.innerHTML = '';

        if (faculties.length === 0) {
            list.innerHTML = '<li class="list-group-item text-muted">No faculty assigned to this room.</li>';
        } else {
            faculties.forEach(name => {
                const li = document.createElement('li');
                li.className = 'list-group-item';
                li.textContent = name;
                list.appendChild(li);
            });
        }

        new bootstrap.Modal(document.getElementById('facultiesModal')).show();
    }
</script>

<style>
    .table-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .table-fixed-layout {
        table-layout: fixed;
        width: 100%;
    }

    .table-fixed-layout th,
    .table-fixed-layout td {
        word-wrap: break-word;
        text-align: center;
        vertical-align: middle;
    }
</style>
@endsection
