<?php
// Handles course enrollment for students

class Enrollment {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Enroll a student in a course (prevents duplicates via UNIQUE KEY)
    public function enroll(int $studentId, int $courseId): bool|string {
        // Check if already enrolled
        $stmt = $this->pdo->prepare(
            "SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?"
        );
        $stmt->execute([$studentId, $courseId]);
        if ($stmt->fetch()) {
            return "You are already enrolled in this course.";
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)"
        );
        return $stmt->execute([$studentId, $courseId]);
    }

    // Get all enrollments for a specific student
    public function getByStudent(int $studentId): array {
        $stmt = $this->pdo->prepare("
            SELECT e.*, c.name AS course_name, c.code AS course_code, d.name AS department_name
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            JOIN departments d ON c.department_id = d.id
            WHERE e.student_id = ?
            ORDER BY e.enrolled_at DESC
        ");
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    // Check if a student is enrolled in a specific course
    public function isEnrolled(int $studentId, int $courseId): bool {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?"
        );
        $stmt->execute([$studentId, $courseId]);
        return (bool) $stmt->fetch();
    }
}
