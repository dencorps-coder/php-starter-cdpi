<?php

// Valide le nombre de pages 
function is_valid_page_nbr($page_nbr)
{
    if ($page_nbr === null)
        return true;

    if (!ctype_digit((string) $page_nbr)) {
        set_flash('error', "Le nombre de pages doit être un entier.");
        return false;
    }

    $page_nbr = (int) $page_nbr;
    if ($page_nbr < 1 || $page_nbr > 9999) {
        set_flash('error', "Le nombre de pages doit être compris entre 1 et 9999.");
        return false;
    }

    return true;
}

function is_valid_isbn($isbn)
{
    if ($isbn === null)
        return true;

    if (!ctype_digit($isbn)) {
        set_flash('error', "L’ISBN doit contenir uniquement des chiffres.");
        return false;
    }

    if (strlen($isbn) !== 10 && strlen($isbn) !== 13) {
        set_flash('error', "L’ISBN doit contenir 10 ou 13 chiffres.");
        return false;
    }

    return true;
}

// Récupère un livre par son id
function get_book_by_id($id)
{
    $query = "SELECT * FROM books WHERE id = ? ";
    return db_select_one($query, [$id]);
}

// Créer un nouveau livre
function create_book($media_id, $author, $isbn, $page_nbr)
{
    // normalize values
    if ($page_nbr === '' || $page_nbr === null)
        $page_nbr = null;
    if ($isbn === '' || $isbn === null)
        $isbn = null;

    // validate
    if (!is_valid_page_nbr($page_nbr))
        return false;
    if (!is_valid_isbn($isbn))
        return false;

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
    if ($page_nbr === '' || $page_nbr === null) {
        $page_nbr = null;
    }
    if ($isbn === '' || $isbn === null) {
        $isbn = null;
    }

    // validate
    if (!is_valid_page_nbr($page_nbr)) {
        return false;
    }
    if (!is_valid_isbn($isbn)) {
        return false;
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



