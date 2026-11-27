<?php

declare(strict_types=1);

class Item extends Model
{
    protected string $table = 'items';

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT i.*, c.name AS category_name
             FROM items i
             LEFT JOIN categories c ON i.category_id = c.id
             WHERE i.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function generateCode(): string
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(code, 4) AS UNSIGNED))
                FROM items
                WHERE code LIKE 'ITM%'";
        $max = $this->db->query($sql)->fetchColumn();
        $next = ($max ? (int) $max : 0) + 1;

        return 'ITM' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO items (code, name, category_id, quantity, unit, price, entry_date, description)
             VALUES (:code, :name, :category_id, :quantity, :unit, :price, :entry_date, :description)'
        );
        return $stmt->execute([
            ':code' => $data['code'],
            ':name' => $data['name'],
            ':category_id' => $data['category_id'],
            ':quantity' => (int) $data['quantity'],
            ':unit' => $data['unit'],
            ':price' => (float) $data['price'],
            ':entry_date' => $data['entry_date'],
            ':description' => $data['description'] ?? '',
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE items
             SET code = :code,
                 name = :name,
                 category_id = :category_id,
                 quantity = :quantity,
                 unit = :unit,
                 price = :price,
                 entry_date = :entry_date,
                 description = :description
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':code' => $data['code'],
            ':name' => $data['name'],
            ':category_id' => $data['category_id'],
            ':quantity' => (int) $data['quantity'],
            ':unit' => $data['unit'],
            ':price' => (float) $data['price'],
            ':entry_date' => $data['entry_date'],
            ':description' => $data['description'] ?? '',
        ]);
    }

    public function paginate(int $limit = 10, int $page = 1, string $search = '', string $categoryId = ''): array
    {
        $limit = max(1, $limit);
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(i.code LIKE :search OR i.name LIKE :search OR c.name LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        if ($categoryId !== '') {
            $where[] = 'i.category_id = :category_id';
            $params[':category_id'] = (int) $categoryId;
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM items i
             LEFT JOIN categories c ON i.category_id = c.id
             {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT i.*, c.name AS category_name
             FROM items i
             LEFT JOIN categories c ON i.category_id = c.id
             {$whereSql}
             ORDER BY i.id DESC
             LIMIT {$limit} OFFSET {$offset}"
        );
        $stmt->execute($params);

        return [
            'data' => $stmt->fetchAll(),
            'current_page' => $page,
            'total_pages' => (int) ceil($total / $limit),
            'total_data' => $total,
        ];
    }

    public function totalItems(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM items')->fetchColumn();
    }

    public function totalStock(): int
    {
        return (int) $this->db->query('SELECT COALESCE(SUM(quantity), 0) FROM items')->fetchColumn();
    }

    public function totalAssetValue(): float
    {
        return (float) $this->db->query('SELECT COALESCE(SUM(quantity * price), 0) FROM items')->fetchColumn();
    }

    public function lowStockCount(int $threshold = 5): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM items WHERE quantity <= :threshold');
        $stmt->execute([':threshold' => $threshold]);
        return (int) $stmt->fetchColumn();
    }

    public function lowStockItems(int $threshold = 5, int $limit = 10): array
    {
        $limit = max(1, $limit);
        $stmt = $this->db->prepare(
            "SELECT i.*, c.name AS category_name
             FROM items i
             LEFT JOIN categories c ON i.category_id = c.id
             WHERE i.quantity <= :threshold
             ORDER BY i.quantity ASC, i.id ASC
             LIMIT {$limit}"
        );
        $stmt->execute([':threshold' => $threshold]);
        return $stmt->fetchAll();
    }
}