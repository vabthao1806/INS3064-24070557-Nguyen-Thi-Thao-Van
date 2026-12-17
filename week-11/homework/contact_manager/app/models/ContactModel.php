<?php
namespace App\Models;

class ContactModel extends Model
{
    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM contacts ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM contacts WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO contacts (full_name, email, phone, address)
            VALUES (:full_name, :email, :phone, :address)
        ");
        return $stmt->execute([
            ':full_name' => $data['full_name'],
            ':email'     => $data['email'],
            ':phone'     => $data['phone'],
            ':address'   => $data['address'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE contacts
            SET full_name = :full_name,
                email     = :email,
                phone     = :phone,
                address   = :address
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id'        => $id,
            ':full_name' => $data['full_name'],
            ':email'     => $data['email'],
            ':phone'     => $data['phone'],
            ':address'   => $data['address'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM contacts WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}