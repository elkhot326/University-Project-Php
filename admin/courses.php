<?php
// admin/courses.php - Full CRUD for courses

$require_role = 'admin';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

$courseObj = new Course();
$deptObj   = new Department();
$message   = '';
$error     = '';
$editItem  = null;

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $code = strtoupper(trim($_POST['code'] ?? ''));
    $description  = trim($_POST['description'] ?? '');
    $departmentId = (int)($_POST['department_id'] ?? 0);

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $courseObj->delete($id);
        $message = "Course deleted.";

    } elseif (empty($name) || empty($code) || $departmentId === 0) {
        $error = "Name, code, and department are required.";

    } elseif ($action === 'create') {
        $result = $courseObj->create($name, $code, $description, $departmentId);
        if ($result === true) {
            $message = "Course added successfully.";
        } else {
            $error = $result;
        }

    } elseif ($action === 'update') {
        $id     = (int)($_POST['id'] ?? 0);
        $result = $courseObj->update($id, $name, $code, $description, $departmentId);
        if ($result === true) {
            $message = "Course updated successfully.";
        } else {
            $error = $result;
        }
    }
}

// Load edit form if ?edit=ID
if (isset($_GET['edit'])) {
    $editItem = $courseObj->getById((int)$_GET['edit']);
}

// Search + filter
$search = trim($_GET['search'] ?? '');
$filterDept = (int)($_GET['department_id'] ?? 0);
$courses = $courseObj->getAll($search, $filterDept);
$departments = $deptObj->getAll();
?>

<div class="container">
    <h1 class="page-title">Courses</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Add / Edit Form -->
    <div class="card">
        <h2 style="font-size:1rem; font-weight:600; color:var(--navy); margin-bottom:1rem;">
            <?= $editItem ? 'Edit Course' : 'Add New Course' ?>
        </h2>

        <form method="POST">
            <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
            <?php if ($editItem): ?>
                <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
            <?php endif; ?>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label>Course Name</label>
                    <input type="text" name="name" required
                            value="<?= htmlspecialchars($editItem['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Course Code</label>
                    <input type="text" name="code" required placeholder="e.g. CS101"
                            value="<?= htmlspecialchars($editItem['code'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Department</label>
                <select name="department_id" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['id'] ?>"
                            <?= (isset($editItem) && $editItem['department_id'] == $d['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
            </div>

            <div style="display:flex; gap:.5rem;">
                <button type="submit" class="btn btn-success">
                    <?= $editItem ? 'Update Course' : 'Add Course' ?>
                </button>
                <?php if ($editItem): ?>
                    <a href="/admin/courses.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Search, Filter & List -->
    <div class="card">
        <div class="toolbar">
            <h2 style="font-size:1rem; font-weight:600; color:var(--navy);">
                All Courses (<?= count($courses) ?>)
            </h2>
        </div>

        <!-- Search + department filter -->
        <form method="GET" style="display:flex; gap:.5rem; flex-wrap:wrap; margin-bottom:1rem;">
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
                <a href="/admin/courses.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>

        <?php if (empty($courses)): ?>
            <p style="color:var(--gray-3);">No courses found.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $i => $c): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><span class="badge badge-blue"><?= htmlspecialchars($c['code']) ?></span></td>
                            <td><?= htmlspecialchars($c['name']) ?></td>
                            <td><?= htmlspecialchars($c['department_name']) ?></td>
                            <td>
                                <a href="/admin/courses.php?edit=<?= $c['id'] ?>"
                                    class="btn btn-warning btn-sm">Edit</a>

                                <form method="POST" style="display:inline;"
                                        onsubmit="return confirm('Delete this course?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id"     value="<?= $c['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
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
