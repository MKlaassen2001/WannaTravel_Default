<?php
// src/Models/UserRepository.php

declare(strict_types=1);

final class UserRepository {
    private \PDO $db;
    public function __construct(\PDO $db) { $this->db = $db; }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare('SELECT * FROM accounts WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $email, string $passwordHash): int {
        $stmt = $this->db->prepare('INSERT INTO accounts (email, password) VALUES (?, ?)');
        $stmt->execute([$email, $passwordHash]);
        return (int) $this->db->lastInsertId();
    }

    public function logAttempt(string $email, string $ip, bool $success): void {
        $stmt = $this->db->prepare('INSERT INTO login_attempts (email, ip, success) VALUES (?, ?, ?)');
        $stmt->execute([$email, $ip, $success]);
    }

    public function countRecentFailures(string $email, string $ip, int $minutes = 10): int {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND success = 0
            AND attempted_at >= (NOW() - INTERVAL ? MINUTE)'
        );
        $stmt->execute([$email, $ip, $minutes]);
        return (int) $stmt->fetchColumn();
    }
}
?>