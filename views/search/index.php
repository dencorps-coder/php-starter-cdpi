<div class="page-header">
    <div class="container">
        <h1>Recherche dans les médias</h1>
        <?php if (!empty($query)): ?>
            <p>Résultats pour : "<strong><?php e($query); ?></strong>"</p>
        <?php endif; ?>
        <p><?php e($total_results); ?> média<?php echo $total_results > 1 ? 's' : ''; ?> trouvé<?php echo $total_results > 1 ? 's' : ''; ?></p>
    </div>
</div>

<section class="search-section">
    <div class="container">
        <!-- Formulaires de recherche et filtres -->
        <div class="search-filters">
            <!-- Barre de recherche -->
            <form class="search-form" method="GET" action="<?php echo url('search'); ?>">
                <div class="search-input-group">
                    <input type="text" 
                           name="q" 
                           value="<?php e($query); ?>"
                           placeholder="Recherche par titre" 
                           class="search-input">
                    <button type="submit" class="btn btn-pink">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </div>
                
                <!-- Conservation des filtres existants -->
                <?php if (!empty($type)): ?>
                    <input type="hidden" name="type" value="<?php e($type); ?>">
                <?php endif; ?>
                <?php if (!empty($genre)): ?>
                    <input type="hidden" name="genre" value="<?php e($genre); ?>">
                <?php endif; ?>
                <?php if (!empty($disponibilite)): ?>
                    <input type="hidden" name="disponibilite" value="<?php e($disponibilite); ?>">
                <?php endif; ?>
            </form>

            <!-- Filtres -->
            <form class="filters-form" method="GET" action="<?php echo url('search'); ?>">
                <!-- Conservation de la recherche -->
                <?php if (!empty($query)): ?>
                    <input type="hidden" name="q" value="<?php e($query); ?>">
                <?php endif; ?>

                <div class="filters-row">
                    <select name="type" class="filter-select">
                        <option value="">Type de média</option>
                        <option value="livre" <?php echo $type === 'livre' ? 'selected' : ''; ?>>Livres</option>
                        <option value="film" <?php echo $type === 'film' ? 'selected' : ''; ?>>Films</option>
                        <option value="jeu" <?php echo $type === 'jeu' ? 'selected' : ''; ?>>Jeux</option>
                    </select>

                    <select name="genre" class="filter-select">
                        <option value="">Genre</option>
                        <option value="action" <?php echo $genre === 'action' ? 'selected' : ''; ?>>Action</option>
                        <option value="fantasy" <?php echo $genre === 'fantasy' ? 'selected' : ''; ?>>Fantasy</option>
                        <option value="sci-fi" <?php echo $genre === 'sci-fi' ? 'selected' : ''; ?>>Science-fiction</option>
                        <option value="rpg" <?php echo $genre === 'rpg' ? 'selected' : ''; ?>>RPG</option>
                        <option value="fps" <?php echo $genre === 'fps' ? 'selected' : ''; ?>>FPS</option>
                        <option value="mmo" <?php echo $genre === 'mmo' ? 'selected' : ''; ?>>MMO</option>
                        <option value="strategy" <?php echo $genre === 'strategy' ? 'selected' : ''; ?>>Stratégie</option>
                        <option value="romance" <?php echo $genre === 'romance' ? 'selected' : ''; ?>>Romance</option>
                        <option value="history" <?php echo $genre === 'history' ? 'selected' : ''; ?>>Histoire</option>
                        <option value="biographie" <?php echo $genre === 'biographie' ? 'selected' : ''; ?>>Biographie</option>
                        <option value="documentary" <?php echo $genre === 'documentary' ? 'selected' : ''; ?>>Documentaire</option>
                        <option value="horror" <?php echo $genre === 'horror' ? 'selected' : ''; ?>>Horreur</option>
                    </select>

                    <select name="disponibilite" class="filter-select">
                        <option value="">Tous</option>
                        <option value="disponible" <?php echo $disponibilite === 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                    </select>

                    <button type="submit" class="btn btn-pink">
                        <i class="fas fa-filter"></i> Filtrer
                    </button>
                </div>
            </form>

            <!-- Lien pour réinitialiser les filtres -->
            <div class="reset-filters">
                <a href="<?php echo url('search'); ?>" class="btn btn-outline btn-sm">
                    <i class="fas fa-times"></i> Effacer les filtres
                </a>
            </div>
        </div>

        <!-- Résultats de la recherche -->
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
                                <span class="stock-number <?php echo $media['stock'] > 0 ? 'stock-available' : 'stock-unavailable'; ?>">
                                    <?php e($media['stock']); ?>
                                </span> 
                                exemplaire<?php echo $media['stock'] > 1 ? 's' : ''; ?> 
                                <?php echo $media['stock'] > 0 ? 'disponible' . ($media['stock'] > 1 ? 's' : '') : 'non disponible'; ?>
                            </p>
                            
                            <div class="media-actions">
                                <a href="<?php echo url('medias/show/' . $media['id']); ?>" class="btn btn-pink btn-sm">
                                    <i class="fas fa-eye"></i> Voir détails
                                </a>
                                <?php if ($media['stock'] > 0 && is_logged_in()): ?>
                                    <a href="<?php echo url('rents/create/' . $media['id']); ?>" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-calendar-plus"></i> Emprunter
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
                    <i class="fas fa-search"></i>
                </div>
                <h3>Aucun résultat trouvé</h3>
                <p>Essayez avec d'autres mots-clés ou modifiez vos filtres.</p>
                <a href="<?php echo url('medias'); ?>" class="btn btn-pink">
                    <i class="fas fa-list"></i> Voir tous les médias
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
