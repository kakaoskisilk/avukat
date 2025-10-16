<?php

namespace App\Repositories;

use PDO;

class NoteRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function listForUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM notes WHERE user_id = :user_id ORDER BY created_at DESC');
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO notes (user_id, title, body, created_at) VALUES (:user_id, :title, :body, NOW())');
        $stmt->execute([
            ':user_id' => $userId,
            ':title' => $data['title'],
            ':body' => $data['body'],
        ]);
    }
}
