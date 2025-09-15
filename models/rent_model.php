<?php

// Modèle pour la gestion des emprunts (rents)

/**
 * Récupère tous les emprunts d'un utilisateur
 * @param int $user_id
 * @return array
 */
function get_rents_by_user($user_id)
{
    // Récupérer tous les emprunts actifs avec les informations du média
    $query = "SELECT r.*, m.title as media_title, m.media_type, m.description 
              FROM rents r 
              LEFT JOIN medias m ON r.media_id = m.id 
              WHERE r.user_id = ? AND r.date_returned IS NULL 
              ORDER BY r.date_created DESC";
    return db_select($query, [$user_id]);
}

/**
 * Vérifie si l'utilisateur a des emprunts en retard
 * @param int $user_id
 * @return bool
 */
function user_has_late_rents($user_id)
{
    // Vérifier les emprunts en retard (date_returned IS NULL et date dépassée)
    $query = "SELECT COUNT(*) as late FROM rents WHERE user_id = ? AND date_returned IS NULL AND DATE_ADD(date_created, INTERVAL 14 DAY) < NOW()";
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
    // Créer un nouvel emprunt (date_returned sera NULL par défaut)
    $query = "INSERT INTO rents (user_id, media_id, date_created) VALUES (?, ?, NOW())";
    return db_execute($query, [$user_id, $media_id]);
}

// /**
//  * Récupère un emprunt par son id
//  * @param int $rent_id
//  * @return array|false
//  */
function get_rent_by_id($rent_id)
{
    $query = "SELECT * FROM rents WHERE id = ?";
    return db_select_one($query, [$rent_id]);
}

/**
 * Marque un emprunt comme retourné
 * @param int $rent_id
 * @return bool
 */
function return_rent($rent_id)
{
    // Marquer l'emprunt comme retourné en mettant la date de retour
    $query = "UPDATE rents SET date_returned = NOW() WHERE id = ?";
    return db_execute($query, [$rent_id]);
}

/**
 * Récupère tous les emprunts avec les informations des médias et utilisateurs
 * @return array
 */
function get_all_rents_with_details()
{
    $query = "SELECT r.*, 
                     CONCAT(u.first_name, ' ', u.last_name) AS user_name,
                     m.title AS media_title, 
                     m.media_type
              FROM rents r
              LEFT JOIN users u ON r.user_id = u.id
              LEFT JOIN medias m ON r.media_id = m.id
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

    $query = "SELECT COUNT(*) as count FROM rents WHERE media_id = ? AND date_returned IS NULL";
    $result = db_select_one($query, [$media_id]);
    $active_rents = (int) $result['count'];

    // Get total stock from medias table
    $stock_query = "SELECT stock FROM medias WHERE id = ?";
    $stock_result = db_select_one($stock_query, [$media_id]);
    $media_stock = (int) $stock_result['stock'];

    // If active rents are >= stock, then media is fully borrowed
    return $active_rents >= $media_stock;

}

/**
 * Récupère les emprunts en retard
 * @return array
 */
function get_late_rents()
{
    // Récupérer les emprunts en retard (date_returned IS NULL et date dépassée)
    $query = "SELECT r.*, CONCAT(u.first_name, ' ', u.last_name) as username, m.title as media_title 
              FROM rents r 
              JOIN users u ON r.user_id = u.id 
              JOIN medias m ON r.media_id = m.id 
              WHERE r.date_returned IS NULL AND DATE_ADD(r.date_created, INTERVAL 14 DAY) < NOW()";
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