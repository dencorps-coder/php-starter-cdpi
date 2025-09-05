<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page non trouvée - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="error-container">
        <div class="error-content">
            <div class="error-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1 class="hero-title">404</h1>
            <h2 class="hero-subtitle">Page non trouvée</h2>
            <div class="error-404-actions" style="display:flex;gap:1rem;justify-content:center;margin-top:2rem;">
                <a href="<?php echo url(); ?>" class="btn-pink"><i class="fas fa-home"></i> Retour à l'accueil</a>
                
        </div>
    </div>
</body>
</html> 