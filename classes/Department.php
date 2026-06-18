<?php
// Department.php - Full CRUD for departments

class Department {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Get all departments (optionally search by name)
    public function getAll(string $search = ''): array {
        if ($search !== '') {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM departments WHERE name LIKE ? ORDER BY name ASC"
            );
            $stmt->execute(['%' . $search . '%']);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM departments ORDER BY name ASC");
        }
        return $stmt->fetchAll();
    }

    // Get a single department by ID
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM departments WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Add a new department
    public function create(string $name, string $description): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO departments (name, description) VALUES (?, ?)"
        );
        return $stmt->execute([$name, $description]);
    }

    // Update an existing department
    public function update(int $id, string $name, string $description): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE departments SET name = ?, description = ? WHERE id = ?"
        );
        return $stmt->execute([$name, $description, $id]);
    }

    // Delete a department (cascades to courses via FK)
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM departments WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
