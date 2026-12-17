<?php
namespace App\Models;

class UserModel extends Model
{
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :u OR email = :e LIMIT 1");
        $stmt->execute([':u' => $identifier, ':e' => $identifier]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsByUsername(string $username, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM users WHERE username = :username";
        $params = [':username' => $username];
        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function existsByEmail(string $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
        $params = [':email' => $email];
        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(string $username, string $email, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (username, email, password)
            VALUES (:username, :email, :password)
        ");
        return $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => $hashedPassword,
        ]);
    }

    public function updateRememberToken(int $userId, ?string $tokenHash): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
        return $stmt->execute([
            ':token' => $tokenHash,
            ':id'    => $userId,
        ]);
    }

    public function findByRememberToken(string $tokenHash): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE remember_token = :token LIMIT 1");
        $stmt->execute([':token' => $tokenHash]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateEmail(int $userId, string $newEmail): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET email = :email WHERE id = :id");
        return $stmt->execute([
            ':email' => $newEmail,
            ':id'    => $userId,
        ]);
    }

    public function updatePassword(int $userId, string $newHashedPassword): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute([
            ':password' => $newHashedPassword,
            ':id'       => $userId,
        ]);
    }
}