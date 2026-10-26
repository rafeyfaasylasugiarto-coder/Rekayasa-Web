<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background-color: #f4f5f7;
            overflow: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 220px;
            background-color: #212529;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-header {
            padding: 20px 24px;
            font-size: 1.1rem;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu {
            list-style: none;
            padding: 15px 0;
        }

        .sidebar-menu li a {
            display: block;
            padding: 12px 24px;
            color: #a6a6a6;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            color: #ffffff;
        }

        /* Main Content Styling */
        .main-content {
            flex-grow: 1;
            padding: 30px;
            overflow-y: auto;
        }

        /* Dashboard Card/Header */
        .dashboard-header {
            background-color: #ffffff;
            border-radius: 4px;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }

        .dashboard-header h1 {
            font-size: 1.35rem;
            color: #1a202c;
            font-weight: 700;
        }

        .dashboard-header .user-greeting {
            font-size: 0.85rem;
            color: #718096;
        }
    </style>
</head>
<body>

    <!-- Sidebar Left -->
    <aside class="sidebar">
        <div class="sidebar-header">
            Admin Panel
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active">Dashboard</a></li>
            <li><a href="#">Project</a></li>
        </ul>
    </aside>

    <!-- Content Area Right -->
    <main class="main-content">
        <div class="dashboard-header">
            <h1>Dashboard</h1>
            <span class="user-greeting">Halo, Administrator</span>
        </div>
    </main>

</body>
</html>