<?php
// app/Controllers/SessionController.php

class SessionController
{
    private SessionModel $model;

    public function __construct()
    {
        $this->model = new SessionModel();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $sessions = $this->model->getAll();
        include ROOT_PATH . 'app/Views/sessions/index.php';
    }

    public function show(int $id): void
    {
        Auth::requireLogin();
        $session   = $this->model->findById($id);
        if (!$session) { http_response_code(404); include ROOT_PATH . 'app/Views/errors/404.php'; return; }

        $attendees   = $this->model->getAttendees($id);
        $isRegistered = $this->model->isRegistered($id, Auth::id());

        include ROOT_PATH . 'app/Views/sessions/show.php';
    }

    public function create(): void
    {
        Auth::requireModo();
        $books = (new BookModel())->getAll();
        include ROOT_PATH . 'app/Views/sessions/form.php';
    }

    public function store(): void
    {
        Auth::requireModo();
        Auth::checkCsrf();

        $data = [
            'book_id'     => (int)($_POST['book_id'] ?? 0),
            'titre'       => trim($_POST['titre'] ?? ''),
            'date_heure'  => $_POST['date_heure'] ?? '',
            'lien'        => trim($_POST['lien'] ?? ''),
            'lieu'        => trim($_POST['lieu'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'created_by'  => Auth::id(),
        ];

        if (!$data['titre'] || !$data['date_heure'] || !$data['book_id']) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Champs obligatoires manquants.'];
            header('Location: ' . BASE_URL . 'sessions/create');
            exit;
        }

        $id = $this->model->create($data);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Session créée.'];
        header('Location: ' . BASE_URL . 'sessions/' . $id);
        exit;
    }

    public function edit(int $id): void
    {
        Auth::requireModo();
        $session = $this->model->findById($id);
        if (!$session) { http_response_code(404); include ROOT_PATH . 'app/Views/errors/404.php'; return; }
        $books = (new BookModel())->getAll();
        include ROOT_PATH . 'app/Views/sessions/form.php';
    }

    public function update(int $id): void
    {
        Auth::requireModo();
        Auth::checkCsrf();

        $data = [
            'book_id'     => (int)($_POST['book_id'] ?? 0),
            'titre'       => trim($_POST['titre'] ?? ''),
            'date_heure'  => $_POST['date_heure'] ?? '',
            'lien'        => trim($_POST['lien'] ?? ''),
            'lieu'        => trim($_POST['lieu'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];

        $this->model->update($id, $data);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Session mise à jour.'];
        header('Location: ' . BASE_URL . 'sessions/' . $id);
        exit;
    }

    public function delete(int $id): void
    {
        Auth::requireModo();
        Auth::checkCsrf();
        $this->model->delete($id);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Session supprimée.'];
        header('Location: ' . BASE_URL . 'sessions');
        exit;
    }

    public function register(int $id): void
    {
        Auth::requireLogin();
        Auth::checkCsrf();

        if ($this->model->isRegistered($id, Auth::id())) {
            $this->model->unregister($id, Auth::id());
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Inscription annulée.'];
        } else {
            $this->model->register($id, Auth::id());
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Inscrit à la session !'];
        }

        header('Location: ' . BASE_URL . 'sessions/' . $id);
        exit;
    }
}
