<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?php echo url('medias'); ?>">Médias</a> 
            <span class="separator">/</span>
            <span><?php e($media['title']); ?></span>
        </div>
        <h1><?php e($media['title']); ?></h1>
    </div>
</div>

<section class="media-detail">
    <div class="container">
        <div class="media-detail-grid">
            <!-- Image du média -->
            <div class="media-image-large">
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
                     alt="<?php e($media['title']); ?>" 
                     class="media-image">
            </div>

            <!-- Informations du média -->
            <div class="media-info">
                <div class="media-meta">
                    <span class="media-type media-type-<?php e($media['media_type']); ?>">
                        <?php if ($media['media_type'] == 'book'): ?>
                            <i class="fas fa-book"></i> Livre
                        <?php elseif ($media['media_type'] == 'movie'): ?>
                            <i class="fas fa-film"></i> Film
                        <?php else: ?>
                            <i class="fas fa-gamepad"></i> Jeu
                        <?php endif; ?>
                    </span>
                    
                    <?php if ($media['media_genre']): ?>
                        <span class="media-genre-tag"><?php e($media['media_genre']); ?></span>
                    <?php endif; ?>
                    
                    <?php if ($media['year']): ?>
                        <span class="media-year-tag"><?php e($media['year']); ?></span>
                    <?php endif; ?>
                </div>

                <h1 class="media-title-large"><?php e($media['title']); ?></h1>

                <?php if ($media['description']): ?>
                    <div class="media-description">
                        <h3>Description</h3>
                        <p><?php e($media['description']); ?></p>
                    </div>
                <?php endif; ?>

                <div class="media-availability">
                    <h3>Disponibilité</h3>
                    <div class="stock-info">
                        <span class="stock-number stock-<?php echo $media['stock'] > 0 ? 'available' : 'unavailable'; ?>">
                            <?php e($media['stock']); ?>
                        </span>
                        <span class="stock-text">
                            exemplaire<?php echo $media['stock'] > 1 ? 's' : ''; ?> 
                            <?php echo $media['stock'] > 0 ? 'disponible' . ($media['stock'] > 1 ? 's' : '') : 'non disponible'; ?>
                        </span>
                    </div>
                </div>

                <div class="media-actions-large">
                    <?php if ($media['stock'] > 0 && is_logged_in()): ?>
                        <a href="<?php echo url('rents/create/' . $media['id']); ?>" class="btn btn-pink">
                            <i class="fas fa-calendar-plus"></i> Emprunter
                        </a>
                    <?php endif; ?>
                    
                    <?php if (is_logged_in()): ?>
                        <a href="<?php echo url('medias/edit/' . $media['id']); ?>" class="btn btn-secondary">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="<?php echo url('medias/delete/' . $media['id']); ?>" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Informations techniques -->
        <div class="media-technical-info">
            <h3>Informations techniques</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>ID :</label>
                    <span><?php e($media['id']); ?></span>
                </div>
                <div class="info-item">
                    <label>Type :</label>
                    <span><?php e(ucfirst($media['media_type'])); ?></span>
                </div>
                <?php if ($media['media_genre']): ?>
                    <div class="info-item">
                        <label>Genre :</label>
                        <span><?php e($media['media_genre']); ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($media['year']): ?>
                    <div class="info-item">
                        <label>Année :</label>
                        <span><?php e($media['year']); ?></span>
                    </div>
                <?php endif; ?>
                <div class="info-item">
                    <label>Stock :</label>
                    <span><?php e($media['stock']); ?></span>
                </div>
                <div class="info-item">
                    <label>Ajouté le :</label>
                    <span><?php echo date('d/m/Y à H:i', strtotime($media['created_at'])); ?></span>
                </div>
                <?php if ($media['updated_at'] && $media['updated_at'] != $media['created_at']): ?>
                    <div class="info-item">
                        <label>Modifié le :</label>
                        <span><?php echo date('d/m/Y à H:i', strtotime($media['updated_at'])); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Navigation -->
        <div class="media-navigation">
            <a href="<?php echo url('medias'); ?>" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>
</section>
