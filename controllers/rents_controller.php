<?php
// controle des emprunts (rents)

/**
 * Affiche la page de gestion des emprunts (rents)
 * - Vérifie que l'utilisateur est connecté
 * - Récupère tous les emprunts en base
 * - Prépare les données pour la vue
 * - Charge la vue avec le layout principal
 */
function rents_index() {
    // 1. Vérifier si l'utilisateur est connecté, sinon rediriger vers la page de login
    if (!is_logged_in()) {
        redirect('auth/login');
    }

    // 2. Récupérer l'id de l'utilisateur connecté
    $user_id = current_user_id();

    // 3. Récupérer les emprunts de cet utilisateur
    $rents = get_rents_by_user($user_id); // À créer dans models/rent_model.php
    
    // 4. Vérifier si l'utilisateur peut encore emprunter (max 3)
    $can_borrow = count($rents) < 3;

    // 5. Préparer les données à envoyer à la vue
    $data = [
        'title' => 'Mes emprunts',
        'rents' => $rents,
        'can_borrow' => $can_borrow
    ];

    // 6. Charger la vue 'rents/index' avec le layout principal et les données
    load_view_with_layout('rents/index', $data);
    
    // load_view_with_layout('rents/create', $data);
    
}

/**
 * Créer un nouvel emprunt
 */
function rents_create() {
    if (!is_logged_in()) {
        redirect('auth/login');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user_id = current_user_id();
        $media_id = $_POST['media_id'] ?? null;

        if ($media_id) {
            // Vérifier si l'utilisateur peut encore emprunter (max 3)
            $current_rents = get_rents_by_user($user_id);
            if (count($current_rents) >= 3) {
                $_SESSION['error'] = "Vous avez atteint la limite de 3 emprunts simultanés";
            }
            // Vérifier si le média est déjà emprunté
            elseif (is_media_borrowed($media_id)) {
                $_SESSION['error'] = "Ce média est déjà emprunté";
            } else {
                // Créer l'emprunt
                if (create_rent($user_id, $media_id)) {
                    $_SESSION['success'] = "Emprunt créé avec succès !";
                } else {
                    $_SESSION['error'] = "Erreur lors de la création de l'emprunt";
                }
            }
        }
        
        redirect('rents');
    }

    // Afficher le formulaire de création
    $medias = get_media_by_id($media_id); 
    $data = [
        'title' => 'Nouvel emprunt',
        'medias' => $medias
    ];
    
    load_view_with_layout('rents/create', $data);
}

/**
 * Créer un emprunt directement (depuis la page de détail du média)
 */
function rents_create_direct() {
    if (!is_logged_in()) {
        redirect('auth/login');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Vérification du token CSRF
        $csrf_token = $_POST['csrf_token'] ?? '';
        if (empty($csrf_token) || !verify_csrf_token($csrf_token)) {
            $_SESSION['error'] = 'Token CSRF invalide. Veuillez réessayer.';
            redirect('rents');
            return;
        }
        
        $user_id = current_user_id();
        $media_id = $_POST['media_id'] ?? null;

        if ($media_id) {
            // Vérifier si l'utilisateur peut encore emprunter (max 3)
            $current_rents = get_rents_by_user($user_id);
            if (count($current_rents) >= 3) {
                $_SESSION['error'] = "Vous avez atteint la limite de 3 emprunts simultanés";
            }
            // Vérifier si le média est déjà emprunté
            elseif (is_media_borrowed($media_id)) {
                $_SESSION['error'] = "Ce média est déjà emprunté";
            } else {
                // Créer l'emprunt directement
                if (create_rent($user_id, $media_id)) {
                    $_SESSION['success'] = "Emprunt créé avec succès ! Vous pouvez le voir dans 'Mes emprunts'";
                } else {
                    $_SESSION['error'] = "Erreur lors de la création de l'emprunt";
                }
            }
        } else {
            $_SESSION['error'] = "ID du média manquant";
        }
        
        redirect('rents');
    } else {
        // Si ce n'est pas une requête POST, rediriger vers la page d'accueil
        redirect('');
    }
}

/**
 * Retourner un emprunt
 */
function rents_return($rent_id = null) {
    if (!is_logged_in()) { 
        redirect('auth/login');
    }

    // L'ID est passé en paramètre depuis l'URL (rents/return/4)
    if (!$rent_id) {
        $_SESSION['error'] = "ID d'emprunt manquant";
        redirect('rents');
        return;
    }
    
    // Vérifier que l'emprunt appartient à l'utilisateur connecté
    $rent = get_rent_by_id($rent_id);
    if (!$rent) {
        $_SESSION['error'] = "Emprunt introuvable (ID: $rent_id)";
        redirect('rents');
        return;
    }
    
    if ($rent['user_id'] != current_user_id()) {
        $_SESSION['error'] = "Vous n'êtes pas autorisé à retourner cet emprunt";
        redirect('rents');
        return;
    }
    
    // Marquer l'emprunt comme retourné
    if (return_rent($rent_id)) {
        $_SESSION['success'] = "Emprunt retourné avec succès !";
    } else {
        $_SESSION['error'] = "Erreur lors du retour de l'emprunt (ID: $rent_id)";
    }
    
    redirect('rents');
}

/**
 * Page de test pour les fonctions du modèle
 */
function rents_test() {
    if (!is_logged_in()) {
        redirect('auth/login');
    }

    $user_id = current_user_id();
    
    // Tester toutes les fonctions
    $test_results = [
        'user_rents' => get_rents_by_user($user_id),
        'has_late_rents' => user_has_late_rents($user_id),
        'all_rents_details' => get_all_rents_with_details(),
        'late_rents' => get_late_rents()
    ];
    
    $data = [
        'title' => 'Test des fonctions de location',
        'test_results' => $test_results
    ];
    
    load_view_with_layout('rents/test', $data);
}

