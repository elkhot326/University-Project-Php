<?php
// Full CRUD for news articles

class News {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Get all news articles (newest first)
    public function getAll(): array {
        return $this->pdo->query("
            SELECT n.*, u.name AS author_name
            FROM news n
            JOIN users u ON n.created_by = u.id
            ORDER BY n.published_at DESC
        ")->fetchAll();
    }

    // Get a single news article by ID
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("
            SELECT n.*, u.name AS author_name
            FROM news n
            JOIN users u ON n.created_by = u.id
            WHERE n.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Create a news article
    public function create(string $title, string $content, int $createdBy): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO news (title, content, created_by) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$title, $content, $createdBy]);
    }

    // Update a news article
    public function update(int $id, string $title, string $content): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE news SET title = ?, content = ? WHERE id = ?"
        );
        return $stmt->execute([$title, $content, $id]);
    }

    // Delete a news article
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM news WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
