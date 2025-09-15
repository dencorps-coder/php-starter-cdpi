<!-- Header cohérent avec l'accueil -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Nouvel emprunt</h1>
            <p>Choisissez un média à emprunter pour 14 jours</p>
            
            <!-- Breadcrumb discret -->
            <div class="breadcrumb">
                <a href="<?php echo url('rents'); ?>">Mes emprunts</a> 
                <span class="separator">/</span>
                <span>Nouvel emprunt</span>
            </div>
        </div>
    </div>
</section>

<section class="rent-create-section">
    <div class="container">
        <!-- Messages flash -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo escape($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Vérification de la limite d'emprunts -->
        <?php 
        $user_id = current_user_id();
        $current_rents = get_rents_by_user($user_id);
        if (count($current_rents) >= 3): 
        ?>
            <div class="alert alert-warning">
                <strong>Limite atteinte !</strong> Vous avez déjà 3 emprunts en cours. 
                Vous devez retourner un média avant d'en emprunter un nouveau.
                <a href="<?php echo url('rents'); ?>" class="btn btn-outline" style="margin-top: 1rem;">
                    Voir mes emprunts
                </a>
            </div>
        <?php endif; ?>

        <!-- Formulaire de sélection -->
        <div class="rent-create-form">
            <form method="POST" action="<?php echo url('rents/create'); ?>">
                <div class="form-group">
                    <label for="media_id">Sélectionner un média :</label>
                    <select name="media_id" id="media_id" class="filter-select" required>
                        <option value="">-- Choisir un média --</option>
                        <?php if (isset($medias) && !empty($medias)): ?>
                            <?php foreach ($medias as $media): ?>
                                <option value="<?php echo $media['id']; ?>" 
                                        data-type="<?php echo $media['media_type']; ?>"
                                        data-stock="<?php echo $media['stock']; ?>">
                                    <?php echo escape($media['title']); ?> 
                                    (<?php echo ucfirst($media['media_type']); ?> - Stock: <?php echo $media['stock']; ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Informations sur l'emprunt -->
                <div class="rent-info-box">
                    <h3>Règles d'emprunt</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Durée :</strong> 14 jours
                        </div>
                        <div class="info-item">
                            <strong>Limite :</strong> Maximum 3 emprunts simultanés
                        </div>
                        <div class="info-item">
                            <strong>Retour :</strong> Automatique après 14 jours
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-pink">
                        Créer l'emprunt
                    </button>
                    <a href="<?php echo url('rents'); ?>" class="btn btn-outline">
                        Annuler
                    </a>
                </div>
            </form>
        </div>

        <!-- Liste des médias disponibles - style cohérent avec l'accueil -->
        <div class="available-medias">
            <h2>Médias disponibles</h2>
            <?php if (isset($medias) && !empty($medias)): ?>
                <div class="media-grid">
                    <?php foreach ($medias as $media): ?>
                        <div class="media-card">
                            <div class="media-image-container">
                                <?php
                                $imagePath = $media['image']
                                    ? url($media['image'])
                                    : (
                                        $media['media_type'] === 'book'
                                        ? url('assets/images/media/book.jpg')
                                        : ($media['media_type'] === 'movie'
                                            ? url('assets/images/media/movie.jpg')
                                            : url('assets/images/media/game.jpg'))
                                    );
                                ?>
                                <img src="<?php echo $imagePath; ?>" 
                                     alt="<?php echo escape($media['title']); ?>" 
                                     class="media-image">
                            </div>
                            <div class="media-content">
                                <h3><?php echo escape($media['title']); ?></h3>
                                <p class="media-stock">Stock: <?php echo $media['stock']; ?></p>
                                <p class="media-type"><?php echo ucfirst($media['media_type']); ?></p>
                                <div class="media-actions">
                                    <button type="button" 
                                            class="btn btn-pink btn-sm select-media"
                                            data-media-id="<?php echo $media['id']; ?>">
                                        Sélectionner
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>Aucun média disponible</h3>
                    <p>Il n'y a actuellement aucun média disponible pour l'emprunt.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

