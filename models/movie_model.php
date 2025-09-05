<?php
// Modèle pour les films (aligné sur tables: medias, movies, creators)

function get_movie_by_id($id) {
    $query = "SELECT 
                mv.id         AS movie_id,
                mv.media_id   AS media_id,
                mv.director   AS director_id,
                c.name        AS director_name,
                mv.duration   AS duration,
                mv.classification AS classification,
                m.title       AS title,
                m.media_genre AS media_genre,
                m.year        AS year,
                m.stock       AS stock,
                m.description AS description
            FROM movies mv
            JOIN medias m    ON mv.media_id = m.id
            LEFT JOIN creators c ON mv.director = c.id
            WHERE mv.id = ?
            LIMIT 1";
    return db_select_one($query, [$id]);
}

function get_all_movies($limit = null, $offset = 0) {
    $query = "SELECT 
                mv.id         AS movie_id,
                c.name        AS director_name,
                mv.duration   AS duration,
                mv.classification AS classification,
                m.title       AS title,
                m.media_genre AS media_genre,
                m.year        AS year,
                m.stock       AS stock
            FROM movies mv
            JOIN medias m    ON mv.media_id = m.id
            LEFT JOIN creators c ON mv.director = c.id
            ORDER BY m.title ASC";
    if ($limit !== null) {
        $limit  = (int) $limit;
        $offset = (int) $offset;
        $query .= " LIMIT $offset, $limit";
    }
    return db_select($query);
}

function create_movie($media_id, $director_id, $duration = null, $classification) {
    $query = "INSERT INTO movies (media_id, director, duration, classification) VALUES (?, ?, ?, ?)";
    if (db_execute($query, [$media_id, $director_id, $duration, $classification])) {
        return db_last_insert_id();
    }
    return false;
}

function update_movie($id, $director_id, $duration = null, $classification) {
    $query = "UPDATE movies SET director = ?, duration = ?, classification = ? WHERE id = ?";
    return db_execute($query, [$director_id, $duration, $classification, $id]);
}

function delete_movie($id) {
    $query = "DELETE FROM movies WHERE id = ?";
    return db_execute($query, [$id]);
}

function search_movies($term, $limit = null, $offset = 0) {
    $like = "%$term%";
    $query = "SELECT 
                mv.id         AS movie_id,
                c.name        AS director_name,
                mv.classification AS classification,
                m.title       AS title,
                m.media_genre AS media_genre,
                m.year        AS year
            FROM movies mv
            JOIN medias m    ON mv.media_id = m.id
            LEFT JOIN creators c ON mv.director = c.id
            WHERE m.title LIKE ? OR c.name LIKE ?
            ORDER BY m.title ASC";
    $params = [$like, $like];
    if ($limit !== null) {
        $limit  = (int) $limit;
        $offset = (int) $offset;
        $query .= " LIMIT $offset, $limit";
    }
    return db_select($query, $params);
}


