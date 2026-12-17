<?php
namespace App\Models;

class CategoryModel extends Model
{
    public function getAllWithProductCount(): array
    {
        $sql = "
            SELECT c.*, COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id
            ORDER BY c.name ASC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name, description) VALUES (:name, :description)");
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE categories SET name = :name, description = :description WHERE id = :id");
        return $stmt->execute([
            ':id'          => $id,
            ':name'        => $data['name'],
            ':description' => $data['description'],
        ]);
    }

    public function delete(int $id): bool
    {
        // Foreign key is ON DELETE SET NULL, so linked products become Uncategorized safely
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}