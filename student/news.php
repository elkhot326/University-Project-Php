<?php
// View all published news articles

$require_role = 'student';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

$newsObj = new News();
$articles = $newsObj->getAll();
?>

<div class="container">
    <h1 class="page-title">News &amp; Announcements</h1>

    <?php if (empty($articles)): ?>
        <div class="card">
            <p style="color:var(--gray-3);">No news articles have been published yet.</p>
        </div>
    <?php else: ?>
        <?php foreach ($articles as $a): ?>
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:.5rem; margin-bottom:.6rem;">
                <h2 style="font-size:1.1rem; font-weight:700; color:var(--navy);">
                    <?= htmlspecialchars($a['title']) ?>
                </h2>
                <span style="font-size:.8rem; color:var(--gray-3); white-space:nowrap;">
                    <?= date('F j, Y', strtotime($a['published_at'])) ?>
                </span>
            </div>
            <p style="color:var(--gray-4); font-size:.8rem; margin-bottom:.75rem;">
                Published by <?= htmlspecialchars($a['author_name']) ?>
            </p>
            <p style="line-height:1.7; color:var(--text);">
                <?= nl2br(htmlspecialchars($a['content'])) ?>
            </p>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
