<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Task
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(array $data): ?int
    {
        $sql = "INSERT INTO tasks (user_id, title, description, status) 
                VALUES (:user_id, :title, :description, :status) 
                RETURNING id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':title' => $data['title'],
            ':description' => $data['description'] ?? '',
            ':status' => $data['status'] ?? 'pending'
        ]);

        $result = $stmt->fetch();
        return $result['id'] ?? null;
    }

    public function findByUserId(int $userId, ?string $status = null): array
    {
        $sql = "SELECT id, user_id, title, description, status, created_at, updated_at 
                FROM tasks 
                WHERE user_id = :user_id";
        
        $params = [':user_id' => $userId];

        if ($status !== null) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT id, user_id, title, description, status, created_at, updated_at 
                FROM tasks 
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $task = $stmt->fetch();
        return $task ?: null;
    }

    public function existsTitleForUser(int $userId, string $title, ?int $excludeId = null): bool
    {
        $sql = "SELECT 1 FROM tasks WHERE user_id = :user_id AND lower(title) = lower(:title)";
        $params = [':user_id' => $userId, ':title' => $title];

        if ($excludeId !== null) {
            $sql .= " AND id <> :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (bool) $stmt->fetchColumn();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [':id' => $id];

        if (isset($data['title'])) {
            $fields[] = "title = :title";
            $params[':title'] = $data['title'];
        }

        if (isset($data['description'])) {
            $fields[] = "description = :description";
            $params[':description'] = $data['description'];
        }

        if (isset($data['status'])) {
            $fields[] = "status = :status";
            $params[':status'] = $data['status'];
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE tasks SET " . implode(', ', $fields) . " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM tasks WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
