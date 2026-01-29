@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card p-4 shadow-sm">
        <h2 class="mb-4"><i class="fas fa-clipboard-list"></i> System Logs</h2>

        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-3">
                <label>User (Email or Name)</label>
                <input type="text" name="user" class="form-control" value="{{ request('user') }}">
            </div>
            <div class="col-md-3">
                <label>Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label>End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            </div>
        </form>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Timestamp</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $log->message }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center">No logs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $logs->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
