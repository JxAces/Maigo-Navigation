@extends('layouts.admin')

@section('content')
<div class="container">
    <!-- Toast Notification -->
    @if(session('success'))
    <div class="position-fixed top-0 end-0 p-3" style="z-index:1050">
        <div class="toast align-items-center text-bg-success border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    @endif

    <div class="table-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Buildings</h2>
        <a href="{{ route('buildings.create') }}" class="btn custom-btn-success mb-3">Add New Building</a>

        <table class="table table-bordered table-striped">
            <thead class="custom-thead">
                <tr>
                    <th class="text-center">Image</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Description</th>
                    <th class="text-center actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($buildings as $building)
                <tr>
                    <td class="text-center">
                        @if($building->image)
                            <img src="{{ asset('storage/' . $building->image) }}" class="img-fluid full-image">
                        @else
                            <p>No Image</p>
                        @endif
                    </td>
                    <td class="align-middle">{{ $building->name }}</td>
                    <td class="align-middle">
                        <div class="description-box">{{ $building->description }}</div>
                    </td>
                    <td class="text-center align-middle actions-col">
                        <a href="{{ route('buildings.edit', $building->id) }}" class="btn custom-btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button class="btn custom-btn-danger btn-sm"
                                onclick="confirmDelete({{ $building->id }}, '{{ $building->name }}')">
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
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" id="deleteForm">
        @csrf
        @method('DELETE')

        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          Are you sure you want to delete the building: <strong id="buildingName"></strong>?
        </div>

        <div class="modal-footer">
          <button type="button" class="btn custom-btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn custom-btn-danger">Yes, Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
  function confirmDelete(id, name) {
    document.getElementById('deleteForm').action = '/buildings/' + id;
    document.getElementById('buildingName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
  }
</script>

<style>
  /* Container */
  .table-container {
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  }

  /* Force fixed table layout so column widths are respected */
  .table {
    table-layout: fixed;
  }

  /* Image Column: always 250px wide */
  .table thead th:first-child,
  .table tbody td:first-child {
    width: 250px;
  }

  /* Actions Column: fixed width, no wrapping */
  .actions-col {
    width: 160px;
    white-space: nowrap;
  }

  /* Building Image: exactly 250×250 */
  .full-image {
    width: 250px !important;
    height: 250px !important;
    object-fit: cover;
    border-radius: 5px;
  }

  /* Description box scrolls if too tall */
  .description-box {
    max-height: 120px;    /* adjust as needed */
    overflow-y: auto;
    padding: 5px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    background: #fafafa;
  }

  /* Table header styling */
  .table thead th {
    text-align: center;
    vertical-align: middle;
    background-color: #343a40;
    color: #ffffff;
  }

  /* Table cells vertical alignment */
  .table tbody td {
    vertical-align: middle;
  }

  /* Small button spacing */
  .btn-sm {
    margin-right: 5px;
  }

  /* Primary button */
  .custom-btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    color: #ffffff;
    border-radius: 5px;
  }
  .custom-btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
  }

  /* Danger button */
  .custom-btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    color: #ffffff;
    border-radius: 5px;
  }
  .custom-btn-danger:hover {
    background-color: #c82333;
    border-color: #bd2130;
  }

  /* Success button */
  .custom-btn-success {
    background-color: #28a745;
    border-color: #28a745;
    color: #ffffff;
    border-radius: 5px;
  }
  .custom-btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
  }

  /* Secondary button */
  .custom-btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
    color: #ffffff;
    border-radius: 5px;
  }
  .custom-btn-secondary:hover {
    background-color: #5a6268;
    border-color: #545b62;
  }

  /* Modal rounding */
  .modal .modal-content {
    border-radius: 10px;
  }
</style>

@endsection
