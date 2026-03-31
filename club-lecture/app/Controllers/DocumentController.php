<?php
// app/Controllers/DocumentController.php

class DocumentController
{
    private DocumentModel $model;

    public function __construct()
    {
        $this->model = new DocumentModel();
    }

    public function upload(int $bookId): void
    {
        Auth::requireModo();
        Auth::checkCsrf();

        if (empty($_FILES['document']['name'])) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Aucun fichier sélectionné.'];
            header('Location: ' . BASE_URL . 'books/' . $bookId);
            exit;
        }

        $file = $_FILES['document'];
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_FILE_SIZE) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Fichier invalide ou trop volumineux.'];
            header('Location: ' . BASE_URL . 'books/' . $bookId);
            exit;
        }

        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, ALLOWED_DOC_TYPES)) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Seuls les PDF sont acceptés.'];
            header('Location: ' . BASE_URL . 'books/' . $bookId);
            exit;
        }

        $filename = uniqid('doc_') . '.pdf';
        $dest     = UPLOAD_PATH . 'documents/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Erreur lors de l\'upload.'];
            header('Location: ' . BASE_URL . 'books/' . $bookId);
            exit;
        }

        $this->model->create([
            'book_id'     => $bookId,
            'filename'    => htmlspecialchars($file['name']),
            'filepath'    => 'documents/' . $filename,
            'mime'        => $mime,
            'size'        => $file['size'],
            'uploaded_by' => Auth::id(),
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Document uploadé avec succès.'];
        header('Location: ' . BASE_URL . 'books/' . $bookId);
        exit;
    }

    public function download(int $id): void
    {
        Auth::requireLogin();

        $doc = $this->model->findById($id);
        if (!$doc) { http_response_code(404); die('Fichier introuvable.'); }

        $filepath = UPLOAD_PATH . $doc['filepath'];
        if (!file_exists($filepath)) { http_response_code(404); die('Fichier introuvable.'); }

        header('Content-Type: ' . $doc['mime']);
        header('Content-Disposition: attachment; filename="' . rawurlencode($doc['filename']) . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }

    public function delete(int $id): void
    {
        Auth::requireModo();
        Auth::checkCsrf();

        $doc = $this->model->findById($id);
        if (!$doc) { http_response_code(404); die('Introuvable.'); }

        $filepath = UPLOAD_PATH . $doc['filepath'];
        if (file_exists($filepath)) unlink($filepath);

        $this->model->delete($id);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Document supprimé.'];
        header('Location: ' . BASE_URL . 'books/' . $doc['book_id']);
        exit;
    }
}
