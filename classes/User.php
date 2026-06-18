<?php
// User.php - Base class for all user types
// Handles registration, login, and logout

class User {
    protected $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Register a new user (default role: student)
    public function register(string $name, string $email, string $password, string $role = 'student'): bool|string {
        // Check if email already exists
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return "This email is already registered.";
        }

        // Hash the password securely
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$name, $email, $hashedPassword, $role]);

        return true;
    }

    // Log in a user by checking email and password
    public function login(string $email, string $password): bool|string {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verify password against stored hash
        if ($user && password_verify($password, $user['password'])) {
            // Store user info in session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            return true;
        }

        return "Invalid email or password.";
    }

    // Destroy session and redirect to login
    public function logout(): void {
        session_destroy();
        header("Location: /login.php");
        exit;
    }

    // Get a single user by ID
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT id, name, email, role, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Update user profile (name and email)
    public function updateProfile(int $id, string $name, string $email): bool|string {
        // Check email is not taken by another user
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            return "That email is already used by another account.";
        }

        $stmt = $this->pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $stmt->execute([$name, $email, $id]);

        // Update session name as well
        $_SESSION['user_name'] = $name;
        return true;
    }

    // Change the user's password
    public function changePassword(int $id, string $currentPassword, string $newPassword): bool|string {
        $stmt = $this->pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if (!password_verify($currentPassword, $user['password'])) {
            return "Current password is incorrect.";
        }

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed, $id]);

        return true;
    }
}
