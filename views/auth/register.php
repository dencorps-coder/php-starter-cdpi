<section class="hero-home">
    <div class="container register-container">
        <div class="hero-content register-header">
           <h1 class="hero-title">Bienvenue sur Médiathèque</h1>
<p class="hero-subtitle">Inscrivez-vous et profitez de Médiathèque</p>
        </div>
        <form method="POST" class="auth-form register-form">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <div class="form-row register-form-row">
                <div class="form-group">
                    <label for="last_name">Nom</label>
                    <input type="text" id="last_name" name="last_name" required value="<?php echo escape(post('last_name', '')); ?>" placeholder="Nom" class="register-input">
                </div>
                <div class="form-group">
                    <label for="first_name">Prénom</label>
                    <input type="text" id="first_name" name="first_name" required value="<?php echo escape(post('first_name', '')); ?>" placeholder="Prénom" class="register-input">
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required value="<?php echo escape(post('email', '')); ?>" placeholder="Email" class="register-input">
            </div>
            <div class="form-group">
                <label for="password">Définir un mot de passe</label>
                <input type="password" id="password" name="password" required placeholder="Définir un mot de passe" class="register-input" minlength="8">
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmez le mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirmez le mot de passe" class="register-input" minlength="8">
            </div>
            <button type="submit" class="btn-pink btn-full register-btn">
                Register
            </button>
        </form>
        <div class="auth-footer register-footer">
            <p>Déjà inscrit ? <a href="<?php echo url('auth/login'); ?>">Connectez-vous</a></p>

        </div>
    </div>
</section>