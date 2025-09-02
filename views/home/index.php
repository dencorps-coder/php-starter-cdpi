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
        <div class="media-categories">
            <form class="filters-form" method="GET" action="<?php echo url('search'); ?>">
                <select name="genre" class="filter-select">
                    <option value="">Genre</option>
                    <option value="action">Action</option>
                    <option value="fantasy">Drame</option>
                    <option value="sci-fi">Comédie</option>
                    <option value="rpg">Comédie</option>
                    <option value="fps">Comédie</option>
                    <option value="mmo">Comédie</option>
                    <option value="strategy">Comédie</option>
                    <option value="romance">Comédie</option>
                    <option value="history">Comédie</option>
                    <option value="biographie">Comédie</option>

                </select>
                <select name="type" class="filter-select">
                    <option value="">Type de média</option>
                    <option value="livre">Livre</option>
                    <option value="film">Film</option>
                    <option value="jeu">jeux</option>
                </select>
                <select name="disponibilite" class="filter-select">
                    <option value="">Disponibilité</option>
                    <option value="disponible">Disponible</option>
                    <option value="indisponible">Indisponible</option>
                </select>
                <button type="submit" class="btn btn-pink">Filtrer</button>
            </form>
        </div>
        <div class="media-categories">

        <div class="pdf-section">
            <img src="<?php echo url('assets/images/pdf-icon.png'); ?>" alt="PDF" class="pdf-icon">
            <span class="pdf-label">PDF</span>
        </div>
    </div>
</section>