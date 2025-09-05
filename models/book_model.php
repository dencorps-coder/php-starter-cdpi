<?php

// Valide le nombre de pages 
function is_valid_page_nbr($page_nbr)
{
    if ($page_nbr === null) return true;
    return ($page_nbr >= 1 && $page_nbr <= 9999);
}

// Récupère un livre par son id
function get_book_by_id($id)
{
    $query = "SELECT * FROM books WHERE id = ? LIMIT 1";
    return db_select_one($query, [$id]);
}

// Récupère un livre par son isbn
function get_book_by_isbn($isbn)
{
    $query = "SELECT * FROM books WHERE isbn = ? LIMIT 1";
    return db_select_one($query, [$isbn]);
}

// Créer un nouveau livre
function create_book($media_id, $author, $isbn = null, $page_nbr = null, $image = null)
{
    if (!is_valid_page_nbr($page_nbr)) {
        return false;
    }

    $query = "INSERT INTO books (media_id, author, isbn, page_nbr, image) VALUES (?, ?, ?, ?, ?)";
    if (db_execute($query, [$media_id, $author, $isbn, $page_nbr, $image])) {
        return db_last_insert_id();
    }

    return false;
}

// Met a jour un livre
function update_book($id, $media_id, $author, $isbn = null, $page_nbr = null, $image = null)
{
    if (!is_valid_page_nbr($page_nbr)) {
        return false;
    }


    $query = "UPDATE books SET media_id = ?, author = ?, isbn = ?, page_nbr = ?, image = ? WHERE id = ?";
    return db_execute($query, [$media_id, $author, $isbn, $page_nbr, $image, $id]);
}

// Supprime un livre
function delete_book($id)
{
    $query = "DELETE FROM books WHERE id = ?";
    return db_execute($query, [$id]);
}

function is_valid_platform($platform)
// ^ Déclaration de la fonction de validation pour la colonne ENUM "platform".
{
    if ($platform === null) return true; //null dans le schema 
    // ^ Si la valeur est null, on considère que c'est valide (cohérent si la colonne SQL accepte NULL).

    $allowed = ['PC', 'PlayStation', 'Xbox', 'Nintendo', 'Mobile'];
    // ^ Liste blanche des valeurs autorisées ; doit rester synchronisée avec l'ENUM côté SQL.

    return in_array($platform, $allowed, true);
    // ^ Vérifie que $platform est dans $allowed. Le 3ᵉ argument "true" force la comparaison stricte (type + valeur).
}

function is_valid_min_age($age)
// ^ Fonction de validation pour l'ENUM "minimum_age".
{
    // Même logique : NULL autorisé si le schema le permet.
    if ($age === null) return true; //null dans le schema 
    // ^ Accepte NULL si la colonne l'autorise (consistence avec la DB).

    // Liste blanche des âges autorisés (doit correspondre à l'ENUM SQL).
    $allowed = ['3', '7', '12', '16', '18'];
    // ^ Valeurs textuelles, car l'ENUM côté SQL est défini en chaînes. 

    return in_array($age, $allowed, true);
    // ^ Validation stricte : évite qu'un entier 3 passe à la place de la chaîne '3' par conversion implicite.
}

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

// Créer un nouveau jeu dans la table "games"
function create_game($media_id, $platform, $studio, $minimum_age)
{
    //  Insert d'une nouvelle ligne dans "games". Paramètres attendus pour chaque colonne.
    // On refuse si platform/age ne sont pas conformes aux ENUM.
    if (!is_valid_platform($platform) || !is_valid_min_age($minimum_age)) {
        return false;
    }
    // Si une valeur n'est pas valide, on arrête et on renvoie false (aucun accès DB inutile).

    // Requête d'insertion paramétrée.
    $query = "INSERT INTO games (media_id, platform, studio, minimum_age) VALUES (?, ?, ?, ?)";
    // ^ Les 4 "?" correspondent aux colonnes de la table dans le même ordre.

    // db_execute devrait retourner true/false selon le succès de l'exécution.
    if (db_execute($query, [$media_id, $platform, $studio, $minimum_age])) {
        // ^ Exécute l'INSERT avec les paramètres ; succès attendu => true.

        // On récupère l'ID auto-incrémenté du nouvel enregistrement.
        return db_last_insert_id();
        // ^ Retourne l'identifiant de la nouvelle ligne insérée (utile pour enchaîner).
    }

    // En cas d'échec d'exécution, on renvoie false (signal d'erreur simple).
    return false;
    // ^ Échec de l'INSERT ou erreur DB => false.
}

// Met un jeu à jour
function update_game($id, $media_id, $platform, $studio, $minimum_age)
{
    // ^ UPDATE d'une ligne existante identifiée par $id.
    // Même validation préventive.
    if (!is_valid_platform($platform) || !is_valid_min_age($minimum_age)) {
        return false;
    }
    // ^ Toujours refuser les valeurs hors liste avant de toucher la DB.

    // UPDATE paramétré : on identifie la ligne par id.
    $query = "UPDATE games SET media_id = ?, platform = ?, studio = ?, minimum_age = ? WHERE id = ?";
    // ^ Placeholders pour chaque colonne à mettre à jour + un dernier pour l'id en WHERE.

    // Retourne le booléen d'exécution (selon l'implémentation de db_execute).
    return db_execute($query, [$media_id, $platform, $studio, $minimum_age, $id]);
    // ^ Exécution avec paramètres dans le même ordre que les "?".
}

// Supprimer un jeu
function delete_game($id)
{
    // ^ Suppression d'une ligne par son id.
    // Requête de suppression par id.
    $query = "DELETE FROM games WHERE id = ?";
    // ^ Prépare une requête DELETE sécurisée.

    return db_execute($query, [$id]);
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
media 

<?php

function get_media_by_id($id) {
   $query = "SELECT * FROM media WHERE id = ?";
   return db_select_one($query, [$id]);
}

function create_media($title, $media_type, $media_genre, $year, $stock, $description, $image) {
   $yearInpt = $year ?? null;
   $query = "INSERT INTO media (title, type, genre, year, stock, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)";
   if (db_execute($query, [$title, $media_type, $media_genre, $yearInpt, $stock, $description, $image])) {
      return db_last_insert_id();
   }
   return false;
}

function update_media($id, $title, $media_type, $media_genre, $year, $stock, $description, $image) {
   $yearInpt = $year ?? null;
   $query = "UPDATE media SET title = ?, type = ?, genre = ?, year = ?, stock = ?, description = ?, image = ? WHERE id = ?";
   if (db_execute($query, [$title, $media_type, $media_genre, $yearInpt, $stock, $description, $image, $id])) {
      return true;
   }
   return false;
}
