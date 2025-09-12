<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?php echo url('medias'); ?>">Médias</a> 
            <span class="separator">/</span>
            <a href="<?php echo url('medias/show/' . $media['id']); ?>"><?php e($media['title']); ?></a>
            <span class="separator">/</span>
            <span>Supprimer</span>
        </div>
        <h1>Supprimer le média</h1>
    </div>
</div>

<section class="delete-confirmation">
    <div class="container">
        <div class="warning-box">
            <div class="warning-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="warning-content">
                <h2>Attention !</h2>
                <p>Vous êtes sur le point de supprimer définitivement ce média :</p>
                
                <div class="media-preview">
                    <div class="media-preview-image">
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
                             class="preview-image">
                    </div>
                    <div class="media-preview-info">
                        <h3><?php e($media['title']); ?></h3>
                        <p class="media-type">
                            <?php if ($media['media_type'] == 'book'): ?>
                                <i class="fas fa-book"></i> Livre
                            <?php elseif ($media['media_type'] == 'movie'): ?>
                                <i class="fas fa-film"></i> Film
                            <?php else: ?>
                                <i class="fas fa-gamepad"></i> Jeu
                            <?php endif; ?>
                        </p>
                        <?php if ($media['media_genre']): ?>
                            <p class="media-genre"><?php e($media['media_genre']); ?></p>
                        <?php endif; ?>
                        <?php if ($media['year']): ?>
                            <p class="media-year"><?php e($media['year']); ?></p>
                        <?php endif; ?>
                        <p class="media-stock">Stock disponible : <?php e($media['stock']); ?></p>
                    </div>
                </div>

                <div class="warning-consequences">
                    <h4>⚠️ Conséquences de cette action :</h4>
                    <ul>
                        <li>Le média sera supprimé définitivement</li>
                        <li>Toutes les informations associées seront perdues</li>
                        <li>Les emprunts en cours de ce média seront affectés</li>
                        <li><strong>Cette action est irréversible</strong></li>
                    </ul>
                </div>

                <div class="confirmation-form">
                    <form method="POST" class="delete-form">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        
                        <div class="form-actions">
                            <a href="<?php echo url('medias/show/' . $media['id']); ?>" class="btn btn-outline">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous vraiment sûr(e) de vouloir supprimer ce média ?');">
                                <i class="fas fa-trash"></i> Oui, supprimer définitivement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
