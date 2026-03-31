<?php
$pageTitle = htmlspecialchars($book['titre']) . ' — Club de Lecture';
include ROOT_PATH . 'app/Views/layouts/header.php';
?>

<div class="breadcrumb">
  <a href="<?= BASE_URL ?>books">← Lectures</a>
</div>

<div class="book-detail">
  <!-- En-tête livre -->
  <div class="book-detail-header">
    <div class="book-detail-cover">
      <?php if ($book['cover_path']): ?>
      <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($book['cover_path']) ?>" alt="Couverture">
      <?php else: ?>
      <div class="cover-placeholder-xl">📖</div>
      <?php endif; ?>
    </div>
    <div class="book-detail-info">
      <h1 class="book-detail-titre"><?= htmlspecialchars($book['titre']) ?></h1>
      <p class="book-detail-auteur">par <?= htmlspecialchars($book['auteur']) ?></p>

      <?php if ($book['avg_note'] > 0): ?>
      <div class="rating-display">
        <span class="stars-lg">
          <?php for ($i = 1; $i <= 5; $i++): ?>
          <span class="<?= $i <= round($book['avg_note']) ? 'star filled' : 'star' ?>">★</span>
          <?php endfor; ?>
        </span>
        <span class="rating-text"><?= number_format($book['avg_note'], 1) ?>/5 — <?= $book['nb_avis'] ?> avis</span>
      </div>
      <?php endif; ?>

      <?php if ($book['date_debut']): ?>
      <p class="book-dates-detail">
        📅 Lecture du <?= date('d/m/Y', strtotime($book['date_debut'])) ?>
        <?php if ($book['date_fin']): ?> au <?= date('d/m/Y', strtotime($book['date_fin'])) ?><?php endif; ?>
      </p>
      <?php endif; ?>

      <?php if ($book['description']): ?>
      <div class="book-description"><?= nl2br(htmlspecialchars($book['description'])) ?></div>
      <?php endif; ?>

      <!-- Progression moyenne -->
      <div class="avg-progress">
        <span class="prog-label">Progression moyenne du club :</span>
        <div class="progress-bar-wrap">
          <div class="progress-bar" style="width: <?= $book['avg_progress'] ?>%"></div>
        </div>
        <span class="prog-pct"><?= number_format($book['avg_progress'], 0) ?>%</span>
      </div>

      <?php if (Auth::isModo()): ?>
      <div class="book-admin-actions">
        <a href="<?= BASE_URL ?>books/<?= $book['id'] ?>/edit" class="btn btn-outline">✏️ Modifier</a>
        <?php if (Auth::isAdmin()): ?>
        <form method="POST" action="<?= BASE_URL ?>books/<?= $book['id'] ?>/delete"
              onsubmit="return confirm('Supprimer cette lecture et tous ses contenus ?')">
          <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
          <button class="btn btn-danger">🗑 Supprimer</button>
        </form>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="book-detail-body">

    <!-- Ma progression -->
    <section class="card">
      <h2 class="card-title">Ma progression</h2>
      <form method="POST" action="<?= BASE_URL ?>books/<?= $book['id'] ?>/progress" class="progress-form" id="progressForm">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
        <div class="progress-slider-wrap">
          <input type="range" name="pourcentage" id="progressRange"
                 min="0" max="100" step="5"
                 value="<?= $myProgress['pourcentage'] ?? 0 ?>">
          <span class="progress-display" id="progressDisplay">
            <?= $myProgress['pourcentage'] ?? 0 ?>%
          </span>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
      </form>
    </section>

    <!-- Documents -->
    <section class="card">
      <div class="card-header">
        <h2 class="card-title">Documents</h2>
        <?php if (Auth::isModo()): ?>
        <button class="btn btn-sm btn-outline" onclick="toggleForm('uploadForm')">+ Ajouter PDF</button>
        <?php endif; ?>
      </div>

      <?php if (Auth::isModo()): ?>
      <form method="POST" action="<?= BASE_URL ?>books/<?= $book['id'] ?>/documents/upload"
            enctype="multipart/form-data" id="uploadForm" style="display:none; margin-bottom:1rem">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
        <div class="form-group">
          <label>Fichier PDF</label>
          <input type="file" name="document" accept=".pdf" required>
        </div>
        <button type="submit" class="btn btn-primary">Uploader</button>
      </form>
      <?php endif; ?>

      <?php if (empty($documents)): ?>
      <p class="empty-state">Aucun document pour cette lecture.</p>
      <?php else: ?>
      <ul class="doc-list">
        <?php foreach ($documents as $doc): ?>
        <li class="doc-item">
          <div class="doc-info">
            <span class="doc-icon">📄</span>
            <div>
              <div class="doc-name"><?= htmlspecialchars($doc['filename']) ?></div>
              <div class="doc-meta"><?= round($doc['size'] / 1024) ?> Ko — par <?= htmlspecialchars($doc['uploader_nom']) ?>
                — <?= date('d/m/Y', strtotime($doc['uploaded_at'])) ?></div>
            </div>
          </div>
          <div class="doc-actions">
            <a href="<?= BASE_URL ?>documents/<?= $doc['id'] ?>/download" class="btn btn-sm btn-outline">⬇ Télécharger</a>
            <?php if (Auth::isModo()): ?>
            <form method="POST" action="<?= BASE_URL ?>documents/<?= $doc['id'] ?>/delete"
                  onsubmit="return confirm('Supprimer ce document ?')">
              <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
              <button class="btn btn-sm btn-danger">🗑</button>
            </form>
            <?php endif; ?>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>

    <!-- Avis -->
    <section class="card">
      <div class="card-header">
        <h2 class="card-title">Avis des membres</h2>
      </div>

      <!-- Mon avis -->
      <div class="my-review-form">
        <h3><?= $myReview ? 'Mon avis' : 'Donner mon avis' ?></h3>
        <form method="POST" action="<?= BASE_URL ?>books/<?= $book['id'] ?>/reviews/store" class="form">
          <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
          <div class="star-rating" id="starRating">
            <?php for ($i = 1; $i <= 5; $i++): ?>
            <label>
              <input type="radio" name="note" value="<?= $i ?>"
                     <?= ($myReview && $myReview['note'] == $i) ? 'checked' : '' ?> required>
              <span class="star-label" data-val="<?= $i ?>">★</span>
            </label>
            <?php endfor; ?>
          </div>
          <div class="form-group">
            <textarea name="commentaire" rows="3" placeholder="Votre commentaire (optionnel)"><?= htmlspecialchars($myReview['commentaire'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary"><?= $myReview ? 'Mettre à jour' : 'Publier mon avis' ?></button>
          <?php if ($myReview): ?>
          <form method="POST" action="<?= BASE_URL ?>reviews/<?= $myReview['id'] ?>/delete"
                style="display:inline" onsubmit="return confirm('Supprimer votre avis ?')">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <button class="btn btn-danger">Supprimer mon avis</button>
          </form>
          <?php endif; ?>
        </form>
      </div>

      <!-- Liste des avis -->
      <div class="reviews-list">
        <?php if (empty($reviews)): ?>
        <p class="empty-state">Aucun avis pour l'instant. Soyez le premier !</p>
        <?php else: ?>
          <?php foreach ($reviews as $rev): ?>
          <div class="review-item <?= !$rev['visible'] ? 'review-hidden' : '' ?>">
            <div class="review-header">
              <span class="review-author"><?= htmlspecialchars($rev['user_nom']) ?></span>
              <span class="review-stars">
                <?= str_repeat('★', $rev['note']) ?><?= str_repeat('☆', 5 - $rev['note']) ?>
              </span>
              <span class="review-date"><?= date('d/m/Y', strtotime($rev['created_at'])) ?></span>
              <?php if (!$rev['visible']): ?>
              <span class="badge-hidden">Masqué</span>
              <?php endif; ?>
            </div>
            <?php if ($rev['commentaire']): ?>
            <p class="review-comment"><?= nl2br(htmlspecialchars($rev['commentaire'])) ?></p>
            <?php endif; ?>
            <?php if (Auth::isModo()): ?>
            <div class="review-mod-actions">
              <form method="POST" action="<?= BASE_URL ?>reviews/<?= $rev['id'] ?>/toggle" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                <button class="btn btn-sm btn-outline"><?= $rev['visible'] ? '🙈 Masquer' : '👁 Afficher' ?></button>
              </form>
              <form method="POST" action="<?= BASE_URL ?>reviews/<?= $rev['id'] ?>/delete"
                    style="display:inline" onsubmit="return confirm('Supprimer cet avis ?')">
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                <button class="btn btn-sm btn-danger">🗑</button>
              </form>
            </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

  </div>
</div>

<?php include ROOT_PATH . 'app/Views/layouts/footer.php'; ?>
