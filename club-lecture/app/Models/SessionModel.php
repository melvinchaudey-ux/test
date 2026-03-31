<?php
// app/Models/SessionModel.php

class SessionModel extends Model
{
    public function getAll(): array
    {
        return $this->fetchAll(
            'SELECT s.*, b.titre as book_titre, u.nom as creator_nom,
                COUNT(a.id) as nb_inscrits
             FROM sessions s
             JOIN books b ON s.book_id = b.id
             JOIN users u ON s.created_by = u.id
             LEFT JOIN session_attendance a ON s.id = a.session_id
             GROUP BY s.id
             ORDER BY s.date_heure ASC'
        );
    }

    public function getUpcoming(int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT s.*, b.titre as book_titre, COUNT(a.id) as nb_inscrits
             FROM sessions s
             JOIN books b ON s.book_id = b.id
             LEFT JOIN session_attendance a ON s.id = a.session_id
             WHERE s.date_heure >= NOW()
             GROUP BY s.id
             ORDER BY s.date_heure ASC LIMIT ?',
            [$limit]
        );
    }

    public function findById(int $id): array|false
    {
        return $this->fetchOne(
            'SELECT s.*, b.titre as book_titre, u.nom as creator_nom
             FROM sessions s
             JOIN books b ON s.book_id = b.id
             JOIN users u ON s.created_by = u.id
             WHERE s.id = ?',
            [$id]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO sessions (book_id, titre, date_heure, lien, lieu, description, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$data['book_id'], $data['titre'], $data['date_heure'],
             $data['lien'] ?? null, $data['lieu'] ?? null,
             $data['description'], $data['created_by']]
        );
        return (int)$this->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        return $this->execute(
            'UPDATE sessions SET book_id=?, titre=?, date_heure=?, lien=?, lieu=?, description=?
             WHERE id=?',
            [$data['book_id'], $data['titre'], $data['date_heure'],
             $data['lien'] ?? null, $data['lieu'] ?? null,
             $data['description'], $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM sessions WHERE id = ?', [$id]);
    }

    public function isRegistered(int $sessionId, int $userId): bool
    {
        $row = $this->fetchOne(
            'SELECT id FROM session_attendance WHERE session_id = ? AND user_id = ?',
            [$sessionId, $userId]
        );
        return (bool)$row;
    }

    public function register(int $sessionId, int $userId): bool
    {
        return $this->execute(
            'INSERT IGNORE INTO session_attendance (session_id, user_id) VALUES (?, ?)',
            [$sessionId, $userId]
        );
    }

    public function unregister(int $sessionId, int $userId): bool
    {
        return $this->execute(
            'DELETE FROM session_attendance WHERE session_id = ? AND user_id = ?',
            [$sessionId, $userId]
        );
    }

    public function getAttendees(int $sessionId): array
    {
        return $this->fetchAll(
            'SELECT u.id, u.nom, u.email, a.statut, a.created_at
             FROM session_attendance a
             JOIN users u ON a.user_id = u.id
             WHERE a.session_id = ?
             ORDER BY a.created_at ASC',
            [$sessionId]
        );
    }

    public function count(): int
    {
        return (int)$this->fetchOne('SELECT COUNT(*) as cnt FROM sessions')['cnt'];
    }
}
