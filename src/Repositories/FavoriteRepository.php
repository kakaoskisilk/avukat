<?php

namespace App\Repositories;

use PDO;
use DateTime;

class FavoriteRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function toggle(int $userId, int $caseId): bool
    {
        if ($this->exists($userId, $caseId)) {
            $stmt = $this->db->prepare('DELETE FROM favorites WHERE user_id = :user_id AND case_id = :case_id');
            return $stmt->execute([':user_id' => $userId, ':case_id' => $caseId]);
        }

        $stmt = $this->db->prepare('INSERT INTO favorites (user_id, case_id, created_at) VALUES (:user_id, :case_id, :created_at)');
        return $stmt->execute([
            ':user_id' => $userId,
            ':case_id' => $caseId,
            ':created_at' => (new DateTime())->format('Y-m-d H:i:s'),
        ]);
    }

    public function exists(int $userId, int $caseId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM favorites WHERE user_id = :user_id AND case_id = :case_id');
        $stmt->execute([':user_id' => $userId, ':case_id' => $caseId]);
        return (bool) $stmt->fetchColumn();
    }

    public function list(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT legal_cases.* FROM favorites JOIN legal_cases ON legal_cases.id = favorites.case_id WHERE favorites.user_id = :user_id ORDER BY favorites.created_at DESC');
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
}
