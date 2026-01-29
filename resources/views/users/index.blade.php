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
        <h2 class="mb-3">Users</h2>
        <a href="{{ route('users.create') }}" class="btn btn-success mb-3">
            <i class="fas fa-user-plus"></i> Add New User
        </a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th class="text-center">Name</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="align-middle">{{ $user->name }}</td>
                    <td class="align-middle">{{ $user->email }}</td>
                    <td class="text-center align-middle">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-user-edit"></i> Edit
                        </a>
                        <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('users.partials.delete-modal')

<script>
    function confirmDelete(userId, userName) {
        let form = document.getElementById('deleteForm');
        form.action = '/users/' + userId;
        document.getElementById('userName').textContent = userName;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endsection
