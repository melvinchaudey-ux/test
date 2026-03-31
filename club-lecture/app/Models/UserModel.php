<?php
// app/Models/UserModel.php

class UserModel extends Model
{
    public function findByEmail(string $email): array|false
    {
        return $this->fetchOne('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public function findById(int $id): array|false
    {
        return $this->fetchOne('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public function create(string $nom, string $email, string $password): int
    {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->execute(
            'INSERT INTO users (nom, email, password_hash) VALUES (?, ?, ?)',
            [$nom, $email, $hash]
        );
        return (int)$this->lastInsertId();
    }

    public function getAll(): array
    {
        return $this->fetchAll(
            'SELECT id, nom, email, role, statut, created_at FROM users ORDER BY created_at DESC'
        );
    }

    public function updateRole(int $id, string $role): bool
    {
        return $this->execute('UPDATE users SET role = ? WHERE id = ?', [$role, $id]);
    }

    public function updateStatut(int $id, string $statut): bool
    {
        return $this->execute('UPDATE users SET statut = ? WHERE id = ?', [$statut, $id]);
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM users WHERE id = ?', [$id]);
    }

    public function count(): int
    {
        return (int)$this->fetchOne('SELECT COUNT(*) as cnt FROM users')['cnt'];
    }
}
