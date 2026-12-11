<?php
$require_role = 'student'; // Authorization
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

// عشان اتواصل مع الداتا بيز models اسمهم
$courseObj = new Course();
$deptObj = new Department();
$enrollment = new Enrollment();

$message = '';
$error = '';


// Handle enrollment POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $courseId = (int)$_POST['course_id'];
    $result   = $enrollment->enroll($_SESSION['user_id'], $courseId);

    if ($result === true) {
        $message = "You have successfully enrolled in the course!";
    } else {
        $error = $result;
    }
}

// Search + filter
$search     = trim($_GET['search'] ?? '');
$filterDept = (int)($_GET['department_id'] ?? 0);
$courses     = $courseObj->getAll($search, $filterDept);
$departments = $deptObj->getAll();
?>

<div class="container">
    <h1 class="page-title">Available Courses</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Search + filter bar -->
    <div class="card" style="padding:1rem 1.5rem;">
        <form method="GET" style="display:flex; gap:.5rem; flex-wrap:wrap;">
            <input type="text" name="search" placeholder="Search by name or code..."
                    value="<?= htmlspecialchars($search) ?>" style="flex:1; min-width:200px;">
            <select name="department_id" style="width:220px;">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= $filterDept == $d['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($search || $filterDept): ?>
                <a href="/student/courses.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Courses list -->
    <div class="card">
        <h2 style="font-size:1rem; font-weight:600; color:var(--navy); margin-bottom:1rem;">
            Courses (<?= count($courses) ?>)
        </h2>

        <?php if (empty($courses)): ?>
            <p style="color:var(--gray-3);">No courses found.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $c): ?>
                        <?php $alreadyEnrolled = $enrollment->isEnrolled($_SESSION['user_id'], $c['id']); ?>
                        <tr>
                            <td><span class="badge badge-blue"><?= htmlspecialchars($c['code']) ?></span></td>
                            <td><?= htmlspecialchars($c['name']) ?></td>
                            <td><?= htmlspecialchars($c['department_name']) ?></td>
                            <td style="color:var(--gray-4); font-size:.85rem;">
                                <?= htmlspecialchars(substr($c['description'] ?? '', 0, 80)) ?>
                                <?= strlen($c['description'] ?? '') > 80 ? '...' : '' ?>
                            </td>
                            <td>
                                <?php if ($alreadyEnrolled): ?>
                                    <span class="badge badge-green">✓ Enrolled</span>
                                <?php else: ?>
                                    <form method="POST">
                                        <input type="hidden" name="course_id" value="/">
                                        <button type="submit" class="btn btn-primary btn-sm">Enroll</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
