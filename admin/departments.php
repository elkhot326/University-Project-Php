<?php
// admin/departments.php - Full CRUD for departments

$require_role = 'admin';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

$dept    = new Department();
$message = '';
$error   = '';
$editItem = null;

// ── Handle POST actions ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action      = $_POST['action'] ?? '';
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name)) {
        $error = "Department name is required.";
    } else {
        if ($action === 'create') {
            $dept->create($name, $description);
            $message = "Department added successfully.";

        } elseif ($action === 'update') {
            $id = (int)($_POST['id'] ?? 0);
            $dept->update($id, $name, $description);
            $message = "Department updated successfully.";

        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $dept->delete($id);
            $message = "Department deleted.";
        }
    }
}

// Load edit form if ?edit=ID
if (isset($_GET['edit'])) {
    $editItem = $dept->getById((int)$_GET['edit']);
}

// Search
$search = trim($_GET['search'] ?? '');
$departments = $dept->getAll($search);
?>

<div class="container">
    <h1 class="page-title">Departments</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Add / Edit Form -->
    <div class="card">
        <h2 style="font-size:1rem; font-weight:600; color:var(--navy); margin-bottom:1rem;">
            <?= $editItem ? 'Edit Department' : 'Add New Department' ?>
        </h2>

        <form method="POST">
            <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
            <?php if ($editItem): ?>
                <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Department Name</label>
                <input type="text" name="name" required
                       value="<?= htmlspecialchars($editItem['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
            </div>

            <div style="display:flex; gap:.5rem;">
                <button type="submit" class="btn btn-success">
                    <?= $editItem ? 'Update Department' : 'Add Department' ?>
                </button>
                <?php if ($editItem): ?>
                    <a href="/admin/departments.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Search & List -->
    <div class="card">
        <div class="toolbar">
            <h2 style="font-size:1rem; font-weight:600; color:var(--navy);">
                All Departments (<?= count($departments) ?>)
            </h2>
        </div>

        <!-- Search -->
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search departments..."
                   value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search): ?>
                <a href="/admin/departments.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>

        <?php if (empty($departments)): ?>
            <p style="color:var(--gray-3);">No departments found.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($departments as $i => $d): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($d['name']) ?></td>
                            <td><?= htmlspecialchars($d['description'] ?? '—') ?></td>
                            <td><?= date('M j, Y', strtotime($d['created_at'])) ?></td>
                            <td>
                                <!-- Edit -->
                                <a href="/admin/departments.php?edit=<?= $d['id'] ?>"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <!-- Delete (inline form) -->
                                <form method="POST" style="display:inline;"
                                      onsubmit="return confirm('Delete this department? All its courses will also be deleted.');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id"     value="<?= $d['id'] ?>">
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
