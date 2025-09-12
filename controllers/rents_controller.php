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
            // Vérifier si le média est déjà emprunté
            if (is_media_borrowed($media_id)) {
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
    $medias = get_all_media(); // Depuis media_model
    $data = [
        'title' => 'Nouvel emprunt',
        'medias' => $medias
    ];
    
    load_view_with_layout('rents/create', $data);
}

/**
 * Retourner un emprunt
 */
function rents_return() {
    if (!is_logged_in()) { 
        redirect('auth/login');
    }

    $rent_id = $_GET['id'] ?? null;
    
    if ($rent_id && return_rent($rent_id)) {
        $_SESSION['success'] = "Emprunt retourné avec succès !";
    } else {
        $_SESSION['error'] = "Erreur lors du retour";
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

