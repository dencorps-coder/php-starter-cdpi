<?php

// Modèle pour les jeux (games)

/*La fonctions "is_valid_platform" et "is_valid_min_age" ne touchent pas la DB,
 elles servent à rester cohérent et éviter des valeurs hors énum.*/

// Valide la platform (ENUM)
function is_valid_platform($platform)
{
    if ($platform === null) return true; //null dans le schema 
    $allowed = ['PC', 'PlayStation', 'Xbox', 'Nintendo', 'Mobile'];
    return in_array($platform, $allowed, true);
}

// Valide l'age minimum (ENUM)
function is_valid_min_age($age)
{
    if ($age === null) return true; //null dans le schema 
    $allowed = ['3', '7', '12', '16', '18'];
    return in_array($age, $allowed, true);
}

// Récupère un jeu par son id
function get_game_by_id($id)
{
    $query = "SELECT * FROM games WHERE id = ? LIMIT 1";
    return db_select_one($query, [$id]);
}

// Créer un nouveau jeu dans la table "games"
function create_game($media_id, $platform, $studio, $minimum_age) {
    if (!is_valid_platform($platform) || !is_valid_min_age($minimum_age)) {
        return false;
    }

    $query = "INSERT INTO games (media_id, platform, studio, minimum_age) VALUES (?, ?, ?, ?)";
    if (db_execute($query, [$media_id, $platform, $studio, $minimum_age])) {
        return db_last_insert_id();
    }

    return false;
}

// Met un jeu à jour
function update_game($id, $media_id, $platform, $studio, $minimum_age) {
    if (!is_valid_platform($platform) || !is_valid_min_age($minimum_age)) {
        return false;
    }

    $query = "UPDATE games SET media_id = ?, platform = ?, studio = ?, minimum_age = ? WHERE id = ?";
    return db_execute($query, [$media_id, $platform, $studio, $minimum_age, $id]);
}

// Supprimer un jeu
function delete_game($id) {
    $query = "DELETE FROM games WHERE id = ?";
    return db_execute($query[$id]);
}

// Liste des jeux par plateforme
function get_games_by_platform($platform, $limit = null, $offset = 0) {
    (!is_valid_platform($platform)) {
        return[]; 
    }
    $query = "SELECT id, media_id, platform, studio, minimum_age FROM games WHERE platform = ORDER BY id DESC";
    
    if ($limit !== null) {
        $query .= "LIMIT $offset, $limit";
    }
    return db_select($query, [$platform]);
}

// List des jeux par studio
function get_games_by_studio($studio_id, $limit = null, $offset = 0) {
    $query = "SELECT id, media_id, platform, studio, minimum_age FROM games WHERE studio = ? ORDER BY id DESC";

    if ($limit !== null) {
        $query .= "LIMIT $offset, limit";
    }
    return db_select($query, [$studio]);
}