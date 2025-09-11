<?php
// Contrôleur pour la page d'accueil

/**
 * Page d'accueil
 */
function home_index() {
    $medias = get_all_media();
    $data = [
        'title' => 'Accueil',
        'message' => 'MEDIATHEQUE',
        'medias' => $medias
    ];
    
    load_view_with_layout('home/index', $data);
}

/**
 * Page à propos
 */
function home_about() {
    $data = [
        'title' => 'À propos',
        'content' => 'Cette application est un starter kit PHP MVC développé avec une approche procédurale.'
    ];
    
    load_view_with_layout('home/about', $data);
}

/**
 * Page contact
 */
function home_contact() {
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
function home_profile() {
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
function home_test() {
    $data = [
        'title' => 'Page test',
        'message' => 'Bienvenue sur votre page test',
    ];
    
    load_view_with_layout('home/test', $data);
}

/**
 * Vérification des utilisateurs en base
 */
function home_check_users() {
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
function home_fix_users_table() {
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
function medias_show($id) {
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
    load_view_with_layout('medias/show', $data);
}

/**
 * Affiche la liste de tous les médias (si nécessaire)
 */
function medias_index() {
    // Rediriger vers la page d'accueil qui affiche déjà les médias
    redirect('');
}
?>