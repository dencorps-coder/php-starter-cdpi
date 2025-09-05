<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? esc($title) . ' - ' . APP_NAME : APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="nav-brand">
                <a href="<?php echo url(); ?>">
                    <img src="<?php echo url('assets/images/logo.png'); ?>" alt="Logo" class="logo" style="height: 190px; vertical-align:middle; margin-right:16px;">
                </a>
            </div>
            <ul class="nav-menu">
                <li><a href="<?php echo url(); ?>">Accueil</a></li>
                <li><a href="<?php echo url('home/about'); ?>">À propos</a></li>
                <li><a href="<?php echo url('home/contact'); ?>">Contact</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="<?php echo url('auth/logout'); ?>">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="<?php echo url('auth/register'); ?>">Inscription</a></li>
                <?php endif; ?>
                <li><a href="<?php echo url('auth/login'); ?>" class="btn-mediatheque">Connexion</a></li>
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
                <img src="<?php echo url('assets/images/logo.png'); ?>" alt="Logo" class="logo" style="height:48px; vertical-align:middle; margin-right:8px;">
                <span class="brand-title"><?php echo APP_NAME; ?></span>
            </div>

            <p class="footer-copy">&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Tous droits réservés. | Version <?php echo APP_VERSION; ?></p>
        </div>
    </footer>

    <script src="<?php echo url('assets/js/app.js'); ?>"></script>
    <script>
        console.log("<?php echo url('assets/js/app.js'); ?>");
    </script>
</body>
</html>