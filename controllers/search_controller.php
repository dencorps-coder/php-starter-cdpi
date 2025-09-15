<?php
// Contrôleur pour les recherches

/**
 * Page de recherche avec filtres
 */
function search_index() {
    $query = clean_input(get('q', ''));
    $type = clean_input(get('type', ''));
    $genre = clean_input(get('genre', ''));
    $disponibilite = clean_input(get('disponibilite', ''));

    // Pagination setup
    $per_page = 20;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $offset = ($page - 1) * $per_page;

    // Fetch data from model
    $medias = search_medias($query, $type, $genre, $disponibilite, $per_page, $offset);
    $total_results = count_search_medias($query, $type, $genre, $disponibilite);
    $total_pages = ceil($total_results / $per_page);

    // Pass to view
    $data = [
        'title' => 'Recherche dans les médias',
        'medias' => $medias,
        'query' => $query,
        'type' => $type,
        'genre' => $genre,
        'disponibilite' => $disponibilite,
        'total_results' => $total_results,
        'current_page' => $page,
        'total_pages' => $total_pages
    ];

    load_view_with_layout('search/index', $data);
}