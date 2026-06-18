<?php
// Full CRUD for courses

class Course {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Get all courses, with optional search and department filter
    public function getAll(string $search = '', int $departmentId = 0): array {
        $sql = "SELECT c.*, d.name AS department_name FROM courses c JOIN departments d ON c.department_id = d.id WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (c.name LIKE ? OR c.code LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        if ($departmentId > 0) {
            $sql .= " AND c.department_id = ?";
            $params[] = $departmentId;
        }

        $sql .= " ORDER BY c.name ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Get a single course by ID
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare(
            "SELECT c.*, d.name AS department_name FROM courses c JOIN departments d ON c.department_id = d.id WHERE c.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Add a new course
    public function create(string $name, string $code, string $description, int $departmentId): bool|string {
        // Check for duplicate course code
        $stmt = $this->pdo->prepare("SELECT id FROM courses WHERE code = ?");
        $stmt->execute([$code]);
        if ($stmt->fetch()) {
            return "A course with this code already exists.";
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO courses (name, code, description, department_id) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$name, $code, $description, $departmentId]);
    }

    // Update an existing course
    public function update(int $id, string $name, string $code, string $description, int $departmentId): bool|string {
        // Check for duplicate code on a different course
        $stmt = $this->pdo->prepare("SELECT id FROM courses WHERE code = ? AND id != ?");
        $stmt->execute([$code, $id]);
        if ($stmt->fetch()) {
            return "Another course already has this code.";
        }

        $stmt = $this->pdo->prepare(
            "UPDATE courses SET name = ?, code = ?, description = ?, department_id = ? WHERE id = ?"
        );
        return $stmt->execute([$name, $code, $description, $departmentId, $id]);
    }

    // Delete a course
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM courses WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
