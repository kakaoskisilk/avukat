<?php

namespace App\Repositories;

use PDO;
use DateTime;

class SearchLogRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function log(int $userId, string $query, array $filters = []): void
    {
        $stmt = $this->db->prepare('INSERT INTO search_logs (user_id, query, filters, created_at) VALUES (:user_id, :query, :filters, :created_at)');
        $stmt->execute([
            ':user_id' => $userId,
            ':query' => $query,
            ':filters' => json_encode($filters, JSON_UNESCAPED_UNICODE),
            ':created_at' => (new DateTime())->format('Y-m-d H:i:s'),
        ]);
    }

    public function historyForUser(int $userId, int $limit = 50): array
    {
        $stmt = $this->db->prepare('SELECT * FROM search_logs WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function topQueries(int $limit = 10): array
    {
        $stmt = $this->db->query('SELECT query, COUNT(*) as total FROM search_logs GROUP BY query ORDER BY total DESC LIMIT ' . (int) $limit);
        return $stmt ? $stmt->fetchAll() : [];
    }
}
