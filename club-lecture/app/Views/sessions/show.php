<?php
$pageTitle = htmlspecialchars($session['titre']) . ' — Club de Lecture';
include ROOT_PATH . 'app/Views/layouts/header.php';
$sessDate = new DateTime($session['date_heure']);
?>

<div class="breadcrumb"><a href="<?= BASE_URL ?>sessions">← Sessions</a></div>

<div class="session-detail card">
  <div class="session-detail-header">
    <div class="session-detail-date">
      <span class="sdd-day"><?= $sessDate->format('d') ?></span>
      <span class="sdd-month"><?= $sessDate->format('M Y') ?></span>
    </div>
    <div class="session-detail-info">
      <h1 class="session-detail-title"><?= htmlspecialchars($session['titre']) ?></h1>
      <p class="session-detail-book">📖 <?= htmlspecialchars($session['book_titre']) ?></p>
      <div class="session-detail-meta">
        🕐 <?= $sessDate->format('H\hi') ?>
        <?php if ($session['lien']): ?>
        &mdash; 🔗 <a href="<?= htmlspecialchars($session['lien']) ?>" target="_blank" rel="noopener">Rejoindre en ligne</a>
        <?php endif; ?>
        <?php if ($session['lieu']): ?>
        &mdash; 📍 <?= htmlspecialchars($session['lieu']) ?>
        <?php endif; ?>
      </div>
      <?php if ($session['description']): ?>
      <p class="session-detail-desc"><?= nl2br(htmlspecialchars($session['description'])) ?></p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Inscription -->
  <div class="session-register">
    <form method="POST" action="<?= BASE_URL ?>sessions/<?= $session['id'] ?>/register">
      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
      <button class="btn <?= $isRegistered ? 'btn-danger' : 'btn-primary' ?>">
        <?= $isRegistered ? "✓ Se désinscrire" : "S'inscrire à cette session" ?>
      </button>
    </form>
    <span class="attendee-count"><?= count($attendees) ?> inscrit(s)</span>
  </div>

  <!-- Liste inscrits (modo+) -->
  <?php if (Auth::isModo() && !empty($attendees)): ?>
  <div class="attendees-section">
    <h2>Inscrits</h2>
    <table class="table">
      <thead>
        <tr><th>Nom</th><th>Email</th><th>Statut</th><th>Inscrit le</th></tr>
      </thead>
      <tbody>
        <?php foreach ($attendees as $att): ?>
        <tr>
          <td><?= htmlspecialchars($att['nom']) ?></td>
          <td><?= htmlspecialchars($att['email']) ?></td>
          <td><span class="badge"><?= $att['statut'] ?></span></td>
          <td><?= date('d/m/Y H:i', strtotime($att['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <?php if (Auth::isModo()): ?>
  <div class="session-admin-actions">
    <a href="<?= BASE_URL ?>sessions/<?= $session['id'] ?>/edit" class="btn btn-outline">✏️ Modifier</a>
    <form method="POST" action="<?= BASE_URL ?>sessions/<?= $session['id'] ?>/delete"
          onsubmit="return confirm('Supprimer cette session ?')">
      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
      <button class="btn btn-danger">🗑 Supprimer</button>
    </form>
  </div>
  <?php endif; ?>
</div>

<?php include ROOT_PATH . 'app/Views/layouts/footer.php'; ?>
