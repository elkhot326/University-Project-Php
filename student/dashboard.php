<?php
// Student home showing enrolled courses

$require_role = 'student';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

$student = new Student();
$enrollment = new Enrollment();
$newsObj = new News();

$enrolled = $enrollment->getByStudent($_SESSION['user_id']);
$latestNews = array_slice($newsObj->getAll(), 0, 3); // Show latest 3 news items
?>

<div class="container">
    <h1 class="page-title">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>

    <!-- Enrolled courses summary card -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= count($enrolled) ?></div>
            <div class="stat-label">Enrolled Courses</div>
        </div>
    </div>

    <!-- My Enrolled Courses -->
    <div class="card">
        <div class="toolbar">
            <h2 style="font-size:1rem; font-weight:600; color:var(--navy);">My Enrolled Courses</h2>
            <a href="/student/courses.php" class="btn btn-primary btn-sm">Browse All Courses</a>
        </div>

        <?php if (empty($enrolled)): ?>
            <p style="color:var(--gray-3);">
                You haven't enrolled in any courses yet.
                <a href="/student/courses.php">Browse available courses →</a>
            </p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Course Name</th>
                            <th>Department</th>
                            <th>Enrolled On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enrolled as $e): ?>
                        <tr>
                            <td><span class="badge badge-blue"><?= htmlspecialchars($e['course_code']) ?></span></td>
                            <td><?= htmlspecialchars($e['course_name']) ?></td>
                            <td><?= htmlspecialchars($e['department_name']) ?></td>
                            <td><?= date('M j, Y', strtotime($e['enrolled_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Latest News -->
    <?php if (!empty($latestNews)): ?>
    <div class="card">
        <div class="toolbar">
            <h2 style="font-size:1rem; font-weight:600; color:var(--navy);">Latest News</h2>
            <a href="/student/news.php" class="btn btn-secondary btn-sm">View All</a>
        </div>

        <?php foreach ($latestNews as $n): ?>
        <div style="border-bottom:1px solid var(--gray-2); padding:.85rem 0;">
            <div style="font-weight:600; color:var(--navy); margin-bottom:.25rem;">
                <?= htmlspecialchars($n['title']) ?>
            </div>
            <div style="font-size:.85rem; color:var(--gray-4);">
                <?= date('M j, Y', strtotime($n['published_at'])) ?> &mdash; <?= htmlspecialchars($n['author_name']) ?>
            </div>
            <p style="margin-top:.4rem; font-size:.9rem; color:var(--text);">
                <?= htmlspecialchars(substr($n['content'], 0, 160)) ?>
                <?= strlen($n['content']) > 160 ? '...' : '' ?>
            </p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
