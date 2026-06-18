<?php
// Extends User and adds admin-specific features like dashboard statistics

class Admin extends User {
    // Get summary statistics for the admin dashboard
    public function getDashboardStats(): array {
        $stats = [];

        $stats['total_students'] = $this->pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
        $stats['total_departments'] = $this->pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
        $stats['total_courses'] = $this->pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
        $stats['total_enrollments'] = $this->pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();

        return $stats;
    }

    // Get all students (for admin to view)
    public function getAllStudents(): array {
        return $this->pdo->query(
            "SELECT id, name, email, created_at FROM users WHERE role = 'student' ORDER BY created_at DESC"
        )->fetchAll();
    }
}
