<?php
// app/Controllers/ProgressController.php

class ProgressController
{
    public function update(int $bookId): void
    {
        Auth::requireLogin();
        Auth::checkCsrf();

        $pct = (int)($_POST['pourcentage'] ?? 0);
        $pct = max(0, min(100, $pct));

        $model = new ProgressModel();
        $model->upsert(Auth::id(), $bookId, $pct);

        // Réponse JSON si requête AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'pourcentage' => $pct]);
            exit;
        }

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Progression mise à jour.'];
        header('Location: ' . BASE_URL . 'books/' . $bookId);
        exit;
    }
}
