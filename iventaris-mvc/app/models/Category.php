<?php

declare(strict_types=1);

class Category extends Model
{
    protected string $table = 'categories';

    public function all(): array
    {
        $sql = 'SELECT c.*, (SELECT COUNT(*) FROM items i WHERE i.category_id = c.id) AS item_count
                FROM categories c
                ORDER BY c.name ASC, c.id ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO categories (name, description) VALUES (:name, :description)'
        );
        return $stmt->execute([
            ':name' => $data['name'],
            ':description' => $data['description'] ?? '',
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE categories SET name = :name, description = :description WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':description' => $data['description'] ?? '',
        ]);
    }
}