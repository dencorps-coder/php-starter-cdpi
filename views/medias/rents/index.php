<?php 
// views/rents/index.php

// Variables attendues: $title, $rents (array), $can_borrow (bool)
?>
<section class="hero-home">
  <div class="container">
    <div class="hero-content">
      <h1 class="hero-title">📚 <?= htmlspecialchars($title ?? 'Mes emprunts') ?></h1>
      <p class="hero-subtitle">Gérez vos emprunts en cours</p>
    </div>
  </div>
</section>

<section class="media-section">
  <div class="container">
    <?php if (!empty($_SESSION['success'])): ?>
      <div class="alert-success rents-alert"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert-error rents-alert"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="media-card">
      <div class="media-content">
        <div class="rents-toolbar">
          <h2 class="media-title">Mes emprunts</h2>
          <div class="rents-actions">
            <?php if ($can_borrow): ?>
              <a class="btn-pink" href="<?= BASE_URL ?>?page=rents/create">➕ Nouvel emprunt</a>
            <?php else: ?>
              <span class="badge badge-warning">Max 3 emprunts atteints</span>
            <?php endif; ?>
          </div>
        </div>

        <?php if (empty($rents)): ?>
          <p class="muted">Aucun emprunt en cours.</p>
        <?php else: ?>
          <div class="rents-table-wrapper">
            <table class="rents-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Média</th>
                  <th>Emprunté le</th>
                  <th>À rendre le</th>
                  <th>Statut</th>
                  <th style="text-align:right;">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($rents as $r): ?>
                  <?php
                    $isLate = ($r['status'] === 'En cours' && !empty($r['due_date']) && strtotime($r['due_date']) < time());
                  ?>
                  <tr>
                    <td><?= (int)$r['id'] ?></td>
                    <td><?= htmlspecialchars($r['media_id']) ?></td>
                    <td><?= htmlspecialchars($r['borrow_date']) ?></td>
                    <td>
                      <?= htmlspecialchars($r['due_date']) ?>
                      <?php if ($isLate): ?>
                        <span class="badge badge-danger">En retard</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <span class="badge <?= $r['status'] === 'En cours' ? 'badge-info' : 'badge-success' ?>">
                        <?= htmlspecialchars($r['status']) ?>
                      </span>
                    </td>
                    <td style="text-align:right;">
                      <?php if ($r['status'] === 'En cours'): ?>
                        <a class="btn-link"
                           href="<?= BASE_URL ?>?page=rents/return&id=<?= (int)$r['id'] ?>"
                           onclick="return confirm('Confirmer le retour de cet emprunt ?');">
                          🔄 Retourner
                        </a>
                      <?php else: ?>
                        <span class="muted">—</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="hero-buttons">
      <a href="<?= BASE_URL ?>" class="btn-pink">🏠 Accueil</a>
      <a href="<?= BASE_URL ?>?page=rents/test" class="btn-pink">🧪 Tests modèle</a>
    </div>
  </div>
</section>
