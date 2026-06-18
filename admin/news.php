<?php
// admin/news.php - Full CRUD for news articles

$require_role = 'admin';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

$newsObj  = new News();
$message  = '';
$error    = '';
$editItem = null;

// ── Handle POST actions ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action'] ?? '';
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $newsObj->delete($id);
        $message = "Article deleted.";

    } elseif (empty($title) || empty($content)) {
        $error = "Title and content are required.";

    } elseif ($action === 'create') {
        $newsObj->create($title, $content, $_SESSION['user_id']);
        $message = "Article published.";

    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $newsObj->update($id, $title, $content);
        $message = "Article updated.";
    }
}

// Load edit form if ?edit=ID
if (isset($_GET['edit'])) {
    $editItem = $newsObj->getById((int)$_GET['edit']);
}

$articles = $newsObj->getAll();
?>

<div class="container">
    <h1 class="page-title">News &amp; Announcements</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Add / Edit Form -->
    <div class="card">
        <h2 style="font-size:1rem; font-weight:600; color:var(--navy); margin-bottom:1rem;">
            <?= $editItem ? 'Edit Article' : 'Publish New Article' ?>
        </h2>

        <form method="POST">
            <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
            <?php if ($editItem): ?>
                <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required
                       value="<?= htmlspecialchars($editItem['title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" style="min-height:130px;"><?= htmlspecialchars($editItem['content'] ?? '') ?></textarea>
            </div>

            <div style="display:flex; gap:.5rem;">
                <button type="submit" class="btn btn-success">
                    <?= $editItem ? 'Update Article' : 'Publish Article' ?>
                </button>
                <?php if ($editItem): ?>
                    <a href="/admin/news.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Articles list -->
    <div class="card">
        <h2 style="font-size:1rem; font-weight:600; color:var(--navy); margin-bottom:1rem;">
            All Articles (<?= count($articles) ?>)
        </h2>

        <?php if (empty($articles)): ?>
            <p style="color:var(--gray-3);">No articles published yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Published</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $i => $a): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($a['title']) ?></td>
                            <td><?= htmlspecialchars($a['author_name']) ?></td>
                            <td><?= date('M j, Y', strtotime($a['published_at'])) ?></td>
                            <td>
                                <a href="/admin/news.php?edit=<?= $a['id'] ?>"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form method="POST" style="display:inline;"
                                      onsubmit="return confirm('Delete this article?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id"     value="<?= $a['id'] ?>">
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
