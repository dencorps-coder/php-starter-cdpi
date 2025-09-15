<?php
// Contrôleur d'authentification

/**
 * Page de connexion
 */
function auth_login()
{

    // Rediriger si déjà connecté
    if (is_logged_in()) {
        redirect('home');
    }

    $data = [
        'title' => 'Connexion'
    ];

    if (is_post()) {
        // Vérification du token CSRF
        $csrf_token = post('csrf_token');
        if (empty($csrf_token) || !verify_csrf_token($csrf_token)) {
            set_flash('error', 'Token CSRF invalide. Veuillez réessayer.');
            redirect('auth/login');
            return;
        }
        
        $email = clean_input(post('email'));
        $password = post('password');

        if (empty($email) || empty($password)) {
            set_flash('error', 'Email et mot de passe obligatoires.');
        } else {
            // Rechercher l'utilisateur
            $user = get_user_by_email($email);


            if ($user && verify_password($password, $user['password'])) {
                // Connexion réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                set_flash('success', 'Connexion réussie !');
                redirect('home');
            } else {
                set_flash('error', 'Email ou mot de passe incorrect.');
            }
        }
    }

    load_view_with_layout('auth/login', $data);
}

/**
 * Page d'inscription
 */
function auth_register()
{
    // Rediriger si déjà connecté
    if (is_logged_in()) {
        redirect('home');
    }

    $data = [
        'title' => 'Inscription'
    ];

    if (is_post()) {
        // Vérification du token CSRF
        $csrf_token = post('csrf_token');
        if (empty($csrf_token) || !verify_csrf_token($csrf_token)) {
            set_flash('error', 'Token CSRF invalide. Veuillez réessayer.');
            redirect('auth/register');
            return;
        }
        
        $first_name = clean_input(post('first_name'));
        $last_name = clean_input(post('last_name'));
        $email = clean_input(post('email'));
        $password = post('password');
        $confirm_password = post('confirm_password');

        // Créer le nom complet
        $name = trim($first_name . ' ' . $last_name);

        // DEBUG TEMPORAIRE - à supprimer après test
        // var_dump(['first_name' => $first_name, 'last_name' => $last_name, 'email' => $email, 'password_set' => !empty($password)]);

        // Validation
        if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
            set_flash('error', 'Tous les champs sont obligatoires.');
        } elseif (!validate_email($email)) {
            set_flash('error', 'Adresse email invalide.');
        } elseif (get_user_by_email($email)) {
            set_flash('error', 'Cette adresse email est déjà utilisée.');
        } elseif ($password !== $confirm_password) {
            set_flash('error', 'Les mots de passe ne correspondent pas.');
        } else {
            $password_errors = validate_password($password);
            if (!empty($password_errors)) {
                foreach ($password_errors as $error) {
                    set_flash('error', $error);
                    load_view_with_layout('auth/register', $data);
                }
            } else {
                // Créer l'utilisateur
                $user_id = create_user($first_name, $last_name, $email, $password);

                if ($user_id) {
                    set_flash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
                    redirect('auth/login');
                } else {
                    set_flash('error', 'Erreur lors de l\'inscription.');
                }
            }
        }
    }

    load_view_with_layout('auth/register', $data);
}

/**
 * Déconnexion
 */
function auth_logout()
{
    logout();
}
