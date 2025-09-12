<?php

// Modèle pour la gestion des emprunts (rents)

/**
 * Récupère tous les emprunts d'un utilisateur
 * @param int $user_id
 * @return array
 */
function get_rents_by_user($user_id)
{
    $query = "SELECT * FROM rents WHERE user_id = ? AND return_date IS NULL";
    return db_select($query, [$user_id]);
}

/**
 * Vérifie si l'utilisateur a des emprunts en retard
 * @param int $user_id
 * @return bool
 */
function user_has_late_rents($user_id)
{
    $query = "SELECT COUNT(*) as late FROM rents WHERE user_id = ? AND status = 'En cours' AND due_date < NOW()";
    $result = db_select_one($query, [$user_id]);
    return $result && $result['late'] > 0;
}

/**
 * Crée un nouvel emprunt pour un utilisateur et un média
 * @param int $user_id
 * @param int $media_id
 * @return bool
 */
function create_rent($user_id, $media_id)
{
    // Date d'emprunt = aujourd'hui, date de retour prévue = +14 jours
    $borrow_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime('+14 days'));
    $query = "INSERT INTO rents (user_id, media_id, borrow_date, due_date, status) VALUES (?, ?, ?, ?, 'En cours')";
    return db_execute($query, [$user_id, $media_id, $borrow_date, $due_date]);
}

// /**
//  * Récupère un emprunt par son id
//  * @param int $rent_id
//  * @return array|false
//  */
// function get_rent_by_id($rent_id)
// {
//     $query = "SELECT * FROM rents WHERE id = ?";
//     return db_select_one($query, [$rent_id]);
// }

/**
 * Marque un emprunt comme retourné
 * @param int $rent_id
 * @return bool
 */
function return_rent($rent_id)
{
    $return_date = date('Y-m-d');
    $query = "UPDATE rents, return_date = ? WHERE id = ?";
    return db_execute($query, [$return_date, $rent_id]);
}

/**
 * Récupère tous les emprunts avec les informations des médias et utilisateurs
 * @return array
 */
function get_all_rents_with_details()
{
    $query = "SELECT r.*, u.username, m.title as media_title, m.type as media_type 
              FROM rents r 
              JOIN users u ON r.user_id = u.id 
              JOIN medias m ON r.media_id = m.id 
              ORDER BY r.date_created DESC";
    return db_select($query);
}

/**
 * Vérifie si un média est déjà emprunté
 * @param int $media_id
 * @return bool
 */
function is_media_borrowed($media_id)
{
    $query = "SELECT COUNT(*) as count FROM rents WHERE media_id = ? AND status = 'En cours'";
    $result = db_select_one($query, [$media_id]);
    return $result && $result['count'] > 0;
}

/**
 * Récupère les emprunts en retard
 * @return array
 */
function get_late_rents()
{
    $query = "SELECT r.*, u.username, m.title as media_title 
              FROM rents r 
              JOIN users u ON r.user_id = u.id 
              JOIN medias m ON r.media_id = m.id 
              WHERE r.status = 'En cours' AND r.due_date < NOW()";
    return db_select($query);
}


/**
 * recuperer tous les rents en cours
 */
function get_all_active_rents()
{
    //je prépare ma requete sql
    $query = "SELECT id, user_id, media_id, date_created
              FROM rents 
              WHERE date_returned
              IS NULL";
    return db_select($query);

}

// function is_user_admin() 
// {
//     $query = "SELECT first_name, last_name, role
//     FROM users
//     WHERE email = 'admin'";
//     return db_select($query);

// }
