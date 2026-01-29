@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="form-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Add New Floor</h2>
        <form action="{{ route('floors.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Floor Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('floors.index') }}" class="btn btn-secondary">Return</a>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<style>
    .form-container {
        max-width: 600px;
        margin: auto;
    }
</style>
@endsection
