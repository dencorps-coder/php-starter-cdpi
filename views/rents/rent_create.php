<?php
// views/rents/create.php
// Variables attendues: $title, $medias (array d’objets/rows: id, title, type, etc.)
?>
<section class="hero-home">
  <div class="container">
    <div class="hero-content">
      <h1 class="hero-title">➕ <?= htmlspecialchars($title ?? 'Nouvel emprunt') ?></h1>
      <p class="hero-subtitle">Sélectionnez un média à emprunter</p>
    </div>
  </div>
</section>

<section class="media-section">
  <div class="container">
    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert-error rents-alert"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="media-card">
      <div class="media-content">
        <form class="rents-form" action="<?= BASE_URL ?>?page=rents/create" method="POST">
          <div class="form-group">
            <label for="media_id">Média</label>
            <select id="media_id" name="media_id" class="rents-input" required>
              <option value="">— Choisir un média —</option>
              <?php foreach ($medias as $m): ?>
                <option value="<?= (int)$m['id'] ?>">
                  <?= htmlspecialchars($m['title']) ?> <?php if (!empty($m['type'])): ?>(<?= htmlspecialchars($m['type']) ?>)<?php endif; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="rents-actions">
            <button type="submit" class="btn-pink">Valider l’emprunt</button>
            <a href="<?= BASE_URL ?>?page=rents" class="btn-link">Annuler</a>
          </div>
        </form>
      </div>
    </div>

    <div class="hero-buttons">
      <a href="<?= BASE_URL ?>?page=rents" class="btn-pink">⬅️ Retour à mes emprunts</a>
    </div>
  </div>
</section>
load_view_with_layout('rents/create', $data);