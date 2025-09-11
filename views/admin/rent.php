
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

<!-- 
    ===========================================
    SECTION PRINCIPALE DE LA PAGE
    ===========================================
    Cette section contient tout le contenu de la page
-->
<section class="rents-section">
    <div class="container">
        <!-- 
            ===========================================
            AFFICHAGE DES MESSAGES FLASH
            ===========================================
            Les messages flash sont des notifications temporaires
            qui s'affichent après une action (succès, erreur, etc.)
        -->
        <?php if (isset($_SESSION['success'])): ?>
            <!-- Si il y a un message de succès dans la session -->
            <div class="alert alert-success">
                <!-- 
                    escape() : fonction de sécurité qui empêche les attaques XSS
                    unset() : supprime le message après l'avoir affiché (évite qu'il reste)
                -->
                <?php echo escape($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <!-- Si il y a un message d'erreur dans la session -->
            <div class="alert alert-error">
                <?php echo escape($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- 
            ===========================================
            STATISTIQUES RAPIDES
            ===========================================
            Affiche des informations importantes en un coup d'œil
        -->
        <div class="rents-stats">
            <!-- Première carte : nombre d'emprunts actifs -->
            <div class="stat-card">
                <!-- count($rents) : compte le nombre d'éléments dans le tableau $rents -->
                <h3><?php echo count($rents); ?></h3>
                <p>Emprunts actifs</p>
            </div>
            <!-- Deuxième carte : peut-il encore emprunter ? -->
            <div class="stat-card">
                <!-- 
                    $can_borrow ? 'Oui' : 'Non' : 
                    Si $can_borrow est true, affiche 'Oui', sinon 'Non'
                    C'est un opérateur ternaire (condition ? valeur_si_vrai : valeur_si_faux)
                -->
                <h3><?php echo $can_borrow ? 'Oui' : 'Non'; ?></h3>
                <p>Peut emprunter</p>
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

        <!-- 
            ===========================================
            ACTIONS RAPIDES
            ===========================================
            Boutons pour naviguer vers d'autres pages
        -->
        <div class="rents-actions">
            <!-- Lien vers la page des médias pour en emprunter d'autres -->
            <a href="<?php echo url('medias'); ?>" class="btn btn-outline">
                Parcourir les médias
            </a>
            <!-- Lien vers la page de test (pour le débogage) -->
            <a href="<?php echo url('rents/test'); ?>" class="btn btn-secondary">
                <i class="fas fa-cog"></i> Test des fonctions
            </a>
        </div>
    </div>
</section>