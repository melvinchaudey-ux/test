<?php
// app/Models/BookModel.php

class BookModel extends Model
{
    public function getAll(string $search = ''): array
    {
        if ($search) {
            return $this->fetchAll(
                'SELECT b.*, u.nom as creator_nom,
                    COALESCE(AVG(r.note),0) as avg_note,
                    COUNT(DISTINCT r.id) as nb_avis
                 FROM books b
                 LEFT JOIN users u ON b.created_by = u.id
                 LEFT JOIN reviews r ON b.id = r.book_id AND r.visible = 1
                 WHERE b.titre LIKE ? OR b.auteur LIKE ?
                 GROUP BY b.id
                 ORDER BY b.created_at DESC',
                ["%$search%", "%$search%"]
            );
        }
        return $this->fetchAll(
            'SELECT b.*, u.nom as creator_nom,
                COALESCE(AVG(r.note),0) as avg_note,
                COUNT(DISTINCT r.id) as nb_avis
             FROM books b
             LEFT JOIN users u ON b.created_by = u.id
             LEFT JOIN reviews r ON b.id = r.book_id AND r.visible = 1
             GROUP BY b.id
             ORDER BY b.created_at DESC'
        );
    }

    public function findById(int $id): array|false
    {
        return $this->fetchOne(
            'SELECT b.*, u.nom as creator_nom,
                COALESCE(AVG(r.note),0) as avg_note,
                COUNT(DISTINCT r.id) as nb_avis,
                COALESCE(AVG(p.pourcentage),0) as avg_progress
             FROM books b
             LEFT JOIN users u ON b.created_by = u.id
             LEFT JOIN reviews r ON b.id = r.book_id AND r.visible = 1
             LEFT JOIN progress p ON b.id = p.book_id
             WHERE b.id = ?
             GROUP BY b.id',
            [$id]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO books (titre, auteur, description, cover_path, date_debut, date_fin, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $data['titre'], $data['auteur'], $data['description'],
                $data['cover_path'] ?? null,
                $data['date_debut'] ?: null, $data['date_fin'] ?: null,
                $data['created_by']
            ]
        );
        return (int)$this->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE books SET titre=?, auteur=?, description=?, cover_path=COALESCE(?,cover_path),
             date_debut=?, date_fin=? WHERE id=?',
            [
                $data['titre'], $data['auteur'], $data['description'],
                $data['cover_path'] ?? null,
                $data['date_debut'] ?: null, $data['date_fin'] ?: null,
                $id
            ]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM books WHERE id = ?', [$id]);
    }

    public function count(): int
    {
        return (int)$this->fetchOne('SELECT COUNT(*) as cnt FROM books')['cnt'];
    }

    public function getRecent(int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT b.*, COALESCE(AVG(r.note),0) as avg_note
             FROM books b
             LEFT JOIN reviews r ON b.id = r.book_id AND r.visible = 1
             GROUP BY b.id
             ORDER BY b.created_at DESC LIMIT ?',
            [$limit]
        );
    }
}
