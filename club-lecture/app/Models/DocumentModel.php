<?php
// app/Models/DocumentModel.php

class DocumentModel extends Model
{
    public function getByBook(int $bookId): array
    {
        return $this->fetchAll(
            'SELECT d.*, u.nom as uploader_nom
             FROM documents d
             JOIN users u ON d.uploaded_by = u.id
             WHERE d.book_id = ?
             ORDER BY d.uploaded_at DESC',
            [$bookId]
        );
    }

    public function findById(int $id): array|false
    {
        return $this->fetchOne('SELECT * FROM documents WHERE id = ?', [$id]);
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO documents (book_id, filename, filepath, mime, size, uploaded_by)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$data['book_id'], $data['filename'], $data['filepath'],
             $data['mime'], $data['size'], $data['uploaded_by']]
        );
        return (int)$this->lastInsertId();
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM documents WHERE id = ?', [$id]);
    }
}
