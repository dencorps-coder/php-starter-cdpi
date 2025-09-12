<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? esc($title) . ' - ' . APP_NAME : APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>">
</head>

<body>
    <header class="header">
        <nav class="navbar">
            <div class="nav-brand">
                <a href="<?php echo url(); ?>">
                    <img src="<?php echo url('assets/uploads/logo.png'); ?>" alt="Logo" class="logo"
                        style="height: 190px; vertical-align:middle; margin-right:16px;">
                </a>
            </div>

            <!-- Bouton hamburger pour mobile -->
            <button class="hamburger" id="hamburger">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>

            <ul class="nav-menu" id="nav-menu">
                <li><a href="<?php echo url(); ?>">Accueil</a></li>
                <li><a href="<?php echo url('home/about'); ?>">À propos</a></li>

                <?php if (is_logged_in()): ?>
                    <!-- Liens visibles uniquement si l'utilisateur est connecté -->
                    <li><a href="<?php echo url('rents/index'); ?>">Mes emprunts</a></li>
                    <?php if (is_user_admin()): ?>
                        <li><a href="<?php echo url('admin/rent'); ?>">Gestion des emprunts</a></li>
                        <li><a href="<?php echo url('admin/dashboard') ?>">Dashboard</a></li>
                    <?php endif ?>
                    <li><a href="<?php echo url('auth/logout'); ?>" class="btn-logout">Déconnexion</a></li>
                <?php else: ?>
                    <!-- Liens visibles uniquement si l'utilisateur n'est PAS connecté -->
                    <li><a href="<?php echo url('auth/register'); ?>">Inscription</a></li>
                    <li><a href="<?php echo url('auth/login'); ?>" class="btn-mediatheque">Connexion</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="main-content">
        <?php flash_messages(); ?>
        <?php echo $content ?? ''; ?>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <img src="<?php echo url('assets/uploads/logo.png'); ?>" alt="Logo" class="logo"
                    style="height:48px; vertical-align:middle; margin-right:8px;">
                <span class="brand-title"><?php echo APP_NAME; ?></span>
            </div>

            <p class="footer-copy">&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Tous droits réservés. |
                Version <?php echo APP_VERSION; ?></p>
        </div>
    </footer>

    <script src="<?php echo url('assets/js/app.js'); ?>"></script>
</body>

</html>