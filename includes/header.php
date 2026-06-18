<?php
// header.php - Included at the top of every page
// Sets up session, loads all classes, and renders the navbar

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load classes in dependency order
$classesDir = __DIR__ . '/../classes/';

// Load base classes first
require_once $classesDir . 'Database.php';
require_once $classesDir . 'User.php';

// Load dependent classes
$dependentClasses = ['Admin', 'Student', 'Course', 'Department', 'Enrollment', 'News'];
foreach ($dependentClasses as $class) {
    $file = $classesDir . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
}

$isLoggedIn  = isset($_SESSION['user_id']);
$currentRole = $_SESSION['user_role'] ?? '';
$currentName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Portal</title>
    <style>
        /* Reset & Base */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #1a2744;
            --blue: #2563eb;
            --sky: #eff6ff;
            --green: #16a34a;
            --red: #dc2626;
            --amber: #d97706;
            --gray-1: #f8fafc;
            --gray-2: #e2e8f0;
            --gray-3: #94a3b8;
            --gray-4: #475569;
            --text: #1e293b;
            --white: #ffffff;
            --radius: 8px;
            --shadow: 0 1px 3px rgba(0,0,0,.12), 0 1px 2px rgba(0,0,0,.08);
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--gray-1);
            color: var(--text);
            min-height: 100vh;
        }

        /* Navbar */
        nav {
            background: var(--navy);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
        }

        .nav-brand {
            color: var(--white);
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: .3px;
        }

        .nav-links { display: flex; align-items: center; gap: .25rem; }

        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            padding: .45rem .8rem;
            border-radius: var(--radius);
            font-size: .875rem;
            transition: background .15s, color .15s;
        }

        .nav-links a:hover, .nav-links a.active {
            background: rgba(255,255,255,.12);
            color: var(--white);
        }

        .nav-links a.nav-logout {
            color: #fca5a5;
        }

        .nav-links a.nav-logout:hover {
            background: rgba(220,38,38,.2);
            color: #fecaca;
        }

        .nav-user {
            color: #94a3b8;
            font-size: .8rem;
            margin-right: .5rem;
        }

        /* Container */
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }

        /* Page Title */
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 1.5rem;
        }

        /* Cards */
        .card {
            background: var(--white);
            border: 1px solid var(--gray-2);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--gray-2);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            box-shadow: var(--shadow);
        }

        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--blue);
        }

        .stat-card .stat-label {
            font-size: .85rem;
            color: var(--gray-4);
            margin-top: .2rem;
        }

        /* Tables */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .9rem;
        }

        th {
            background: var(--sky);
            color: var(--navy);
            font-weight: 600;
            text-align: left;
            padding: .75rem 1rem;
            border-bottom: 2px solid var(--gray-2);
        }

        td {
            padding: .7rem 1rem;
            border-bottom: 1px solid var(--gray-2);
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--sky); }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: .45rem .9rem;
            font-size: .85rem;
            font-weight: 500;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            text-decoration: none;
            transition: opacity .15s;
        }

        .btn:hover { opacity: .88; }

        .btn-primary { background: var(--blue);  color: var(--white); }
        .btn-success { background: var(--green); color: var(--white); }
        .btn-danger { background: var(--red);   color: var(--white); }
        .btn-warning { background: var(--amber); color: var(--white); }
        .btn-secondary{ background: var(--gray-2);color: var(--gray-4);}
        .btn-sm { padding: .3rem .65rem; font-size: .8rem; }

        /* Forms */
        .form-group { margin-bottom: 1rem; }

        label {
            display: block;
            font-size: .85rem;
            font-weight: 500;
            color: var(--gray-4);
            margin-bottom: .35rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: .55rem .85rem;
            font-size: .9rem;
            border: 1px solid var(--gray-2);
            border-radius: var(--radius);
            background: var(--white);
            color: var(--text);
            transition: border-color .15s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        textarea { resize: vertical; min-height: 90px; }

        /* Alerts */
        .alert {
            padding: .75rem 1rem;
            border-radius: var(--radius);
            margin-bottom: 1rem;
            font-size: .9rem;
        }

        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .alert-info { background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }

        /* Search bar */
        .search-bar {
            display: flex;
            gap: .5rem;
            margin-bottom: 1rem;
        }

        .search-bar input { flex: 1; }

        /* Toolbar (heading + action button) */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
            gap: .5rem;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: .2rem .55rem;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 600;
        }

        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-green { background: #dcfce7; color: #15803d; }

        /* Auth pages */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--navy) 0%, #1e40af 100%);
        }

        .auth-card {
            background: var(--white);
            border-radius: 12px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,.2);
        }

        .auth-card h2 {
            text-align: center;
            color: var(--navy);
            margin-bottom: 1.75rem;
            font-size: 1.4rem;
        }

        .auth-card .auth-logo {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: .75rem;
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.25rem;
            font-size: .875rem;
            color: var(--gray-3);
        }

        .auth-footer a { color: var(--blue); text-decoration: none; }
    </style>
</head>
<body>

<?php if ($isLoggedIn): ?>
<nav>
    <a href="/" class="nav-brand">University Portal</a>
    <div class="nav-links">
        <?php if ($currentRole === 'admin'): ?>
            <a href="/admin/dashboard.php">Dashboard</a>
            <a href="/admin/departments.php">Departments</a>
            <a href="/admin/courses.php">Courses</a>
            <a href="/admin/news.php">News</a>
        <?php else: ?>
            <a href="/student/dashboard.php">Dashboard</a>
            <a href="/student/departments.php">Departments</a>
            <a href="/student/courses.php">Courses</a>
            <a href="/student/news.php">News</a>
            <a href="/student/profile.php">Profile</a>
        <?php endif; ?>

        <span class="nav-user"><?= htmlspecialchars($currentName) ?></span>
        <a href="/logout.php" class="nav-logout">Logout</a>
    </div>
</nav>
<?php endif; ?>
