<?php

// Valide le nombre de pages (CHECK SQL impose entre 1 et 9999)
function is_valid_page_nbr($page_nbr)
{
    if ($page_nbr === null) return true;
    return ($page_nbr >= 1 && $page_nbr <= 9999);
}

// Récupère un livre par son id
function get_book_id($id)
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
    if (db_execute($query, [$media_id, $author, $isbn, $page_nbr])) {
        return db_last_insert_id();
    }

    return false;
}

// Met a jour un livre
function update_book($id, $media_id, $author, $isbn = null, $page_nbr = null, $image = null)
{
    if (is_valid_page_nbr($page_nbr));
    return false;
}

    $query = "UPDATE books SET media_id = ?, author = ?, isbn = ?, page_nbr = ?, image = ? WHERE id";
    return db_execute($query, [$media_id, $author, $isbn, $page_nbr, $image, $id]) {

    }

// Supprime un livre
function delete_book($id) {
    $query = "DELETE books WHERE id";
    return db_execute($query, [$id]);
}


