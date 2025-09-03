<?php

// Modèle pour les jeux (games)

/*Ces fonctions ne touchent pas la DB ;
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
    $allowed = ['3', '7', '12', '18'];
    return in_array($age, $allowed, true);
}

// Récupère un jeu par son id
function get_game_by_id($id){
    $query = "SELECT * FROM games WHERE id = ? LIMIT 1";
    return db_select_one($query[$id]);
}

// Récupère un jeu par son média
function get_media_by_id($media_id){
    $query = "SELECT * FROM games WHERE id = ? LIMIT 1";
    return db_select_one($query[$media_id]);
}

