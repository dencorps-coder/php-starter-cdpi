<!-- Header cohérent avec l'accueil -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Recherche dans les médias</h1>
            <p>Résultats de votre recherche</p>

            <!-- Breadcrumb discret -->
            <div class="breadcrumb">
                <a href="<?php echo url(); ?>">Accueil</a>
                <span class="separator">/</span>
                <span>Recherche</span>
            </div>
        </div>
    </div>
</section>

<section class="search-results-section">
    <div class="container">
        <!-- Formulaire de recherche -->
        <div class="search-form-container">
            <form class="search-form" method="GET" action="<?php echo url('search'); ?>">
                <input type="text" name="q" placeholder="Recherche par titre" class="search-input"
                    value="<?php echo e($query ?? ''); ?>">
                <button type="submit" class="btn btn-pink">Rechercher</button>
            </form>

            <!-- Filtres -->
            <form class="filters-form" method="GET" action="<?php echo url('search'); ?>">
                <input type="hidden" name="q" value="<?php echo e($query ?? ''); ?>">

                <select name="type" class="filter-select">
                    <option value="">Type de média</option>
                    <option value="livre" <?php echo ($type ?? '') === 'livre' ? 'selected' : ''; ?>>Livres</option>
                    <option value="film" <?php echo ($type ?? '') === 'film' ? 'selected' : ''; ?>>Films</option>
                    <option value="jeu" <?php echo ($type ?? '') === 'jeu' ? 'selected' : ''; ?>>Jeux</option>
                </select>

                <select name="genre" class="filter-select">
                    <option value="">Genre</option>
                    <option value="action" <?php echo ($genre ?? '') === 'action' ? 'selected' : ''; ?>>Action</option>
                    <option value="fantasy" <?php echo ($genre ?? '') === 'fantasy' ? 'selected' : ''; ?>>Fantasy</option>
                    <option value="sci-fi" <?php echo ($genre ?? '') === 'sci-fi' ? 'selected' : ''; ?>>Science-Fiction
                    </option>
                    <option value="horror" <?php echo ($genre ?? '') === 'horror' ? 'selected' : ''; ?>>Horreur</option>
                    <option value="crime" <?php echo ($genre ?? '') === 'crime' ? 'selected' : ''; ?>>Crime</option>
                    <option value="romance" <?php echo ($genre ?? '') === 'romance' ? 'selected' : ''; ?>>Romance</option>
                    <option value="history" <?php echo ($genre ?? '') === 'history' ? 'selected' : ''; ?>>Histoire
                    </option>
                    <option value="biography" <?php echo ($genre ?? '') === 'biography' ? 'selected' : ''; ?>>Biographie
                    </option>
                    <option value="documentary" <?php echo ($genre ?? '') === 'documentary' ? 'selected' : ''; ?>>
                        Documentaire</option>
                </select>

                <select name="disponibilite" class="filter-select">
                    <option value="">Disponibilité</option>
                    <option value="disponible" <?php echo ($disponibilite ?? '') === 'disponible' ? 'selected' : ''; ?>>
                        Disponible</option>
                </select>

                <button type="submit" class="btn btn-outline">Filtrer</button>
            </form>
        </div>

        <!-- Résultats de recherche -->
        <div class="search-results">
            <?php if (!empty($query) || !empty($type) || !empty($genre) || !empty($disponibilite)): ?>
                <div class="results-header">
                    <h2>
                        <?php if (!empty($query)): ?>
                            Recherche pour "<?php echo e($query); ?>"
                        <?php else: ?>
                            Résultats filtrés
                        <?php endif; ?>
                    </h2>
                    <p class="results-count"><?php echo $total_results ?? 0; ?>
                        résultat<?php echo ($total_results ?? 0) > 1 ? 's' : ''; ?>
                        trouvé<?php echo ($total_results ?? 0) > 1 ? 's' : ''; ?></p>
                </div>
            <?php endif; ?>

            <?php if (empty($medias)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">🔍</div>
                    <h3>Aucun résultat trouvé</h3>
                    <p>Essayez de modifier vos critères de recherche ou vos filtres.</p>
                    <a href="<?php echo url(); ?>" class="btn btn-pink">Voir tous les médias</a>
                </div>
            <?php else: ?>
                <div class="media-grid">
                    <?php foreach ($medias as $media): ?>
                        <?php
                        $imagePath = $media['image']
                            ? url($media['image'])
                            : (
                                $media['media_type'] === 'book'
                                ? url('assets/uploads/covers/book.jpg')
                                : ($media['media_type'] === 'movie'
                                    ? url('assets/uploads/covers/movie.jpg')
                                    : url('assets/uploads/covers/game.jpg'))
                            );
                        ?>
                        <div class="media-card">
                            <div class="media-image-container">
                                <img src="<?php echo $imagePath; ?>"
                                    alt="<?php if ($media['media_type'] == 'book'): ?>Livre<?php elseif ($media['media_type'] == 'movie'): ?>Film<?php elseif ($media['media_type'] == 'game'): ?>Jeu<?php endif; ?>"
                                    class="media-image">
                            </div>
                            <div class="media-content">
                                <h2><?php e($media['title']); ?></h2>
                                <p class="media-stock">Stock: <?php e($media['stock']); ?></p>
                                <div class="media-actions">
                                    <a href="<?php echo url('medias/show/' . $media['id']); ?>" class="btn btn-pink btn-sm">
                                        Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($data['total_pages'] > 1): ?>
                <div class="pagination">
                    <?php if ($data['current_page'] > 1): ?>
                        <a href="<?php echo url('search?q=' . urlencode($data['query'])
                            . '&type=' . urlencode($data['type'])
                            . '&genre=' . urlencode($data['genre'])
                            . '&disponibilite=' . urlencode($data['disponibilite'])
                            . '&page=' . ($data['current_page'] - 1)); ?>" class="btn btn-pink">Précédent</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $data['total_pages']; $i++): ?>
                        <?php if ($i == $data['current_page']): ?>
                            <span class="btn btn-pink active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="<?php echo url('search?q=' . urlencode($data['query'])
                                . '&type=' . urlencode($data['type'])
                                . '&genre=' . urlencode($data['genre'])
                                . '&disponibilite=' . urlencode($data['disponibilite'])
                                . '&page=' . $i); ?>" class="btn btn-pink"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($data['current_page'] < $data['total_pages']): ?>
                        <a href="<?php echo url('search?q=' . urlencode($data['query'])
                            . '&type=' . urlencode($data['type'])
                            . '&genre=' . urlencode($data['genre'])
                            . '&disponibilite=' . urlencode($data['disponibilite'])
                            . '&page=' . ($data['current_page'] + 1)); ?>" class="btn btn-pink">Suivant</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>