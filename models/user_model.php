<?php
// Modèle pour les utilisateurs

/**
 * Récupère un utilisateur par son email
 */
function get_user_by_email($email)
{
    $query = "SELECT * FROM users WHERE email = ? LIMIT 1";
    return db_select_one($query, [$email]);
}

/**
 * Récupère un utilisateur par son ID
 */
function get_user_by_id($id)
{
    $query = "SELECT * FROM users WHERE id = ? LIMIT 1";
    return db_select_one($query, [$id]);
}

/**
 * Crée un nouvel utilisateur
 */
function create_user($first_name, $last_name, $email, $password)
{
    $hashed_password = hash_password($password);
    $query = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";

    if (db_execute($query, [$first_name, $last_name, $email, $hashed_password])) {
        return db_last_insert_id();
    }

    return false;
}

/**
 * Met à jour un utilisateur
 */
function update_user($id, $first_name, $last_name, $email)
{
    $query = "UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?";
    return db_execute($query, [$first_name, $last_name, $email, $id]);
}

/**
 * Met à jour le mot de passe d'un utilisateur
 */
function update_user_password($id, $password)
{
    $hashed_password = hash_password($password);
    $query = "UPDATE users SET password = ? WHERE id = ?";
    return db_execute($query, [$hashed_password, $id]);
}

/**
 * Supprime un utilisateur
 */
function delete_user($id)
{
    $query = "DELETE FROM users WHERE id = ?";
    return db_execute($query, [$id]);
}

/**
 * Récupère tous les utilisateurs
 */
function get_all_users_dashboard($limit = null, $offset = 0)
{
    $query = "
        SELECT 
            u.id, 
            u.first_name, 
            u.last_name, 
            u.email,
            -- current rents (not returned yet)
            (SELECT COUNT(*) 
             FROM rents r 
             WHERE r.user_id = u.id 
               AND r.date_returned IS NULL) AS current_rents,
            -- late rents (not returned AND older than 14 days)
            (SELECT COUNT(*) 
             FROM rents r 
             WHERE r.user_id = u.id 
               AND r.date_returned IS NULL 
               AND r.date_created < (NOW() - INTERVAL 14 DAY)) AS late_rents
        FROM users u
        WHERE u.role = 'user'
        ORDER BY u.id DESC
    ";

    if ($limit !== null) {
        $query .= " LIMIT $offset, $limit";
    }

    return db_select($query);
}

/**
 * Compte le nombre total d'utilisateurs
 */
function count_users()
{
    $query = "SELECT COUNT(*) as total FROM users";
    $result = db_select_one($query);
    return $result['total'] ?? 0;
}

/**
 * Vérifie si un email existe déjà
 */
function email_exists($email, $exclude_id = null)
{
    $query = "SELECT COUNT(*) as count FROM users WHERE email = ?";
    $params = [$email];

    if ($exclude_id) {
        $query .= " AND id != ?";
        $params[] = $exclude_id;
    }

    $result = db_select_one($query, $params);
    return $result['count'] > 0;
}