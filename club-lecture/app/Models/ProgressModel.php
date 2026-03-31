<?php
// app/Models/ProgressModel.php

class ProgressModel extends Model
{
    public function get(int $userId, int $bookId): array|false
    {
        return $this->fetchOne(
            'SELECT * FROM progress WHERE user_id = ? AND book_id = ?',
            [$userId, $bookId]
        );
    }

    public function getByUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT p.*, b.titre, b.auteur, b.cover_path
             FROM progress p
             JOIN books b ON p.book_id = b.id
             WHERE p.user_id = ?
             ORDER BY p.updated_at DESC',
            [$userId]
        );
    }

    public function upsert(int $userId, int $bookId, int $pourcentage): bool
    {
        $pourcentage = max(0, min(100, $pourcentage));
        return $this->execute(
            'INSERT INTO progress (book_id, user_id, pourcentage)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE pourcentage = VALUES(pourcentage), updated_at = NOW()',
            [$bookId, $userId, $pourcentage]
        );
    }

    public function getAvgByBook(int $bookId): float
    {
        $row = $this->fetchOne(
            'SELECT COALESCE(AVG(pourcentage), 0) as avg FROM progress WHERE book_id = ?',
            [$bookId]
        );
        return round((float)$row['avg'], 1);
    }
}
