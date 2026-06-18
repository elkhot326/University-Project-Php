<?php
// Student can change password

$require_role = 'student';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

$userObj = new User();
$message = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (empty($name) || empty($email)) {
            $error = "Name and email are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } else {
            $result = $userObj->updateProfile($_SESSION['user_id'], $name, $email);
            if ($result === true) {
                $message = "Profile updated successfully.";
            } else {
                $error = $result;
            }
        }

    } elseif ($action === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($current) || empty($new) || empty($confirm)) {
            $error = "All password fields are required.";
        } elseif (strlen($new) < 6) {
            $error = "New password must be at least 6 characters.";
        } elseif ($new !== $confirm) {
            $error = "New passwords do not match.";
        } else {
            $result = $userObj->changePassword($_SESSION['user_id'], $current, $new);
            if ($result === true) {
                $message = "Password changed successfully.";
            } else {
                $error = $result;
            }
        }
    }
}

// Always fetch fresh user data
$user = $userObj->getById($_SESSION['user_id']);
?>

<div class="container">
    <h1 class="page-title">My Profile</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

        <!-- Update Name & Email -->
        <div class="card">
            <h2 style="font-size:1rem; font-weight:600; color:var(--navy); margin-bottom:1rem;">
                Update Profile
            </h2>
            <form method="POST">
                <input type="hidden" name="action" value="update_profile">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required
                            value="<?= htmlspecialchars($user['name']) ?>">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required
                            value="<?= htmlspecialchars($user['email']) ?>">
                </div>
                <div class="form-group" style="color:var(--gray-3); font-size:.8rem;">
                    Role: <strong><?= htmlspecialchars(ucfirst($user['role'])) ?></strong>
                    &nbsp;|&nbsp; Member since: <?= date('M j, Y', strtotime($user['created_at'])) ?>
                </div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>

        <!-- Change Password -->
        <div class="card">
            <h2 style="font-size:1rem; font-weight:600; color:var(--navy); margin-bottom:1rem;">
                Change Password
            </h2>
            <form method="POST">
                <input type="hidden" name="action" value="change_password">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="Min. 6 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-warning">Change Password</button>
            </form>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
