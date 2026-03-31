<?php
// app/Controllers/BookController.php

class BookController
{
    private BookModel $model;

    public function __construct()
    {
        $this->model = new BookModel();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $search = trim($_GET['q'] ?? '');
        $books  = $this->model->getAll($search);
        include ROOT_PATH . 'app/Views/books/index.php';
    }

    public function show(int $id): void
    {
        Auth::requireLogin();
        $book = $this->model->findById($id);
        if (!$book) { $this->notFound(); return; }

        $docModel  = new DocumentModel();
        $revModel  = new ReviewModel();
        $progModel = new ProgressModel();

        $documents  = $docModel->getByBook($id);
        $reviews    = Auth::isModo() ? $revModel->getAllByBook($id) : $revModel->getByBook($id);
        $myReview   = $revModel->findByUserAndBook(Auth::id(), $id);
        $myProgress = $progModel->get(Auth::id(), $id);
        $avgProgress = $progModel->getAvgByBook($id);

        include ROOT_PATH . 'app/Views/books/show.php';
    }

    public function create(): void
    {
        Auth::requireModo();
        include ROOT_PATH . 'app/Views/books/form.php';
    }

    public function store(): void
    {
        Auth::requireModo();
        Auth::checkCsrf();

        $data = [
            'titre'       => trim($_POST['titre'] ?? ''),
            'auteur'      => trim($_POST['auteur'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'date_debut'  => $_POST['date_debut'] ?? '',
            'date_fin'    => $_POST['date_fin'] ?? '',
            'created_by'  => Auth::id(),
            'cover_path'  => null,
        ];

        if (!$data['titre'] || !$data['auteur']) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Titre et auteur obligatoires.'];
            header('Location: ' . BASE_URL . 'books/create');
            exit;
        }

        // Upload couverture
        if (!empty($_FILES['cover']['name'])) {
            $coverPath = $this->uploadCover($_FILES['cover']);
            if ($coverPath === false) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Image invalide (jpg/png/webp, max 10Mo).'];
                header('Location: ' . BASE_URL . 'books/create');
                exit;
            }
            $data['cover_path'] = $coverPath;
        }

        $id = $this->model->create($data);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Lecture ajoutée avec succès.'];
        header('Location: ' . BASE_URL . 'books/' . $id);
        exit;
    }

    public function edit(int $id): void
    {
        Auth::requireModo();
        $book = $this->model->findById($id);
        if (!$book) { $this->notFound(); return; }
        include ROOT_PATH . 'app/Views/books/form.php';
    }

    public function update(int $id): void
    {
        Auth::requireModo();
        Auth::checkCsrf();

        $book = $this->model->findById($id);
        if (!$book) { $this->notFound(); return; }

        $data = [
            'titre'       => trim($_POST['titre'] ?? ''),
            'auteur'      => trim($_POST['auteur'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'date_debut'  => $_POST['date_debut'] ?? '',
            'date_fin'    => $_POST['date_fin'] ?? '',
            'cover_path'  => null,
        ];

        if (!empty($_FILES['cover']['name'])) {
            $coverPath = $this->uploadCover($_FILES['cover']);
            if ($coverPath !== false) {
                $data['cover_path'] = $coverPath;
            }
        }

        $this->model->update($id, $data);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Lecture mise à jour.'];
        header('Location: ' . BASE_URL . 'books/' . $id);
        exit;
    }

    public function delete(int $id): void
    {
        Auth::requireAdmin();
        Auth::checkCsrf();
        $this->model->delete($id);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Lecture supprimée.'];
        header('Location: ' . BASE_URL . 'books');
        exit;
    }

    private function uploadCover(array $file): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size'] > MAX_FILE_SIZE) return false;

        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, ALLOWED_IMAGE_TYPES)) return false;

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('cover_') . '.' . $ext;
        $dest     = UPLOAD_PATH . 'covers/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) return false;

        return 'covers/' . $filename;
    }

    private function notFound(): void
    {
        http_response_code(404);
        include ROOT_PATH . 'app/Views/errors/404.php';
    }
}
