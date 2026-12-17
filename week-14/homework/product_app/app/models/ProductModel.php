<?php
namespace App\Models;

use PDO;

class ProductModel extends Model
{
    public function countFiltered(string $search = '', ?int $categoryId = null): int
    {
        $sql = "SELECT COUNT(*) FROM products p WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND p.name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }
        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function getPaginated(int $limit, int $offset, string $search = '', ?int $categoryId = null): array
    {
        $sql = "
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE 1=1
        ";
        $params = [];

        if ($search !== '') {
            $sql .= " AND p.name LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }
        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        $sql .= " ORDER BY p.id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO products (name, description, price, category_id, image)
            VALUES (:name, :description, :price, :category_id, :image)
        ");
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':price'       => $data['price'],
            ':category_id' => $data['category_id'],
            ':image'       => $data['image'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE products
            SET name        = :name,
                description = :description,
                price       = :price,
                category_id = :category_id,
                image       = :image
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id'          => $id,
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':price'       => $data['price'],
            ':category_id' => $data['category_id'],
            ':image'       => $data['image'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}