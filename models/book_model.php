<?php

// Récupère un livre par son id
function get_book_by_id($id)
{
    $query = "SELECT * FROM books WHERE id = ? ";
    return db_select_one($query, [$id]);
}

function get_book_by_media_id($media_id){
    $query = "SELECT * FROM books WHERE media_id = ?";
    return db_select_one($query, [$media_id]);
}


// Valide le nombre de pages 
function is_valid_page_nbr($page_nbr)
{
    if ($page_nbr === null) {
        return true;
    }

    if (!ctype_digit((string) $page_nbr)) {
        return false;
    }

    $page_nbr = (int) $page_nbr;
    return $page_nbr >= 1 && $page_nbr <= 9999;
}

// isbn validation
function is_valid_isbn($isbn)
{
    if ($isbn === null)
        return true;

    if (!ctype_digit($isbn))
        return false;

    if (strlen($isbn) !== 10 && strlen($isbn) !== 13)
        return false;

    return true;
}


// Créer un nouveau livre
function create_book($media_id, $author, $isbn, $page_nbr)
{
    // normalize values
    $page_nbr = ($page_nbr === '' || $page_nbr === null) ? null : $page_nbr;
    $isbn = ($isbn === '' || $isbn === null) ? null : $isbn;

    // validate
    if (!is_valid_page_nbr($page_nbr)) {
        return ['error' => "Nombre de pages doit etre entre 1 et 9999 ou null."];
    }
    if (!is_valid_isbn($isbn))
        return ['error' => "ISBN doit etre uniquement des chiffres, soit 10 soit 13, ou null."];

    $query = "INSERT INTO books (media_id, author, isbn, page_nbr)
              VALUES (?, ?, ?, ?)";
    if (db_execute($query, [$media_id, $author, $isbn, $page_nbr])) {
        return db_last_insert_id();
    }
    return false;
}

// Met a jour un livre
function update_book($media_id, $author, $isbn, $page_nbr)
{
    // normalize values
    $page_nbr = ($page_nbr === '' || $page_nbr === null) ? null : $page_nbr;
    $isbn = ($isbn === '' || $isbn === null) ? null : $isbn;

    // validate
    if (!is_valid_page_nbr($page_nbr)) {
        return ['error' => "Nombre de pages doit être compris entre 1 et 9999 ou null."];
    }
    if (!is_valid_isbn($isbn)) {
        return ['error' => "ISBN doit être uniquement numérique, 10 ou 13 caractères, ou null."];
    }

    $query = "UPDATE books 
              SET author = ?, isbn = ?, page_nbr = ? 
              WHERE media_id = ?";

    return db_execute($query, [$author, $isbn, $page_nbr, $media_id]);
}

// Supprime un livre
function delete_book($id)
{
    $query = "DELETE FROM books WHERE id = ?";
    if (!db_execute($query, [$id])) {
        return false;
    }
    return true;
}

