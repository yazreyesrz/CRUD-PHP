<?php

class Note {
    public function __construct(private PDO $pdo) {}

    public function all(): array {
        $stmt = $this->pdo->query("SELECT * FROM notes ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM notes WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $title, string $content): bool {
        $stmt = $this->pdo->prepare("INSERT INTO notes (title, content) VALUES (?, ?)");
        return $stmt->execute([$title, $content]);
    }

    public function update(int $id, string $title, string $content): bool {
        $stmt = $this->pdo->prepare("UPDATE notes SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([$title, $content, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM notes WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
