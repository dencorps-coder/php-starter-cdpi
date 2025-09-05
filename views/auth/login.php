<section class="hero-home">
    <div class="container register-container">
        <div class="hero-content register-header">
            <h1 class="hero-title">Connexion à Médiathèque</h1>
            <p class="hero-subtitle">Connectez-vous à votre compte</p>
        </div>
        <form method="POST" class="auth-form register-form" action="<?php echo url('auth/login'); ?>">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" required value="<?php echo escape(post('email', '')); ?>" placeholder="Email" class="register-input">
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required placeholder="Mot de passe" class="register-input">
            </div>
            <button type="submit" class="btn-pink btn-full register-btn">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
        </form>
        <div class="auth-footer register-footer">
            <p>Pas encore de compte ? <a href="<?php echo url('auth/register'); ?>">S'inscrire</a></p>
        </div>
    </div>
</section>