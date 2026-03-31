<?php
$pageTitle = 'Gestion des membres — Club de Lecture';
include ROOT_PATH . 'app/Views/layouts/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Gestion des membres</h1>
    <p class="page-sub"><?= count($users) ?> membre(s) au total</p>
  </div>
</div>

<div class="card">
  <table class="table">
    <thead>
      <tr>
        <th>Nom</th>
        <th>Email</th>
        <th>Rôle</th>
        <th>Statut</th>
        <th>Inscrit le</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr class="<?= $u['statut'] === 'banni' ? 'row-banned' : '' ?>">
        <td><?= htmlspecialchars($u['nom']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td>
          <?php if ($u['id'] !== Auth::id()): ?>
          <form method="POST" action="<?= BASE_URL ?>admin/users/<?= $u['id'] ?>/role" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <select name="role" onchange="this.form.submit()" class="select-inline">
              <option value="membre"      <?= $u['role'] === 'membre' ? 'selected' : '' ?>>membre</option>
              <option value="moderateur"  <?= $u['role'] === 'moderateur' ? 'selected' : '' ?>>modérateur</option>
              <option value="admin"       <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
            </select>
          </form>
          <?php else: ?>
          <span class="user-badge role-<?= $u['role'] ?>"><?= $u['role'] ?></span> <small>(vous)</small>
          <?php endif; ?>
        </td>
        <td>
          <span class="badge badge-<?= $u['statut'] ?>"><?= $u['statut'] ?></span>
        </td>
        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
        <td class="actions-cell">
          <?php if ($u['id'] !== Auth::id()): ?>
          <form method="POST" action="<?= BASE_URL ?>admin/users/<?= $u['id'] ?>/statut" style="display:inline">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <button class="btn btn-sm <?= $u['statut'] === 'actif' ? 'btn-warning' : 'btn-outline' ?>">
              <?= $u['statut'] === 'actif' ? '🚫 Bannir' : '✅ Réactiver' ?>
            </button>
          </form>
          <form method="POST" action="<?= BASE_URL ?>admin/users/<?= $u['id'] ?>/delete"
                style="display:inline" onsubmit="return confirm('Supprimer définitivement cet utilisateur ?')">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <button class="btn btn-sm btn-danger">🗑 Supprimer</button>
          </form>
          <?php else: ?>
          <span class="text-muted">—</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include ROOT_PATH . 'app/Views/layouts/footer.php'; ?>
