<?php
// app/Controllers/UserController.php

class UserController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index(): void
    {
        Auth::requireAdmin();
        $users = $this->model->getAll();
        include ROOT_PATH . 'app/Views/users/index.php';
    }

    public function updateRole(int $id): void
    {
        Auth::requireAdmin();
        Auth::checkCsrf();

        if ($id === Auth::id()) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Vous ne pouvez pas modifier votre propre rôle.'];
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        $role = $_POST['role'] ?? '';
        if (!in_array($role, ['admin', 'moderateur', 'membre'])) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Rôle invalide.'];
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        $this->model->updateRole($id, $role);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Rôle mis à jour.'];
        header('Location: ' . BASE_URL . 'admin/users');
        exit;
    }

    public function toggleStatut(int $id): void
    {
        Auth::requireAdmin();
        Auth::checkCsrf();

        if ($id === Auth::id()) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Action impossible sur votre propre compte.'];
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        $user = $this->model->findById($id);
        if (!$user) { http_response_code(404); exit; }

        $newStatut = $user['statut'] === 'actif' ? 'banni' : 'actif';
        $this->model->updateStatut($id, $newStatut);

        $msg = $newStatut === 'banni' ? 'Utilisateur banni.' : 'Utilisateur réactivé.';
        $_SESSION['flash'] = ['type' => 'success', 'msg' => $msg];
        header('Location: ' . BASE_URL . 'admin/users');
        exit;
    }

    public function delete(int $id): void
    {
        Auth::requireAdmin();
        Auth::checkCsrf();

        if ($id === Auth::id()) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Impossible de supprimer votre propre compte.'];
            header('Location: ' . BASE_URL . 'admin/users');
            exit;
        }

        $this->model->delete($id);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Utilisateur supprimé.'];
        header('Location: ' . BASE_URL . 'admin/users');
        exit;
    }
}
