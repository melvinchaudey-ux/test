<?php
// 403.php
$pageTitle = 'Accès refusé';
if (class_exists('Auth') && Auth::isLoggedIn()) {
    include ROOT_PATH . 'app/Views/layouts/header.php';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>403 — Accès refusé</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400&display=swap" rel="stylesheet">
<style>body{font-family:'DM Sans',sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#faf9f6}
.err{text-align:center}.err-code{font-family:'Playfair Display',serif;font-size:8rem;color:#c8b89a;margin:0}
.err-msg{font-size:1.3rem;color:#555;margin:.5rem 0 2rem}
.btn{display:inline-block;padding:.7rem 1.5rem;background:#2c4a3e;color:#fff;text-decoration:none;border-radius:6px}
</style></head>
<body><div class="err">
<div class="err-code">403</div>
<div class="err-msg">Vous n'avez pas les droits pour accéder à cette page.</div>
<a href="javascript:history.back()" class="btn">← Retour</a>
</div></body></html>
