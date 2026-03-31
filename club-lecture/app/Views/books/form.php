<?php
$isEdit = isset($book);
$pageTitle = ($isEdit ? 'Modifier' : 'Ajouter') . ' une lecture — Club de Lecture';
include ROOT_PATH . 'app/Views/layouts/header.php';
?>

<div class="breadcrumb">
  <a href="<?= BASE_URL ?>books">← Lectures</a>
  <?php if ($isEdit): ?> / <a href="<?= BASE_URL ?>books/<?= $book['id'] ?>"><?= htmlspecialchars($book['titre']) ?></a><?php endif; ?>
</div>

<div class="form-page">
  <h1 class="page-title"><?= $isEdit ? 'Modifier la lecture' : 'Nouvelle lecture' ?></h1>

  <div class="card">
    <form method="POST"
          action="<?= $isEdit ? BASE_URL . 'books/' . $book['id'] . '/edit' : BASE_URL . 'books/store' ?>"
          enctype="multipart/form-data" class="form">
      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

      <div class="form-row">
        <div class="form-group">
          <label for="titre">Titre <span class="required">*</span></label>
          <input type="text" id="titre" name="titre" required
                 value="<?= htmlspecialchars($book['titre'] ?? '') ?>"
                 placeholder="Le nom du livre">
        </div>
        <div class="form-group">
          <label for="auteur">Auteur <span class="required">*</span></label>
          <input type="text" id="auteur" name="auteur" required
                 value="<?= htmlspecialchars($book['auteur'] ?? '') ?>"
                 placeholder="Prénom Nom">
        </div>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Résumé, thèmes abordés…"><?= htmlspecialchars($book['description'] ?? '') ?></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="date_debut">Date de début</label>
          <input type="date" id="date_debut" name="date_debut"
                 value="<?= $book['date_debut'] ?? '' ?>">
        </div>
        <div class="form-group">
          <label for="date_fin">Date de fin</label>
          <input type="date" id="date_fin" name="date_fin"
                 value="<?= $book['date_fin'] ?? '' ?>">
        </div>
      </div>

      <div class="form-group">
        <label for="cover">Couverture (jpg/png/webp, max 10 Mo)</label>
        <?php if ($isEdit && $book['cover_path']): ?>
        <div class="current-cover">
          <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($book['cover_path']) ?>" alt="Couverture actuelle" style="height:80px">
          <small>Couverture actuelle (laisser vide pour conserver)</small>
        </div>
        <?php endif; ?>
        <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp">
      </div>

      <div class="form-actions">
        <a href="<?= BASE_URL ?>books<?= $isEdit ? '/' . $book['id'] : '' ?>" class="btn btn-outline">Annuler</a>
        <button type="submit" class="btn btn-primary">
          <?= $isEdit ? '💾 Enregistrer' : '+ Ajouter la lecture' ?>
        </button>
      </div>
    </form>
  </div>
</div>

<?php include ROOT_PATH . 'app/Views/layouts/footer.php'; ?>
