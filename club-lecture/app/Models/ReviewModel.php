<?php
// app/Models/ReviewModel.php

class ReviewModel extends Model
{
    public function getByBook(int $bookId): array
    {
        return $this->fetchAll(
            'SELECT r.*, u.nom as user_nom
             FROM reviews r
             JOIN users u ON r.user_id = u.id
             WHERE r.book_id = ? AND r.visible = 1
             ORDER BY r.created_at DESC',
            [$bookId]
        );
    }

    public function getAllByBook(int $bookId): array
    {
        return $this->fetchAll(
            'SELECT r.*, u.nom as user_nom
             FROM reviews r
             JOIN users u ON r.user_id = u.id
             WHERE r.book_id = ?
             ORDER BY r.created_at DESC',
            [$bookId]
        );
    }

    public function findByUserAndBook(int $userId, int $bookId): array|false
    {
        return $this->fetchOne(
            'SELECT * FROM reviews WHERE user_id = ? AND book_id = ?',
            [$userId, $bookId]
        );
    }

    public function findById(int $id): array|false
    {
        return $this->fetchOne('SELECT * FROM reviews WHERE id = ?', [$id]);
    }

    public function create(int $userId, int $bookId, int $note, string $commentaire): int
    {
        $this->execute(
            'INSERT INTO reviews (book_id, user_id, note, commentaire) VALUES (?, ?, ?, ?)',
            [$bookId, $userId, $note, $commentaire]
        );
        return (int)$this->lastInsertId();
    }

    public function update(int $id, int $note, string $commentaire): bool
    {
        return $this->execute(
            'UPDATE reviews SET note=?, commentaire=?, updated_at=NOW() WHERE id=?',
            [$note, $commentaire, $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM reviews WHERE id = ?', [$id]);
    }

    public function toggleVisibility(int $id): bool
    {
        return $this->execute(
            'UPDATE reviews SET visible = IF(visible=1,0,1) WHERE id=?',
            [$id]
        );
    }

    public function count(): int
    {
        return (int)$this->fetchOne('SELECT COUNT(*) as cnt FROM reviews')['cnt'];
    }
}
