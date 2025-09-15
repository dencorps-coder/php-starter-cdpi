<?php
// Contrôleur pour la page d'accueil

/**
 * Page d'accueil
 */
function home_index()
{
    // Number of media items to display per page
    $medias_per_page = 20;

    // Determine the current page from the query parameter "page"
    // If "page" is not set, default to 1
    // Ensure the page number is at least 1
    $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

    // Calculate the OFFSET for the SQL query
    // OFFSET determines how many rows to skip in the database
    // Formula: (current page - 1) * items per page
    $offset = ($page - 1) * $medias_per_page;

    // Fetch the media items for the current page using LIMIT and OFFSET
    // This returns only the slice of media for the page
    $medias = get_paginated_medias($medias_per_page, $offset);

    // Get the total number of media items in the database
    // This is used to calculate how many pages there are
    $total_medias_number = get_medias_count();

    // Calculate the total number of pages needed
    // ceil() ensures we round up (if 4.5 pages then becomes 5 pages) if the last page is not full
    $total_pages_number = ceil($total_medias_number / $medias_per_page);

    // Prepare the data array to pass to the view
    $data = [
        'title' => 'Accueil',             // Page title
        'message' => 'MEDIATHEQUE',       // Page subtitle or message
        'medias' => $medias,              // Media items for current page
        'current_page' => $page,          // Current page number for pagination links
        'total_pages' => $total_pages_number // Total pages for pagination
    ];

    load_view_with_layout('home/index', $data);
}


/**
 * Page à propos
 */
function home_about()
{
    $data = [
        'title' => 'À propos',
        'content' => 'Cette application est un starter kit PHP MVC développé avec une approche procédurale.'
    ];

    load_view_with_layout('home/about', $data);
}

/**
 * Page contact
 */
function home_contact()
{
    $data = [
        'title' => 'Contact'
    ];

    if (is_post()) {
        $name = clean_input(post('name'));
        $email = clean_input(post('email'));
        $message = clean_input(post('message'));

        // Validation simple
        if (empty($name) || empty($email) || empty($message)) {
            set_flash('error', 'Tous les champs sont obligatoires.');
        } elseif (!validate_email($email)) {
            set_flash('error', 'Adresse email invalide.');
        } else {
            // Ici vous pourriez envoyer l'email ou sauvegarder en base
            set_flash('success', 'Votre message a été envoyé avec succès !');
            redirect('home/contact');
        }
    }

    load_view_with_layout('home/contact', $data);
}


/**
 * Page profile
 */
function home_profile()
{
    $data = [
        'title' => 'Profile',
        'message' => 'Bienvenue sur votre profil',
        'content' => 'Cette application est un starter kit PHP MVC développé avec une approche procédurale.'
    ];

    load_view_with_layout('home/profile', $data);
}

/**
 * Page test
 */
function home_test()
{
    $data = [
        'title' => 'Page test',
        'message' => 'Bienvenue sur votre page test',
    ];

    load_view_with_layout('home/test', $data);
}

/**
 * Vérification des utilisateurs en base
 */
function home_check_users()
{
    $data = [
        'title' => 'Vérification Utilisateurs'
    ];

    try {
        // Vérifier si la table users existe
        $query = "SHOW TABLES LIKE 'users'";
        $table_exists = db_select($query);

        $data['table_exists'] = !empty($table_exists);

        if ($data['table_exists']) {
            // Structure de la table
            $query = "DESCRIBE users";
            $data['structure'] = db_select($query);

            // Compter les utilisateurs
            $query = "SELECT COUNT(*) as total FROM users";
            $count = db_select_one($query);
            $data['total_users'] = $count['total'];

            // Liste des utilisateurs si il y en a
            if ($data['total_users'] > 0) {
                $query = "SELECT id, first_name, last_name, email FROM users ORDER BY id DESC";
                $data['users'] = db_select($query);
            } else {
                $data['users'] = [];
            }
        }

        $data['error'] = null;

    } catch (Exception $e) {
        $data['error'] = $e->getMessage();
        $data['table_exists'] = false;
        $data['total_users'] = 0;
        $data['users'] = [];
    }

    load_view_with_layout('home/check_users', $data);
}

/**
 * Correction de la table users
 */
function home_fix_users_table()
{
    $action = get('action', 'check');

    $data = [
        'title' => 'Correction Table Users',
        'action' => $action
    ];

    try {
        if ($action === 'check') {
            // Vérifier la structure actuelle
            $query = "DESCRIBE users";
            $data['structure'] = db_select($query);

            // Vérifier si la colonne name existe
            $data['has_name_column'] = false;
            foreach ($data['structure'] as $column) {
                if ($column['Field'] === 'name') {
                    $data['has_name_column'] = true;
                    break;
                }
            }

        } elseif ($action === 'add_name_column') {
            // Ajouter la colonne name
            $query = "ALTER TABLE users ADD COLUMN name VARCHAR(100) NOT NULL DEFAULT ''";

            $data['success'] = db_execute($query);
            $data['message'] = $data['success'] ?
                'Colonne name ajoutée avec succès !' :
                'Erreur lors de l\'ajout de la colonne';

        } elseif ($action === 'recreate_table') {
            // Recréer la table complète
            $queries = [
                "DROP TABLE IF EXISTS users",
                "CREATE TABLE users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    role ENUM('user', 'admin') DEFAULT 'user',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                )"
            ];

            $data['success'] = true;
            foreach ($queries as $query) {
                if (!db_execute($query)) {
                    $data['success'] = false;
                    break;
                }
            }

            $data['message'] = $data['success'] ?
                'Table users recréée avec succès ! (Données précédentes supprimées)' :
                'Erreur lors de la recréation de la table';
        }

        $data['error'] = null;

    } catch (Exception $e) {
        $data['error'] = $e->getMessage();
        $data['success'] = false;
    }

    load_view_with_layout('home/fix_users_table', $data);
}

// Contrôleur pour la gestion des médias
/**
 * Affiche les détails d'un média
 * @param int $id ID du média
 */
function home_media($id)
{
    // Récupérer le média par son ID
    $media = get_media_by_id($id);
    if (!$media) {
        // Si le média n'existe pas, afficher une erreur 404
        load_404();
        return;
    }

    // Préparer les données pour la vue
    $data = [
        'title' => $media['title'],
        'media' => $media
    ];

    // Charger la vue avec le layout
    load_view_with_layout('home/media', $data);
}

?>