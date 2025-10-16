<?php

namespace App\Repositories;

use PDO;
use DateTime;

class PaymentRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO payments (user_id, amount, currency, method, status, reference, payload, created_at) VALUES (:user_id, :amount, :currency, :method, :status, :reference, :payload, :created_at)');
        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':amount' => $data['amount'],
            ':currency' => $data['currency'],
            ':method' => $data['method'],
            ':status' => $data['status'],
            ':reference' => $data['reference'],
            ':payload' => json_encode($data['payload'] ?? [], JSON_UNESCAPED_UNICODE),
            ':created_at' => (new DateTime())->format('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE payments SET status = :status WHERE id = :id');
        return $stmt->execute([
            ':status' => $status,
            ':id' => $id,
        ]);
    }

    public function findLatestForUser(int $userId, int $limit = 20): array
    {
        $stmt = $this->db->prepare('SELECT * FROM payments WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function recent(int $limit = 10): array
    {
        $stmt = $this->db->prepare('SELECT payments.*, users.name FROM payments JOIN users ON users.id = payments.user_id ORDER BY payments.created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function monthlyRevenue(): float
    {
        $stmt = $this->db->query('SELECT IFNULL(SUM(amount),0) FROM payments WHERE status = "approved" AND created_at >= DATE_FORMAT(CURDATE(), "%Y-%m-01")');
        return (float) $stmt->fetchColumn();
    }
}
