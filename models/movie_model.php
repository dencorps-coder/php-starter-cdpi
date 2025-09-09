<?php

// Valider la durée d'un film

function is_valid_duration($duration)
{
    if ($duration === null) return true;

    // autoriser une string numerique
    // "ctype" renvoi true si tous les caractères de la chaîne sont des chiffres 0–9
    if (!ctype_digit($duration)) {
        return false;
    }

    $duration = (int) $duration;
    return $duration >= 1 && $duration <= 999; // Entre 1 minute et 999 minutes
}

// Valide la classication

function is_valid_classification($classification)
{
    if ($classification === null) return false;

    $allowed = ['12', '16', '18'];
    return in_array((string)$classification, $allowed, true);
}

// Récupère un film par son id
function get_movie_by_id($id)
{
    $query = "SELECT * FROM movies WHERE id = ? LIMIT 1";
    return db_select_one($query, [$id]);
}

// Récupère un film par son média
function get_movie_by_media_id($media_id)
{
    $query = "SELECT * FROM movies WHERE media_id = ? LIMIT 1";
    return db_select_one($query, [$media_id]);
}

// Crée un film
function create_movie($media_id, $director, $duration, $classification)
{
    if (!is_valid_classification($classification)) {
        set_flash("error","Classification obligatoire");
        return false;
    }
    if(!is_valid_duration($duration)){
        set_flash("error","Durée invalide");
        return false;
    }

    $query = "INSERT INTO movies (media_id, director, duration, classification ) VALUES (?, ?, ?, ?)";
    if (db_execute($query, [$media_id, $director, $duration, $classification])) {
        return db_last_insert_id();
    }
    return false;
}

// Met à jour un film
function update_movie($id, $media_id, $director, $classification, $duration = null) 
{
if (!is_valid_classification($classification) || !is_valid_duration($duration)){
    return false;
    }

    $query = "UPDATE movies SET media_id = ?, director = ?, duration = ?, classification = ? WHERE id = ? ";
    return db_execute($query, [$media_id, $director, $duration, (string) $classification, $id]);
}

// Supprime un film
function delete_movie($id)
{
    $query = "DELETE FROM movies WHERE id = ?";
    return db_execute($query, [$id]);
}

// Liste paginée
function list_movies($page = 1, $per_page = 20)
{
    $page = max(1, (int) $page);
    $per_page = max(1, min(100,(int) $per_page));
    $offset = ($page - 1) * $per_page;

    $query = "SELECT * FROM movies ORDER BY id DESC LIMIT ? OFFSET ?";
    return db_select($query, [$per_page, $offset]);
}

// Compte total pour la pagination 
function count_movies() 
{
        $row = db_select_one("SELECT COUNT(*) AS c FROM movies", []);
    return $row ? (int) $row['c'] : 0;
}



