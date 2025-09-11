<?php
// Contrôleur pour la gestion des médias

/**
 * Affiche les détails d'un média
 * @param int $id ID du média
 */
function medias_show($id) {
    // Récupérer le média par son ID
    $media = get_media_by_id($id);
    
    if (!$media) {
        // Si le média n'existe pas, afficher une erreur 404
        load_404();
        return;
    }
    
    // Préparer les données pour la vue
    $data = [
        'title' => $media['title'],
        'media' => $media
    ];
    
    // Charger la vue avec le layout
    load_view_with_layout('medias/show', $data);
}

/**
 * Affiche la liste de tous les médias (si nécessaire)
 */
function medias_index() {
    // Rediriger vers la page d'accueil qui affiche déjà les médias
    redirect('');
}
?>