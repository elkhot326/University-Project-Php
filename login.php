<?php
// Start session before any output or header calls
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load Database class before redirect logic (needed for User class)
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/User.php';

// Redirect if already logged in (must be BEFORE any output)
if (isset($_SESSION['user_id'])) {
    $dest = $_SESSION['user_role'] === 'admin' ? './admin/dashboard.php' : './student/dashboard.php';
    header("Location: $dest");
    exit;
}

$error = '';

// Handle login form submission (BEFORE header.php output)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        $user   = new User();
        $result = $user->login($email, $password);

        if ($result === true) {
            // Redirect based on role (before any output)
            if ($_SESSION['user_role'] === 'admin') {
                header("Location: /admin/dashboard.php");
            } else {
                header("Location: /student/dashboard.php");
            }
            exit;
        } else {
            $error = $result;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2>University Portal</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@university.edu"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Your password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; padding:.7rem;">
                Log In
            </button>
        </form>

        <p class="auth-footer">
            Don't have an account? <a href="/register.php">Register here</a>
        </p>

        <!-- Demo credentials hint -->
        <div class="alert alert-info" style="margin-top:1rem; font-size:.8rem;">
            <strong>Demo Admin:</strong> admin@university.edu / admin123
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
