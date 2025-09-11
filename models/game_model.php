<?php

// Récupère un jeu par son id
function get_game_by_id($id)
// ^ Fonction de lecture d'une ligne "games" par son identifiant.
{
    // Requête paramétrée : bon réflexe pour éviter l'injection SQL.
    $query = "SELECT * FROM games WHERE id = ? LIMIT 1";
    // ^ Prépare une requête avec un placeholder "?" pour l'id. LIMIT 1 garantit au plus une ligne.

    // db_select_one : attendu qu'elle renvoie l'unique ligne (ou null/false si rien).
    return db_select_one($query, [$id]);
    // ^ Exécute la requête paramétrée en liant $id. Renvoie l'enregistrement ou rien selon l'implémentation.
}

function get_game_by_media_id($media_id)
{
    $query = "SELECT * FROM games WHERE media_id = ?";
    return db_select_one($query, $media_id);
}

// platform validation
function is_valid_platform($platform)
{
    if ($platform === '' || $platform === null) {
        return false;
    }

    $allowed = ['PC', 'PlayStation', 'Xbox', 'Nintendo', 'Mobile'];
    return in_array($platform, $allowed, true);
}

// min age validation
function is_valid_min_age($minimum_age)
{
    if ($minimum_age === null || $minimum_age === '') {
        return false;
    }

    // Must match ENUM values in DB
    $allowed = ['3', '7', '12', '16', '18'];
    return in_array($minimum_age, $allowed, true);
}


// Créer un nouveau jeu dans la table "games"
function create_game($media_id, $platform, $studio, $minimum_age)
{
    // validate
    if (!is_valid_platform($platform)) {
        return ['error' => "La plateforme doit être parmi: PC, PlayStation, Xbox, Nintendo, Mobile."];
    }
    if (!is_valid_min_age($minimum_age)) {
        return ['error' => "L'âge minimum doit être parmi: 3, 7, 12, 16, 18."];
    }

    $query = "INSERT INTO games (media_id, platform, studio, minimum_age)
              VALUES (?, ?, ?, ?)";

    if (db_execute($query, [$media_id, $platform, $studio, $minimum_age])) {
        return db_last_insert_id();
    }
    return false;
}


// Met un jeu à jour
function update_game($media_id, $platform, $studio, $minimum_age)
{
    // validate
    if (!is_valid_platform($platform)) {
        return ['error' => "La plateforme doit être parmi: PC, PlayStation, Xbox, Nintendo, Mobile."];
    }

    if (!is_valid_min_age($minimum_age)) {
        return ['error' => "L'âge minimum doit être parmi: 3, 7, 12, 16, 18."];
    }

    $query = "UPDATE games 
              SET platform = ?, studio = ?, minimum_age = ? 
              WHERE media_id = ?";

    return db_execute($query, [$platform, $studio, $minimum_age, $media_id]);
}

// Supprimer un jeu
function delete_game($media_id)
{
    // Requête de suppression par media_id.
    $query = "DELETE FROM games WHERE media_id = ?";
    // ^ Prépare une requête DELETE sécurisée.

    return db_execute($query, [$media_id]);
    // ^ Exécute la suppression paramétrée. Retour booléen attendu.
}

// Liste des jeux par plateforme
function get_games_by_platform($platform, $limit = null, $offset = 0)
{
    // ^ Sélection filtrée/par page des jeux pour une plateforme donnée.
    if (!is_valid_platform($platform)) {
        return [];
    }
    // ^ Si la plateforme demandée n'est pas valide (hors liste blanche), on renvoie un tableau vide.

    $query = "SELECT id, media_id, platform, studio, minimum_age FROM games WHERE platform = ? ORDER BY id DESC";
    // ^ Requête de base : filtre sur la plateforme (placeholder "?") puis tri décroissant par id.

    if ($limit !== null) {
        $limit = (int) $limit;
        $offset = (int) $offset;
        // ^ Sécurise OFFSET et LIMIT en les castant en entiers pour éviter une injection via interpolation.

        $query .= " LIMIT $offset, $limit";
    }

    return db_select($query, [$platform]);
    // ^ Exécute la requête paramétrée en liant la plateforme (le "?"). Retourne un tableau de lignes.
}

// List des jeux par studio
function get_games_by_studio($studio_id, $limit = null, $offset = 0)
{
    // ^ Sélection paginée par identifiant de studio (clé étrangère).

    $query = "SELECT id, media_id, platform, studio, minimum_age FROM games WHERE studio = ? ORDER BY id DESC";
    // ^ Requête de base filtrée sur "studio" avec placeholder pour $studio_id.

    if ($limit !== null) {
        $limit = (int) $limit;
        $offset = (int) $offset;
        // ^ Comme plus haut, on cast pour sécuriser l'interpolation dans LIMIT/OFFSET.

        $query .= " LIMIT $offset, $limit";
        // ^ Syntaxe MySQL correcte pour la pagination : "OFFSET, LIMIT" (dans cet ordre).
    }

    return db_select($query, [$studio_id]);
    // ^ Exécute la requête avec $studio_id passé pour le "?" de WHERE studio = ?.
}
?>