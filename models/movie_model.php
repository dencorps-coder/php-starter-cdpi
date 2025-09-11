<?php

// Valider la durée d'un film

function is_valid_duration($duration)
{
    if ($duration === null)
        return true;

    if (!ctype_digit((string) $duration)) {
        return false;
    }

    $duration = (int) $duration;
    return $duration >= 1 && $duration <= 999;
}

// Valide la classication

function is_valid_classification($classification)
{
    if ($classification === null || $classification === '') {
        return false;
    }

    $allowed = ['12', '16', '18'];
    return in_array((string) $classification, $allowed, true);
}

// Récupère un film par son id
function get_movie_by_id($id)
{
    $query = "SELECT * FROM movies WHERE id = ? ";
    return db_select_one($query, [$id]);
}

// Récupère un film par son média
function get_movie_by_media_id($media_id)
{
    $query = "SELECT * FROM movies WHERE media_id = ? ";
    return db_select_one($query, [$media_id]);
}

// Crée un film
function create_movie($media_id, $director, $duration, $classification)
{
    $duration = ($duration === '' || $duration === null) ? null : $duration;

    if (!is_valid_classification($classification)) {
        return ['error' => "La classification doit et obligatoire et doit etre 12, 16 ou 18."];
    }

    if (!is_valid_duration($duration)) {
        return ['error' => "La duree doit etre comprise entre 1 et 999 minutes ou null."];
    }

    $query = "INSERT INTO movies (media_id, director, duration, classification) VALUES (?, ?, ?, ?)";

    if (db_execute($query, [$media_id, $director, $duration, $classification])) {
        return db_last_insert_id();
    }

    return false;
}

// Met à jour un film
function update_movie($media_id, $director, $duration, $classification)
{
    $duration = ($duration === '' || $duration === null) ? null : $duration;

    if (!is_valid_classification($classification)) {
        return ['error' => "La classification est obligatoire et doit être 12, 16 ou 18."];
    }

    if (!is_valid_duration($duration)) {
        return ['error' => "La durée doit être un entier compris entre 1 et 999 minutes, ou null."];
    }

    $query = "UPDATE movies 
              SET director = ?, duration = ?, classification = ? 
              WHERE media_id = ?";

    if (db_execute($query, [$director, $duration, (string) $classification, $media_id])) {
        return true;
    }

    return false;
}


// Supprime un film
function delete_movie($media_id)
{
    $query = "DELETE FROM movies WHERE media_id = ?";
    return db_execute($query, [$media_id]);
}

// Liste paginée
function list_movies($page = 1, $per_page = 20)
{
    $page = max(1, (int) $page);
    $per_page = max(1, min(100, (int) $per_page));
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