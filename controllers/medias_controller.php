<?php

//  * Afficher un média spécifique
//  */

function medias_show($id) {
    $media = get_media_by_id($id);
    
    if (!$media) {
        set_flash('error', 'Média introuvable.');
        redirect('medias/index');
        return;
    }
    
    $data = [
        'title' => $media['title'],
        'media' => $media
    ];
    
    load_view_with_layout('medias/show', $data);
}
