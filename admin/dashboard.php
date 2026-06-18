<?php
// admin/dashboard.php - Admin home with statistics

$require_role = 'admin';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

$admin = new Admin();
$stats = $admin->getDashboardStats();
$students = $admin->getAllStudents();
?>

<div class="container">
    <h1 class="page-title">Admin Dashboard</h1>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_students'] ?></div>
            <div class="stat-label">Total Students</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_departments'] ?></div>
            <div class="stat-label">Departments</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_courses'] ?></div>
            <div class="stat-label">Courses</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_enrollments'] ?></div>
            <div class="stat-label">Enrollments</div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card">
        <div class="toolbar">
            <h2 style="font-size:1.1rem; color:var(--navy);">Quick Actions</h2>
        </div>
        <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
            <a href="/admin/departments.php" class="btn btn-primary">Manage Departments</a>
            <a href="/admin/courses.php" class="btn btn-primary">Manage Courses</a>
            <a href="/admin/news.php" class="btn btn-primary">Manage News</a>
        </div>
    </div>

    <!-- Registered Students -->
    <div class="card">
        <h2 style="font-size:1.1rem; color:var(--navy); margin-bottom:1rem;">Registered Students</h2>

        <?php if (empty($students)): ?>
            <p style="color:var(--gray-3);">No students registered yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $i => $s): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($s['name']) ?></td>
                            <td><?= htmlspecialchars($s['email']) ?></td>
                            <td><?= date('M j, Y', strtotime($s['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
