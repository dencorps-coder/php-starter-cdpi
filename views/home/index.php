<section class="hero-home">
    <div class="container">
        <div class="hero-content">

            <h1 class="hero-title">Médiathèque</h1>
            <p class="hero-subtitle">Films, livres, jeux... tout à portée d'échange.</p>
            <?php if (!is_logged_in()): ?>
        </div>
    <?php else: ?>
        <p class="welcome-message">
            <i class="fas fa-user"></i> Bienvenue, <?php e($_SESSION['user_name']); ?> !
        </p>
    <?php endif; ?>
    </div>
    <form class="search-form" method="GET" action="<?php echo url('search'); ?>">
        <input type="text" name="q" placeholder="Recherche par titre" class="search-input">
        <button type="submit" class="btn btn-pink">Rechercher</button>
    </form>
    </select>
    <div class="media-categories">
        <form class="filters-form" method="GET" action="<?php echo url('search'); ?>">
          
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