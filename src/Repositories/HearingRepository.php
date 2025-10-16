<?php

namespace App\Repositories;

use PDO;
use DateTime;

class HearingRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function upcomingForUser(int $userId, int $limit = 20): array
    {
        $stmt = $this->db->prepare('SELECT * FROM hearings WHERE user_id = :user_id ORDER BY hearing_date ASC LIMIT :limit');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(int $userId, array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO hearings (user_id, client_name, case_no, courtroom, hearing_date, notes, created_at) VALUES (:user_id, :client_name, :case_no, :courtroom, :hearing_date, :notes, NOW())');
        $stmt->execute([
            ':user_id' => $userId,
            ':client_name' => $data['client_name'],
            ':case_no' => $data['case_no'],
            ':courtroom' => $data['courtroom'],
            ':hearing_date' => $data['hearing_date'],
            ':notes' => $data['notes'],
        ]);
    }
}
