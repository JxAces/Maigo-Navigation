@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="form-container p-4 bg-white rounded shadow-sm">
        <h2 class="mb-3">Add New Faculty</h2>

        <form action="{{ route('faculties.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Faculty Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Room</label>
                <select name="room_id" class="form-control" required>
                    <option value="">-- Select Room --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('faculties.index') }}" class="btn btn-secondary">Cancel</a>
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
