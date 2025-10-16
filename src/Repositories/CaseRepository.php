<?php

namespace App\Repositories;

use PDO;
use DateTime;

class CaseRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO legal_cases (source, title, court, chamber, case_no, decision_no, decision_date, keywords, summary, body, created_at) VALUES (:source, :title, :court, :chamber, :case_no, :decision_no, :decision_date, :keywords, :summary, :body, :created_at)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':source' => $data['source'],
            ':title' => $data['title'],
            ':court' => $data['court'],
            ':chamber' => $data['chamber'],
            ':case_no' => $data['case_no'],
            ':decision_no' => $data['decision_no'],
            ':decision_date' => $data['decision_date'],
            ':keywords' => $data['keywords'] ?? null,
            ':summary' => $data['summary'] ?? null,
            ':body' => $data['body'],
            ':created_at' => (new DateTime())->format('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function search(array $filters, int $limit = 25, int $offset = 0): array
    {
        $conditions = [];
        $params = [];

        if (!empty($filters['q'])) {
            $conditions[] = '(title LIKE :q OR body LIKE :q OR keywords LIKE :q)';
            $params[':q'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['chamber'])) {
            $conditions[] = 'chamber = :chamber';
            $params[':chamber'] = $filters['chamber'];
        }

        if (!empty($filters['court'])) {
            $conditions[] = 'court = :court';
            $params[':court'] = $filters['court'];
        }

        if (!empty($filters['from_date'])) {
            $conditions[] = 'decision_date >= :from_date';
            $params[':from_date'] = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $conditions[] = 'decision_date <= :to_date';
            $params[':to_date'] = $filters['to_date'];
        }

        $sql = 'SELECT * FROM legal_cases';

        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY decision_date DESC LIMIT :limit OFFSET :offset';
        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM legal_cases WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $case = $stmt->fetch();

        return $case ?: null;
    }

    public function suggestRelated(int $id, array $case): array
    {
        $stmt = $this->db->prepare('SELECT id, title, chamber, decision_date FROM legal_cases WHERE id != :id AND chamber = :chamber ORDER BY decision_date DESC LIMIT 5');
        $stmt->execute([
            ':id' => $id,
            ':chamber' => $case['chamber'] ?? '',
        ]);

        return $stmt->fetchAll();
    }

    public function topKeywords(int $limit = 10): array
    {
        $stmt = $this->db->query(
            'SELECT keyword, COUNT(*) as total FROM (
                SELECT TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ",", numbers.n), ",", -1)) AS keyword
                FROM legal_cases
                JOIN (
                    SELECT 1 n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9 UNION ALL SELECT 10
                ) AS numbers
                ON CHAR_LENGTH(keywords) - CHAR_LENGTH(REPLACE(keywords, ",", "")) >= numbers.n - 1
            ) AS keyword_list
            WHERE keyword <> ""
            GROUP BY keyword
            ORDER BY total DESC
            LIMIT ' . (int) $limit
        );

        return $stmt ? $stmt->fetchAll() : [];
    }

    public function dailyIngestStats(int $days = 7): array
    {
        $stmt = $this->db->prepare('SELECT DATE(created_at) as day, COUNT(*) as total FROM legal_cases WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY) GROUP BY day ORDER BY day');
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
