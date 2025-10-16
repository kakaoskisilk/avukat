<?php

namespace App\Repositories;

use PDO;

class TaskRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function listForUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE user_id = :user_id ORDER BY due_date ASC');
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO tasks (user_id, title, due_date, status, created_at) VALUES (:user_id, :title, :due_date, :status, NOW())');
        $stmt->execute([
            ':user_id' => $userId,
            ':title' => $data['title'],
            ':due_date' => $data['due_date'],
            ':status' => $data['status'],
        ]);
    }

    public function updateStatus(int $taskId, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE tasks SET status = :status WHERE id = :id');
        $stmt->execute([':status' => $status, ':id' => $taskId]);
    }
}
