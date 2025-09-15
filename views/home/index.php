<section class="hero-home">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Médiathèque</h1>
            <p class="hero-subtitle">Films, livres, jeux... tout à portée d'échange.</p>
            <?php if (is_logged_in()): ?>
                <p class="welcome-message">
                    👋 Bienvenue, <?php e($_SESSION['user_name']); ?> !
                </p>
            <?php endif; ?>
        </div>
    </div>

    <div class="media-actions">
        <?php if ((is_logged_in()) && (is_admin())): ?>
            <a href="<?php echo url('medias/create'); ?>" class="btn btn-pink">
                ➕ Ajouter un média
            </a>
        <?php endif; ?>
    </div>

    <!-- Barre de recherche -->
    <form class="search-form" method="GET" action="<?php echo url('search'); ?>">
        <input type="text" name="q" placeholder="Recherche par titre" class="search-input">
        <button type="submit" class="btn btn-pink">Rechercher</button>
    </form>

    <!-- Filtres -->
    <div class="media-categories">
        <form class="filters-form" method="GET" action="<?php echo url('search'); ?>">
            <select name="type" class="filter-select">
                <option value="">Type de média</option>
                <option value="livre">Livres</option>
                <option value="film">Films</option>
                <option value="jeu">Jeux</option>
            </select>
            <select name="genre" class="filter-select">
                <option value="">Genre</option>
                <option value="action">Action</option>
                <option value="fantasy">Fantasy</option>
                <option value="sci-fi">Science-fiction</option>
                <option value="rpg">RPG</option>
                <option value="fps">FPS</option>
                <option value="mmo">MMO</option>
                <option value="strategy">Stratégie</option>
                <option value="romance">Romance</option>
                <option value="history">Histoire</option>
                <option value="biographie">Biographie</option>
                <option value="documentary">Documentaire</option>
                <option value="horror">Horreur</option>
            </select>
            <select name="disponibilite" class="filter-select">
                <option value="">Tous</option>
                <option value="disponible">Disponible</option>
            </select>
            <button type="submit" class="btn btn-pink">Filtrer</button>
        </form>
    </div>


    <section class="media-grid">
        <?php foreach ($data['medias'] as $media): ?>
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
                    <!-- Type (Livre / Film / Jeu) -->
                    <span class="media-type media-type-<?php e($media['media_type']); ?>">
                        <?php if ($media['media_type'] == 'book'): ?>
                            📖 Livre
                        <?php elseif ($media['media_type'] == 'movie'): ?>
                            🎬 Film
                        <?php else: ?>
                            🎮 Jeu
                        <?php endif; ?>
                    </span>

                    <h2><?php e($media['title']); ?></h2>
                    <p class="media-stock">Stock: <?php e($media['stock']); ?></p>

                    <div class="media-actions">
                        <a href="<?php echo url('home/media/' . $media['id']); ?>" class="btn btn-pink btn-sm">
                            Voir
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- pagination -->
    <?php if ($data['total_pages'] > 1): ?>
        <div class="pagination">
            <?php if ($data['current_page'] > 1): ?>
                <a href="<?php echo url('home/index?page=' . ($data['current_page'] - 1)); ?>" class="btn btn-pink">Précédent</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $data['total_pages']; $i++): ?>
                <?php if ($i == $data['current_page']): ?>
                    <span class="btn btn-pink active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="<?php echo url('home/index?page=' . $i); ?>" class="btn btn-pink"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($data['current_page'] < $data['total_pages']): ?>
                <a href="<?php echo url('home/index?page=' . ($data['current_page'] + 1)); ?>" class="btn btn-pink">Suivant</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</section>