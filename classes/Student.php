<?php
// Extends User; student-specific logic lives in Enrollment.php

class Student extends User {

    // Get all courses the student is enrolled in
    public function getEnrolledCourses(int $studentId): array {
        $stmt = $this->pdo->prepare("
            SELECT c.id, c.name, c.code, c.description, d.name AS department_name, e.enrolled_at
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            JOIN departments d ON c.department_id = d.id
            WHERE e.student_id = ?
            ORDER BY e.enrolled_at DESC
        ");
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }
}
