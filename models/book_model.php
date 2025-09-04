<?php

// Valide le nombre de pages (CHECK SQL impose entre 1 et 9999)
function is_valid_page_nbr($page_nbr)
{
    if ($page_nbr === null) return true;
    return ($page_nbr >= 1 && $page_nbr <= 9999);
}

// Valide un ISBN (13 caractères max, mais peut être NULL)
function is_valid_isbn($isbn) {
    if ($isbn === null) return true;
    return ()
}
