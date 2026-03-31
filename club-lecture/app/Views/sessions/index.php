<?php
$pageTitle = 'Sessions — Club de Lecture';
include ROOT_PATH . 'app/Views/layouts/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Sessions</h1>
    <p class="page-sub">Lives et rencontres du club</p>
  </div>
  <?php if (Auth::isModo()): ?>
  <a href="<?= BASE_URL ?>sessions/create" class="btn btn-primary">+ Nouvelle session</a>
  <?php endif; ?>
</div>

<?php if (empty($sessions)): ?>
<div class="empty-full">
  <div class="empty-icon">🎙️</div>
  <p>Aucune session pour l'instant.</p>
  <?php if (Auth::isModo()): ?>
  <a href="<?= BASE_URL ?>sessions/create" class="btn btn-primary">Créer la première session</a>
  <?php endif; ?>
</div>
<?php else: ?>

<div class="sessions-list">
  <?php
  $now = new DateTime();
  foreach ($sessions as $sess):
    $sessDate = new DateTime($sess['date_heure']);
    $isPast = $sessDate < $now;
  ?>
  <article class="session-card <?= $isPast ? 'session-past' : '' ?>">
    <div class="session-card-date">
      <span class="scd-day"><?= $sessDate->format('d') ?></span>
      <span class="scd-month"><?= $sessDate->format('M') ?></span>
      <span class="scd-year"><?= $sessDate->format('Y') ?></span>
    </div>
    <div class="session-card-body">
      <h2 class="session-card-title">
        <a href="<?= BASE_URL ?>sessions/<?= $sess['id'] ?>"><?= htmlspecialchars($sess['titre']) ?></a>
      </h2>
      <div class="session-card-book">📖 <?= htmlspecialchars($sess['book_titre']) ?></div>
      <div class="session-card-meta">
        🕐 <?= $sessDate->format('H\hi') ?>
        <?php if ($sess['lien']): ?>— 🔗 <a href="<?= htmlspecialchars($sess['lien']) ?>" target="_blank">Lien en ligne</a><?php endif; ?>
        <?php if ($sess['lieu']): ?>— 📍 <?= htmlspecialchars($sess['lieu']) ?><?php endif; ?>
        — 👥 <?= $sess['nb_inscrits'] ?> inscrit(s)
      </div>
    </div>
    <div class="session-card-actions">
      <a href="<?= BASE_URL ?>sessions/<?= $sess['id'] ?>" class="btn btn-sm btn-outline">Voir →</a>
      <?php if (Auth::isModo()): ?>
      <a href="<?= BASE_URL ?>sessions/<?= $sess['id'] ?>/edit" class="btn btn-sm btn-outline">✏️</a>
      <form method="POST" action="<?= BASE_URL ?>sessions/<?= $sess['id'] ?>/delete"
            onsubmit="return confirm('Supprimer cette session ?')">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
        <button class="btn btn-sm btn-danger">🗑</button>
      </form>
      <?php endif; ?>
    </div>
  </article>
  <?php endforeach; ?>
</div>

<?php endif; ?>

<?php include ROOT_PATH . 'app/Views/layouts/footer.php'; ?>
