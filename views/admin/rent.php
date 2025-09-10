<?php
// Valeur par défaut si non fournie par le contrôleur
$can_borrow = $can_borrow ?? true;

// durée d’emprunt “convention” pour calculer l’échéance (change si besoin)
$BORROW_DAYS = 14;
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
                    // Statut calculé à partir de la date de retour
                    $status = isset($r['date_returned']) && $r['date_returned'] !== null ? 'Rendu' : 'En cours';

                    // Date d'emprunt = date_created
                    $borrow_date = isset($r['date_created']) ? date('Y-m-d', strtotime($r['date_created'])) : '---';

                    // Date limite = date_created + 14 jours (ou autre selon la convention)
                    $due_date = isset($r['date_created'])
                        ? date('Y-m-d', strtotime($r['date_created'] . " +{$BORROW_DAYS} days"))
                        : '---';

                    // Retard ?
                    $isLate = ($status === 'En cours' && strtotime($due_date) < time());
                  ?>
                  <tr>
                    <td><?= (int)$r['id'] ?></td>
                    <td><?= htmlspecialchars($r['media_id']) ?></td>
                    <td><?= htmlspecialchars($borrow_date) ?></td>
                    <td>
                      <?= htmlspecialchars($due_date) ?>
                      <?php if ($isLate): ?>
                        <span class="badge badge-danger">En retard</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <span class="badge <?= $status === 'En cours' ? 'badge-info' : 'badge-success' ?>">
                        <?= htmlspecialchars($status) ?>
                      </span>
                    </td>
                    <td style="text-align:right;">
                      <?php if ($status === 'En cours'): ?>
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
