<?php

// Modèle pour la gestion des emprunts (rents)

/**
 * Récupère tous les emprunts d'un utilisateur
 * @param int $user_id
 * @return array
 */
function get_rents_by_user($user_id) {
    // Vérifier d'abord si la colonne status existe
    try {
        $query = "SELECT * FROM rents WHERE user_id = ? AND status = 'active'";
        return db_select($query, [$user_id]);
    } catch (PDOException $e) {
        // Si la colonne status n'existe pas, utiliser une requête sans status
        $query = "SELECT * FROM rents WHERE user_id = ?";
        return db_select($query, [$user_id]);
    }
}

/**
 * Vérifie si l'utilisateur a des emprunts en retard
 * @param int $user_id
 * @return bool
 */
function user_has_late_rents($user_id) {
    try {
        $query = "SELECT COUNT(*) as late FROM rents WHERE user_id = ? AND status = 'active' AND DATE_ADD(date_created, INTERVAL 14 DAY) < NOW()";
        $result = db_select_one($query, [$user_id]);
        return $result && $result['late'] > 0;
    } catch (PDOException $e) {
        // Si la colonne status n'existe pas, vérifier seulement la date
        $query = "SELECT COUNT(*) as late FROM rents WHERE user_id = ? AND DATE_ADD(date_created, INTERVAL 14 DAY) < NOW()";
        $result = db_select_one($query, [$user_id]);
        return $result && $result['late'] > 0;
    }
}

/**
 * Crée un nouvel emprunt pour un utilisateur et un média
 * @param int $user_id
 * @param int $media_id
 * @return bool
 */
function create_rent($user_id, $media_id) {
    try {
        $query = "INSERT INTO rents (user_id, media_id, date_created, status) VALUES (?, ?, NOW(), 'active')";
        return db_execute($query, [$user_id, $media_id]);
    } catch (PDOException $e) {
        // Si la colonne status n'existe pas, insérer sans status
        $query = "INSERT INTO rents (user_id, media_id, date_created) VALUES (?, ?, NOW())";
        return db_execute($query, [$user_id, $media_id]);
    }
}

/**
 * Récupère un emprunt par son id
 * @param int $rent_id
 * @return array|false
 */
function get_rent_by_id($rent_id) {
    $query = "SELECT * FROM rents WHERE id = ?";
    return db_select_one($query, [$rent_id]);
}

/**
 * Marque un emprunt comme retourné
 * @param int $rent_id
 * @return bool
 */
function return_rent($rent_id) {
    try {
        $query = "UPDATE rents SET status = 'finished' WHERE id = ?";
        return db_execute($query, [$rent_id]);
    } catch (PDOException $e) {
        // Si la colonne status n'existe pas, on ne peut pas marquer comme retourné
        // On peut supprimer l'emprunt ou ajouter une colonne return_date
        $query = "DELETE FROM rents WHERE id = ?";
        return db_execute($query, [$rent_id]);
    }
}

/**
 * Récupère tous les emprunts avec les informations des médias et utilisateurs
 * @return array
 */
function get_all_rents_with_details() {
    $query = "SELECT r.*, CONCAT(u.first_name, ' ', u.last_name) as username, m.title as media_title, m.media_type 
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
function is_media_borrowed($media_id) {
    $query = "SELECT COUNT(*) as count FROM rents WHERE media_id = ? AND status = 'active'";
    $result = db_select_one($query, [$media_id]);
    return $result && $result['count'] > 0;
}

/**
 * Récupère les emprunts en retard
 * @return array
 */
function get_late_rents() {
    $query = "SELECT r.*, CONCAT(u.first_name, ' ', u.last_name) as username, m.title as media_title 
              FROM rents r 
              JOIN users u ON r.user_id = u.id 
              JOIN medias m ON r.media_id = m.id 
              WHERE r.status = 'active' AND DATE_ADD(r.date_created, INTERVAL 14 DAY) < NOW()";
    return db_select($query);
}
