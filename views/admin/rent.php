<<<<<<< HEAD:views/admin/rent.php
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
=======
<!-- 
    ===========================================
    EN-TÊTE DE LA PAGE (HEADER)
    ===========================================
    Cette section crée l'en-tête bleu en haut de la page
-->
<div class="page-header">
    <div class="container">
        <!-- Titre principal de la page -->
        <h1>Mes emprunts</h1>
        <!-- Sous-titre explicatif -->
        <p>Gérez vos emprunts de médias</p>
>>>>>>> main:views/rents/index.php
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

<<<<<<< HEAD:views/admin/rent.php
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
=======
        <!-- 
            ===========================================
            LISTE DES EMPRUNTS
            ===========================================
            Affiche soit la liste des emprunts, soit un message si vide
        -->
        <div class="rents-list">
            <?php if (empty($rents)): ?>
                <!-- 
                    ===========================================
                    ÉTAT VIDE (AUCUN EMPRUNT)
                    ===========================================
                    Si le tableau $rents est vide, on affiche ce message
                -->
                <div class="empty-state">
                    <!-- Icône FontAwesome pour les livres -->
                    <i class="fas fa-book-open"></i>
                    <h3>Aucun emprunt en cours</h3>
                    <p>Vous n'avez actuellement aucun emprunt de média.</p>
                    <!-- 
                        url('medias') : génère l'URL vers la page des médias
                        Cette fonction est définie dans votre système de routing
                    -->
                    <a href="<?php echo url('medias'); ?>" class="btn btn-pink">
                        Parcourir les médias
                    </a>
                </div>
            <?php else: ?>
                <!-- 
                    ===========================================
                    GRILLE DES EMPRUNTS
                    ===========================================
                    Si il y a des emprunts, on les affiche dans une grille
                -->
                <div class="rents-grid">
                    <!-- 
                        ===========================================
                        BOUCLE POUR CHAQUE EMPRUNT
                        ===========================================
                        foreach : boucle qui parcourt chaque élément du tableau $rents
                        $rent : variable qui contient les données d'un emprunt à chaque tour de boucle
                    -->
                    <?php foreach ($rents as $rent): ?>
                        <!-- 
                            ===========================================
                            CARTE D'UN EMPRUNT
                            ===========================================
                            Chaque emprunt est affiché dans une carte
                        -->
                        <div class="rent-card">
                            <!-- En-tête de la carte avec titre et statut -->
                            <div class="rent-header">
                                <!-- 
                                    escape($rent['media_title'] ?? 'Média inconnu') :
                                    - $rent['media_title'] : titre du média emprunté
                                    - ?? 'Média inconnu' : si le titre n'existe pas, affiche 'Média inconnu'
                                    - escape() : sécurise l'affichage
                                -->
                                <h3><?php echo escape($rent['media_title'] ?? 'Média inconnu'); ?></h3>
                                <!-- Badge de statut avec couleur dynamique -->
                                <span class="rent-status status-<?php echo isset($rent['status']) ? $rent['status'] : 'active'; ?>">
                                    <!-- 
                                        Vérification si la colonne status existe, sinon considérer comme 'active'
                                    -->
                                    <?php echo (isset($rent['status']) && $rent['status'] === 'active') ? 'En cours' : 'Terminé'; ?>
                                </span>
                            </div>
                            
                            <!-- Détails de l'emprunt -->
                            <div class="rent-details">
                                <div class="rent-info">
                                    <!-- 
                                        ===========================================
                                        AFFICHAGE DES DATES
                                        ===========================================
                                        date('d/m/Y', strtotime($rent['date_created'])) :
                                        - strtotime() : convertit une date en timestamp (nombre de secondes)
                                        - date('d/m/Y', ...) : formate le timestamp en date française (jour/mois/année)
                                    -->
                                    <p><strong>Emprunté le :</strong> <?php echo date('d/m/Y', strtotime($rent['date_created'])); ?></p>
                                    <!-- 
                                        Date de retour = date d'emprunt + 14 jours
                                        $rent['date_created'] . ' +14 days' : concatène la date avec '+14 days'
                                        strtotime() comprend cette syntaxe et ajoute 14 jours
                                    -->
                                    <p><strong>Retour prévu :</strong> <?php echo date('d/m/Y', strtotime($rent['date_created'] . ' +14 days')); ?></p>
                                    
                                    <!-- 
                                        ===========================================
                                        CALCUL DES JOURS RESTANTS
                                        ===========================================
                                        On calcule combien de jours il reste avant le retour
                                    -->
                                    <?php 
                                    // Calcul du nombre de jours restants
                                    // strtotime($rent['date_created'] . ' +14 days') : date de retour en timestamp
                                    // time() : timestamp actuel
                                    // La différence donne le nombre de secondes, qu'on divise par (60*60*24) pour avoir les jours
                                    // floor() : arrondit vers le bas (ex: 2.7 jours = 2 jours)
                                    $days_left = floor((strtotime($rent['date_created'] . ' +14 days') - time()) / (60 * 60 * 24));
                                    
                                    // Affichage conditionnel selon le nombre de jours restants
                                    if ($days_left < 0): 
                                        // En retard (nombre de jours négatif)
                                    ?>
                                        <!-- abs() : valeur absolue (enlève le signe négatif) -->
                                        <p class="rent-late"><strong>En retard de :</strong> <?php echo abs($days_left); ?> jour(s)</p>
                                    <?php elseif ($days_left <= 3): ?>
                                        <!-- Attention : 3 jours ou moins -->
                                        <p class="rent-warning"><strong>Retour dans :</strong> <?php echo $days_left; ?> jour(s)</p>
                                    <?php else: ?>
                                        <!-- OK : plus de 3 jours -->
                                        <p class="rent-ok"><strong>Retour dans :</strong> <?php echo $days_left; ?> jour(s)</p>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Actions possibles sur cet emprunt -->
                                <div class="rent-actions">
                                    <!-- 
                                        ===========================================
                                        BOUTON DE RETOUR
                                        ===========================================
                                        Lien vers la fonction de retour d'emprunt
                                    -->
                                    <a href="<?php echo url('rents/return/' . $rent['id']); ?>" 
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Êtes-vous sûr de vouloir retourner ce média ?')">
                                        <!-- 
                                            onclick="return confirm(...)" : 
                                            Affiche une boîte de confirmation JavaScript
                                            Si l'utilisateur clique "Annuler", le lien ne fonctionne pas
                                        -->
                                        <i class="fas fa-undo"></i> Retourner
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <!-- Fin de la boucle foreach -->
                </div>
            <?php endif; ?>
            <!-- Fin du if/else pour afficher soit la liste soit le message vide -->
        </div>
>>>>>>> main:views/rents/index.php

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