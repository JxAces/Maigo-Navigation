<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            background-color: #f8f9fa;
        }
        .admin-container {
            display: flex;
            width: 100%;
            height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            padding: 20px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar-menu {
            flex-grow: 1;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px;
            margin: 5px 0;
            border-radius: 5px;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .logout-btn {
            width: 100%;
            background: red;
            color: white;
            text-align: center;
            padding: 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            margin-top: auto;
        }
        .logout-btn:hover {
            background: darkred;
        }
        .content {
            flex-grow: 1;
            margin-left: 250px;
            padding: 30px;
            overflow-y: auto;
            width: calc(100% - 250px);
        }
        .content h2 {
            margin-bottom: 20px;
        }
        .table-container {
            margin-top: 20px;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div>
                <h4 class="text-center">Admin Panel</h4>
                <hr>
                <div class="sidebar-menu">
                    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="{{ route('buildings.index') }}"><i class="fas fa-building"></i> Buildings</a>
                    <!-- <a href="{{ route('floors.index') }}"><i class="fas fa-layer-group"></i> Floors</a> -->
                    <a href="{{ route('faculties.index') }}"><i class="fas fa-chalkboard-teacher"></i> Faculty</a>
                    <a href="{{ route('rooms.index') }}"><i class="fas fa-door-open"></i> Rooms</a>
                    <a href="{{ route('users.index') }}"><i class="fas fa-users"></i> Users</a>
                    <a href="{{ route('logs.index') }}"><i class="fas fa-clipboard-list"></i> Logs</a>
                </div>
            </div>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>

        <!-- Content -->
        <div class="content">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
