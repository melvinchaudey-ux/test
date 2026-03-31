<?php
// public/index.php
// ============================================================
// Front Controller — Point d'entrée unique
// ============================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';

// Autoload des classes
spl_autoload_register(function (string $class): void {
    $dirs = [
        ROOT_PATH . 'app/Models/',
        ROOT_PATH . 'app/Controllers/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Récupère l'URI propre
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base   = parse_url(BASE_URL, PHP_URL_PATH); // ex: /club-lecture/public/
$uri    = '/' . ltrim(substr($uri, strlen($base)), '/');
$method = $_SERVER['REQUEST_METHOD'];

// ============================================================
// ROUTES
// ============================================================

// Auth
if ($uri === '/' || $uri === '/login') {
    if ($method === 'POST') (new AuthController())->login();
    else                    (new AuthController())->showLogin();
}
elseif ($uri === '/register') {
    if ($method === 'POST') (new AuthController())->register();
    else                    (new AuthController())->showRegister();
}
elseif ($uri === '/logout') {
    (new AuthController())->logout();
}

// Dashboard
elseif ($uri === '/dashboard') {
    (new DashboardController())->index();
}

// Books
elseif ($uri === '/books') {
    (new BookController())->index();
}
elseif ($uri === '/books/create') {
    (new BookController())->create();
}
elseif (preg_match('#^/books/(\d+)/edit$#', $uri, $m)) {
    if ($method === 'POST') (new BookController())->update((int)$m[1]);
    else                    (new BookController())->edit((int)$m[1]);
}
elseif (preg_match('#^/books/(\d+)/delete$#', $uri, $m)) {
    (new BookController())->delete((int)$m[1]);
}
elseif (preg_match('#^/books/(\d+)/store$#', $uri, $m)) {
    (new BookController())->store();
}
elseif ($uri === '/books/store') {
    (new BookController())->store();
}
elseif (preg_match('#^/books/(\d+)$#', $uri, $m)) {
    (new BookController())->show((int)$m[1]);
}

// Documents
elseif (preg_match('#^/books/(\d+)/documents/upload$#', $uri, $m)) {
    (new DocumentController())->upload((int)$m[1]);
}
elseif (preg_match('#^/documents/(\d+)/download$#', $uri, $m)) {
    (new DocumentController())->download((int)$m[1]);
}
elseif (preg_match('#^/documents/(\d+)/delete$#', $uri, $m)) {
    (new DocumentController())->delete((int)$m[1]);
}

// Reviews
elseif (preg_match('#^/books/(\d+)/reviews/store$#', $uri, $m)) {
    (new ReviewController())->store((int)$m[1]);
}
elseif (preg_match('#^/reviews/(\d+)/delete$#', $uri, $m)) {
    (new ReviewController())->delete((int)$m[1]);
}
elseif (preg_match('#^/reviews/(\d+)/toggle$#', $uri, $m)) {
    (new ReviewController())->toggle((int)$m[1]);
}

// Progress
elseif (preg_match('#^/books/(\d+)/progress$#', $uri, $m)) {
    (new ProgressController())->update((int)$m[1]);
}

// Sessions
elseif ($uri === '/sessions') {
    (new SessionController())->index();
}
elseif ($uri === '/sessions/create') {
    if ($method === 'POST') (new SessionController())->store();
    else                    (new SessionController())->create();
}
elseif (preg_match('#^/sessions/(\d+)/edit$#', $uri, $m)) {
    if ($method === 'POST') (new SessionController())->update((int)$m[1]);
    else                    (new SessionController())->edit((int)$m[1]);
}
elseif (preg_match('#^/sessions/(\d+)/delete$#', $uri, $m)) {
    (new SessionController())->delete((int)$m[1]);
}
elseif (preg_match('#^/sessions/(\d+)/register$#', $uri, $m)) {
    (new SessionController())->register((int)$m[1]);
}
elseif (preg_match('#^/sessions/(\d+)$#', $uri, $m)) {
    (new SessionController())->show((int)$m[1]);
}

// Admin Users
elseif ($uri === '/admin/users') {
    (new UserController())->index();
}
elseif (preg_match('#^/admin/users/(\d+)/role$#', $uri, $m)) {
    (new UserController())->updateRole((int)$m[1]);
}
elseif (preg_match('#^/admin/users/(\d+)/statut$#', $uri, $m)) {
    (new UserController())->toggleStatut((int)$m[1]);
}
elseif (preg_match('#^/admin/users/(\d+)/delete$#', $uri, $m)) {
    (new UserController())->delete((int)$m[1]);
}

// 404
else {
    http_response_code(404);
    include ROOT_PATH . 'app/Views/errors/404.php';
}
