<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #0f172a;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
        }

        /* AREA KANAN */
        .admin-main {
            margin-left: 260px; /* SAMA dengan width sidebar */
            width: calc(100% - 260px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .admin-navbar {
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            padding: 0 24px;
        }

        /* CONTENT */
        .admin-content {
            flex: 1;
            padding: 24px;
            background: #f8fafc;
        }

        /* CARD */
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,.05);
            padding: 20px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #1e293b;
            color: #fff;
        }

        img {
            max-width: 120px;
            border-radius: 6px;
        }

        /* BUTTON */
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .btn-primary { background: #2563eb; color: #fff; }
        .btn-warning { background: #f59e0b; color: #fff; }
        .btn-danger  { background: #dc2626; color: #fff; }

    </style>
</head>

<body>

@include('admin.layouts.sidebar')

<div class="admin-main">
    @include('admin.layouts.navbar')

    <div class="admin-content">
        @yield('content')
    </div>
</div>

</body>
</html>
