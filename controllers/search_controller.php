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
    
    // Construction de la requête SQL de base
    $sql = "SELECT * FROM medias WHERE 1=1";
    $params = [];
    
    // Filtrer par titre (recherche partielle)
    if (!empty($query)) {
        $sql .= " AND title LIKE ?";
        $params[] = '%' . $query . '%';
    }
    
    // Filtrer par type de média
    if (!empty($type)) {
        // Conversion des noms français vers les valeurs DB
        $type_mapping = [
            'livre' => 'book',
            'film' => 'movie', 
            'jeu' => 'game'
        ];
        
        $db_type = $type_mapping[$type] ?? $type;
        if (in_array($db_type, ['book', 'movie', 'game'])) {
            $sql .= " AND media_type = ?";
            $params[] = $db_type;
        }
    }
    
    // Filtrer par genre
    if (!empty($genre)) {
        $sql .= " AND media_genre LIKE ?";
        $params[] = '%' . $genre . '%';
    }
    
    // Filtrer par disponibilité
    if ($disponibilite === 'disponible') {
        $sql .= " AND stock > 0";
    }
    
    // Ordonner les résultats
    $sql .= " ORDER BY title ASC";
    
    // Exécuter la requête
    $medias = db_select($sql, $params);
    
    $data = [
        'title' => 'Recherche dans les médias',
        'medias' => $medias,
        'query' => $query,
        'type' => $type,
        'genre' => $genre,
        'disponibilite' => $disponibilite,
        'total_results' => count($medias)
    ];
    
    load_view_with_layout('search/index', $data);
}
