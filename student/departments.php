<?php
// View all departments (read-only)

$require_role = 'student';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

$deptObj = new Department();

// Search
$search = trim($_GET['search'] ?? '');
$departments = $deptObj->getAll($search);
?>

<div class="container">
    <h1 class="page-title">Departments</h1>

    <!-- Search bar -->
    <div class="card" style="padding:1rem 1.5rem;">
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search departments..."
                    value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search): ?>
                <a href="/student/departments.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Departments grid -->
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px,1fr)); gap:1rem;">
        <?php if (empty($departments)): ?>
            <p style="color:var(--gray-3);">No departments found.</p>
        <?php else: ?>
            <?php foreach ($departments as $d): ?>
            <div class="card" style="margin-bottom:0;">
                <div style="font-size:1.1rem; font-weight:700; color:var(--navy); margin-bottom:.4rem;">
                    <?= htmlspecialchars($d['name']) ?>
                </div>
                <p style="color:var(--gray-4); font-size:.875rem;">
                    <?= htmlspecialchars($d['description'] ?? 'No description provided.') ?>
                </p>
                <div style="margin-top:.75rem;">
                    <a href="/student/courses.php?department_id=<?= $d['id'] ?>"
                        class="btn btn-secondary btn-sm">View Courses →</a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
