<?php
// app/models/User.php

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Find a user by email address.
     */
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, password, role, created_at
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Find a user by ID.
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, role, created_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Return all users (admin use).
     */
    public function all(): array
    {
        return $this->db
            ->query('SELECT id, name, email, role, created_at FROM users ORDER BY name')
            ->fetchAll();
    }
}
