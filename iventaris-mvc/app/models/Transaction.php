<?php

declare(strict_types=1);

class Transaction extends Model
{
    protected string $table = 'transactions';

    public function create(array $data): bool
    {
        try {
            $this->db->beginTransaction();

            $insertStmt = $this->db->prepare(
                'INSERT INTO transactions (item_id, user_id, type, quantity, notes)
                 VALUES (:item_id, :user_id, :type, :quantity, :notes)'
            );
            $insertStmt->execute([
                ':item_id' => (int) $data['item_id'],
                ':user_id' => (int) $data['user_id'],
                ':type' => $data['type'],
                ':quantity' => (int) $data['quantity'],
                ':notes' => $data['notes'] ?? null,
            ]);

            $op = ($data['type'] === 'IN') ? '+' : '-';
            $updateStmt = $this->db->prepare(
                "UPDATE items SET quantity = quantity {$op} :quantity WHERE id = :item_id"
            );
            $updateStmt->execute([
                ':quantity' => (int) $data['quantity'],
                ':item_id' => (int) $data['item_id'],
            ]);

            $checkStmt = $this->db->prepare('SELECT quantity FROM items WHERE id = :item_id');
            $checkStmt->execute([':item_id' => (int) $data['item_id']]);
            if ((int) $checkStmt->fetchColumn() < 0) {
                $this->db->rollBack();
                return false;
            }

            $this->db->commit();
            return true;
        } catch (PDOException) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function paginate(int $limit = 10, int $page = 1): array
    {
        $limit = max(1, $limit);
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $total = (int) $this->db->query('SELECT COUNT(*) FROM transactions')->fetchColumn();

        $sql = "SELECT t.*, i.code AS item_code, i.name AS item_name, u.full_name AS user_name
                FROM transactions t
                LEFT JOIN items i ON t.item_id = i.id
                LEFT JOIN users u ON t.user_id = u.id
                ORDER BY t.id DESC
                LIMIT {$limit} OFFSET {$offset}";
        $data = $this->db->query($sql)->fetchAll();

        return [
            'data' => $data,
            'current_page' => $page,
            'total_pages' => (int) ceil($total / $limit),
            'total_data' => $total,
        ];
    }

    public function recent(int $limit = 5): array
    {
        $limit = max(1, $limit);
        $sql = "SELECT t.*, i.code AS item_code, i.name AS item_name, u.full_name AS user_name
                FROM transactions t
                LEFT JOIN items i ON t.item_id = i.id
                LEFT JOIN users u ON t.user_id = u.id
                ORDER BY t.id DESC
                LIMIT {$limit}";
        return $this->db->query($sql)->fetchAll();
    }

    public function todayCount(): int
    {
        $sql = 'SELECT COUNT(*) FROM transactions WHERE DATE(created_at) = CURDATE()';
        return (int) $this->db->query($sql)->fetchColumn();
    }
}