<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Laravel App')</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Bootstrap Datepicker CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            height: 100vh;
            background-color: #222;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .sidebar h2 {
            text-align: center;
            color: #00bcd4;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 5px 0;
            border-radius: 4px;
            display: block;
        }

        .sidebar a:hover {
            background-color: #00bcd4;
        }

        /* Masters submenu */
        .submenu {
            margin-left: 15px;
            display: none;
        }

        /* Topbar */
        .topbar {
            background-color: #f8f9fa;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Main content */
        .main {
            flex: 1;
            background: #f1f1f1;
            height: 100vh;
            overflow-y: auto;
        }

        .content {
            padding: 20px;
        }

        button.logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        button.logout:hover {
            background: #b52a37;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>My App</h2>
        <a href="/dashboard">Dashboard</a>
        <a href="/students">Students</a>

        <!-- Masters Dropdown -->
        <a href="javascript:void(0)" id="masters-toggle">Masters ▼</a>
        <div class="submenu" id="masters-menu">
            <a href="/countries">Country</a>
            <a href="/states">State</a>
            <a href="/cities">City</a>
        </div>

        <a href="/settings">Settings</a>
        <a href="/logout">Logout</a>
    </div>

    <!-- Main content -->
    <div class="main">
        <div class="topbar">
            <h3>@yield('page-title', 'Dashboard')</h3>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Bootstrap Datepicker JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <!-- Toggle Masters submenu -->
    <script>
        $(document).ready(function() {
            $('#masters-toggle').on('click', function() {
                $('#masters-menu').slideToggle();
            });
        });
    </script>

    <!-- Page Specific Scripts -->
    @yield('scripts')

</body>
</html>
