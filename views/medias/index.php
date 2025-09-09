<div class="page-header">
    <div class="container">
        <h1>Tous les médias</h1>
        <p>Explorez notre collection complète de livres, films et jeux</p>
    </div>
</div>

<section class="media-section">
    <div class="container">
        <div class="media-actions">
            <?php if (is_logged_in()): ?>
                <a href="<?php echo url('medias/create'); ?>" class="btn btn-pink">
                    <i class="fas fa-plus"></i> Ajouter un média
                </a>
            <?php endif; ?>
        </div>

        <?php if (!empty($medias)): ?>
            <div class="media-grid">
                <?php foreach ($medias as $media): ?>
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
                    <div class="media-card">
                        <div class="media-image-container">
                            <img src="<?php echo $imagePath; ?>" 
                                 alt="<?php e($media['title']); ?>" 
                                 class="media-image">
                        </div>
                        <div class="media-content">
                            <span class="media-type media-type-<?php e($media['media_type']); ?>">
                                <?php if ($media['media_type'] == 'book'): ?>
                                    <i class="fas fa-book"></i> Livre
                                <?php elseif ($media['media_type'] == 'movie'): ?>
                                    <i class="fas fa-film"></i> Film
                                <?php else: ?>
                                    <i class="fas fa-gamepad"></i> Jeu
                                <?php endif; ?>
                            </span>
                            <h3 class="media-title">
                                <a href="<?php echo url('medias/show/' . $media['id']); ?>">
                                    <?php e($media['title']); ?>
                                </a>
                            </h3>
                            <?php if ($media['media_genre']): ?>
                                <p class="media-genre"><?php e($media['media_genre']); ?></p>
                            <?php endif; ?>
                            <?php if ($media['year']): ?>
                                <p class="media-year"><?php e($media['year']); ?></p>
                            <?php endif; ?>
                            <p class="media-stock">
                                <span class="stock-number"><?php e($media['stock']); ?></span> exemplaire<?php echo $media['stock'] > 1 ? 's' : ''; ?> disponible<?php echo $media['stock'] > 1 ? 's' : ''; ?>
                            </p>
                            
                            <div class="media-actions">
                                <a href="<?php echo url('medias/show/' . $media['id']); ?>" class="btn btn-pink btn-sm">
                                    Voir détails
                                </a>
                                <?php if (is_logged_in()): ?>
                                    <a href="<?php echo url('medias/edit/' . $media['id']); ?>" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3>Aucun média trouvé</h3>
                <p>Il n'y a encore aucun média dans notre collection.</p>
                <?php if (is_logged_in()): ?>
                    <a href="<?php echo url('medias/create'); ?>" class="btn btn-pink">
                        Ajouter le premier média
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
