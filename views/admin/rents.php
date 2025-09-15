<?php $now = time(); ?>
<!-- =========================
     ADMIN RENTS PAGE HEADER
============================== -->
<div class="page-header">
   <div class="container">
      <h1>Gestion des emprunts</h1>
      <p>Voir tous les emprunts des utilisateurs</p>
   </div>
</div>

<section class="admin-rents-section">
   <div class="container">

      <!-- =========================
             FLASH MESSAGES
        ============================ -->
      <?php if (isset($_SESSION['success'])): ?>
         <div class="alert alert-success">
            <?php echo escape($_SESSION['success']);
            unset($_SESSION['success']); ?>
         </div>
      <?php endif; ?>

      <?php if (isset($_SESSION['error'])): ?>
         <div class="alert alert-error">
            <?php echo escape($_SESSION['error']);
            unset($_SESSION['error']); ?>
         </div>
      <?php endif; ?>

      <!-- =========================
             LATE RENTS
        ============================ -->
      <h2>Emprunts en retard</h2>
      <?php if (!empty($late_rents)): ?>
         <div class="rents-grid">
            <?php foreach ($late_rents as $rent): ?>
               <?php
               $date_created = strtotime($rent['date_created']);
               $date_limit = strtotime('+14 days', $date_created);
               $days_late = floor(($now - $date_limit) / (60 * 60 * 24));
               ?>
               <div class="rent-card rent-late">
                  <div class="rent-header">
                     <h3><?php echo escape($rent['media_title'] ?? 'Média inconnu'); ?></h3>
                     <span class="rent-status status-late">En retard</span>
                  </div>
                  <div class="rent-details">
                     <p><strong>Utilisateur :</strong> <?php echo escape($rent['user_name'] ?? 'Utilisateur inconnu'); ?></p>
                     <p><strong>Type :</strong> <?php echo ucfirst($rent['media_type'] ?? 'inconnu'); ?></p>
                     <p><strong>Emprunté le :</strong> <?php echo date('d/m/Y', $date_created); ?></p>
                     <p><strong>Retour prévu :</strong> <?php echo date('d/m/Y', $date_limit); ?></p>
                     <p class="rent-late"><strong>En retard de :</strong> <?php echo $days_late; ?> jour(s)</p>
                  </div>
                  <div class="rent-actions">
                     <!-- Force Return Button -->
                     <a href="<?php echo url('admin/rents/force_return/' . $rent['id']); ?>" class="btn btn-warning btn-sm"
                        onclick="return confirm('Êtes-vous sûr de vouloir forcer le retour de ce média ?')">
                        <i class="fas fa-undo-alt"></i> Forcer retour
                     </a>
                  </div>
               </div>
            <?php endforeach; ?>
         </div>
      <?php else: ?>
         <p>Aucun emprunt en retard.</p>
      <?php endif; ?>

      <!-- =========================
             CURRENT RENTS
        ============================ -->
      <h2>Emprunts en cours</h2>
      <?php if (!empty($current_rents)): ?>
         <div class="rents-grid">
            <?php foreach ($current_rents as $rent): ?>
               <?php
               $date_created = strtotime($rent['date_created']);
               $date_limit = strtotime('+14 days', $date_created);
               $days_left = floor(($date_limit - $now) / (60 * 60 * 24));
               ?>
               <div class="rent-card rent-current">
                  <div class="rent-header">
                     <h3><?php echo escape($rent['media_title'] ?? 'Média inconnu'); ?></h3>
                     <span class="rent-status status-active">En cours</span>
                  </div>
                  <div class="rent-details">
                     <p><strong>Utilisateur :</strong> <?php echo escape($rent['user_name'] ?? 'Utilisateur inconnu'); ?></p>
                     <p><strong>Type :</strong> <?php echo ucfirst($rent['media_type'] ?? 'inconnu'); ?></p>
                     <p><strong>Emprunté le :</strong> <?php echo date('d/m/Y', $date_created); ?></p>
                     <p><strong>Retour prévu :</strong> <?php echo date('d/m/Y', $date_limit); ?></p>
                     <p class="rent-ok"><strong>Retour dans :</strong> <?php echo $days_left; ?> jour(s)</p>
                  </div>
                  <div class="rent-actions">
                     <!-- Force Return Button -->
                     <a href="<?php echo url('admin/force_return/' . $rent['id']); ?>" class="btn btn-warning btn-sm"
                        onclick="return confirm('Êtes-vous sûr de vouloir forcer le retour de ce média ?')">
                        <i class="fas fa-undo-alt"></i> Forcer retour
                     </a>
                  </div>
               </div>
            <?php endforeach; ?>
         </div>
      <?php else: ?>
         <p>Aucun emprunt en cours.</p>
      <?php endif; ?>

      <!-- =========================
             RETURNED RENTS
        ============================ -->
      <h2>Emprunts retournés</h2>
      <?php if (!empty($returned_rents)): ?>
         <div class="rents-grid">
            <?php foreach ($returned_rents as $rent): ?>
               <div class="rent-card rent-returned">
                  <div class="rent-header">
                     <h3><?php echo escape($rent['media_title'] ?? 'Média inconnu'); ?></h3>
                     <span class="rent-status status-finished">Retourné</span>
                  </div>
                  <div class="rent-details">
                     <p><strong>Utilisateur :</strong> <?php echo escape($rent['user_name'] ?? 'Utilisateur inconnu'); ?></p>
                     <p><strong>Type :</strong> <?php echo ucfirst($rent['media_type'] ?? 'inconnu'); ?></p>
                     <p><strong>Emprunté le :</strong> <?php echo date('d/m/Y', strtotime($rent['date_created'])); ?></p>
                     <p><strong>Retour le :</strong> <?php echo date('d/m/Y', strtotime($rent['date_returned'])); ?></p>
                  </div>
               </div>
            <?php endforeach; ?>
         </div>
      <?php else: ?>
         <p>Aucun emprunt retourné.</p>
      <?php endif; ?>

   </div>
</section>