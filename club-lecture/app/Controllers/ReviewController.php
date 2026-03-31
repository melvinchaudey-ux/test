<?php
// app/Controllers/ReviewController.php

class ReviewController
{
    private ReviewModel $model;

    public function __construct()
    {
        $this->model = new ReviewModel();
    }

    public function store(int $bookId): void
    {
        Auth::requireLogin();
        Auth::checkCsrf();

        $note       = (int)($_POST['note'] ?? 0);
        $commentaire = trim($_POST['commentaire'] ?? '');

        if ($note < 1 || $note > 5) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Note invalide (1-5).'];
            header('Location: ' . BASE_URL . 'books/' . $bookId);
            exit;
        }

        $existing = $this->model->findByUserAndBook(Auth::id(), $bookId);
        if ($existing) {
            $this->model->update($existing['id'], $note, $commentaire);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Avis mis à jour.'];
        } else {
            $this->model->create(Auth::id(), $bookId, $note, $commentaire);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Avis publié.'];
        }

        header('Location: ' . BASE_URL . 'books/' . $bookId);
        exit;
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();
        Auth::checkCsrf();

        $review = $this->model->findById($id);
        if (!$review) { http_response_code(404); exit; }

        if ($review['user_id'] !== Auth::id() && !Auth::isModo()) {
            http_response_code(403); exit;
        }

        $bookId = $review['book_id'];
        $this->model->delete($id);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Avis supprimé.'];
        header('Location: ' . BASE_URL . 'books/' . $bookId);
        exit;
    }

    public function toggle(int $id): void
    {
        Auth::requireModo();
        Auth::checkCsrf();

        $review = $this->model->findById($id);
        if (!$review) { http_response_code(404); exit; }

        $this->model->toggleVisibility($id);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Visibilité modifiée.'];
        header('Location: ' . BASE_URL . 'books/' . $review['book_id']);
        exit;
    }
}
