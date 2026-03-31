<?php
// app/Controllers/AuthController.php

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function showLogin(): void
    {
        $error = $_GET['err'] ?? '';
        include ROOT_PATH . 'app/Views/auth/login.php';
    }

    public function login(): void
    {
        Auth::checkCsrf();
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Email ou mot de passe incorrect.'];
            header('Location: ' . BASE_URL . 'login');
            exit;
        }

        if ($user['statut'] === 'banni') {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Votre compte est banni.'];
            header('Location: ' . BASE_URL . 'login');
            exit;
        }

        Auth::login($user);
        header('Location: ' . BASE_URL . 'dashboard');
        exit;
    }

    public function showRegister(): void
    {
        include ROOT_PATH . 'app/Views/auth/register.php';
    }

    public function register(): void
    {
        Auth::checkCsrf();
        $nom      = trim($_POST['nom'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        if (!$nom || !$email || !$password) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Tous les champs sont obligatoires.'];
            header('Location: ' . BASE_URL . 'register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Email invalide.'];
            header('Location: ' . BASE_URL . 'register');
            exit;
        }

        if (strlen($password) < 8) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Mot de passe trop court (8 caractères min).'];
            header('Location: ' . BASE_URL . 'register');
            exit;
        }

        if ($password !== $confirm) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Les mots de passe ne correspondent pas.'];
            header('Location: ' . BASE_URL . 'register');
            exit;
        }

        if ($this->userModel->findByEmail($email)) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Cet email est déjà utilisé.'];
            header('Location: ' . BASE_URL . 'register');
            exit;
        }

        $id = $this->userModel->create($nom, $email, $password);
        $user = $this->userModel->findById($id);
        Auth::login($user);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Bienvenue dans le Club de Lecture !'];
        header('Location: ' . BASE_URL . 'dashboard');
        exit;
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: ' . BASE_URL . 'login');
        exit;
    }
}
