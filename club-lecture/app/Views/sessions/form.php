<?php
$isEdit = isset($session);
$pageTitle = ($isEdit ? 'Modifier' : 'Nouvelle') . ' session — Club de Lecture';
include ROOT_PATH . 'app/Views/layouts/header.php';
?>

<div class="breadcrumb"><a href="<?= BASE_URL ?>sessions">← Sessions</a></div>

<div class="form-page">
  <h1 class="page-title"><?= $isEdit ? 'Modifier la session' : 'Nouvelle session' ?></h1>

  <div class="card">
    <form method="POST"
          action="<?= $isEdit ? BASE_URL . 'sessions/' . $session['id'] . '/edit' : BASE_URL . 'sessions/create' ?>"
          class="form">
      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

      <div class="form-group">
        <label for="titre">Titre <span class="required">*</span></label>
        <input type="text" id="titre" name="titre" required
               value="<?= htmlspecialchars($session['titre'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="book_id">Lecture associée <span class="required">*</span></label>
        <select id="book_id" name="book_id" required>
          <option value="">— Choisir un livre —</option>
          <?php foreach ($books as $b): ?>
          <option value="<?= $b['id'] ?>"
            <?= (($session['book_id'] ?? 0) == $b['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($b['titre']) ?> — <?= htmlspecialchars($b['auteur']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="date_heure">Date et heure <span class="required">*</span></label>
          <input type="datetime-local" id="date_heure" name="date_heure" required
                 value="<?= isset($session['date_heure']) ? date('Y-m-d\TH:i', strtotime($session['date_heure'])) : '' ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="lien">Lien (si en ligne)</label>
          <input type="url" id="lien" name="lien"
                 value="<?= htmlspecialchars($session['lien'] ?? '') ?>"
                 placeholder="https://meet.google.com/…">
        </div>
        <div class="form-group">
          <label for="lieu">Lieu (si physique)</label>
          <input type="text" id="lieu" name="lieu"
                 value="<?= htmlspecialchars($session['lieu'] ?? '') ?>"
                 placeholder="Bibliothèque centrale, salle 3">
        </div>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"
                  placeholder="Thèmes, consignes de lecture…"><?= htmlspecialchars($session['description'] ?? '') ?></textarea>
      </div>

      <div class="form-actions">
        <a href="<?= BASE_URL ?>sessions" class="btn btn-outline">Annuler</a>
        <button type="submit" class="btn btn-primary">
          <?= $isEdit ? '💾 Enregistrer' : '+ Créer la session' ?>
        </button>
      </div>
    </form>
  </div>
</div>

<?php include ROOT_PATH . 'app/Views/layouts/footer.php'; ?>
