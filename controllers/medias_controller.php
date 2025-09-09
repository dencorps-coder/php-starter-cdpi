<?php
// Contrôleur pour les médias

/**
 * Liste de tous les médias
 */
function medias_index() {
    $medias = get_all_medias();
    
    $data = [
        'title' => 'Tous les médias',
        'medias' => $medias
    ];
    
    load_view_with_layout('medias/index', $data);
}

/**
 * Afficher un média spécifique
 */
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

/**
 * Formulaire de création d'un média
 */
function medias_create() {
    $data = [
        'title' => 'Ajouter un média'
    ];
    
    if (is_post()) {
        $title = clean_input(post('title'));
        $media_type = clean_input(post('media_type'));
        $media_genre = clean_input(post('media_genre'));
        $year = post('year') ? (int)post('year') : null;
        $stock = post('stock') ? (int)post('stock') : 1;
        $description = clean_input(post('description'));
        $image = clean_input(post('image'));
        
        // Validation
        $errors = [];
        if (empty($title)) {
            $errors[] = 'Le titre est obligatoire.';
        }
        if (empty($media_type) || !in_array($media_type, ['book', 'movie', 'game'])) {
            $errors[] = 'Le type de média est obligatoire (book, movie, game).';
        }
        if ($stock < 1) {
            $errors[] = 'Le stock doit être au minimum de 1.';
        }
        
        if (!empty($errors)) {
            foreach ($errors as $error) {
                set_flash('error', $error);
            }
            // Conserver les données saisies
            $data['form_data'] = [
                'title' => $title,
                'media_type' => $media_type,
                'media_genre' => $media_genre,
                'year' => $year,
                'stock' => $stock,
                'description' => $description,
                'image' => $image
            ];
        } else {
            // Créer le média
            $media_id = create_media($title, $media_type, $media_genre, $year, $stock, $description, $image);
            
            if ($media_id) {
                set_flash('success', 'Média créé avec succès !');
                redirect('medias/show/' . $media_id);
                return;
            } else {
                set_flash('error', 'Erreur lors de la création du média.');
            }
        }
    }
    
    load_view_with_layout('medias/create', $data);
}

/**
 * Formulaire de modification d'un média
 */
function medias_edit($id) {
    $media = get_media_by_id($id);
    
    if (!$media) {
        set_flash('error', 'Média introuvable.');
        redirect('medias/index');
        return;
    }
    
    if (is_post()) {
        $title = clean_input(post('title'));
        $media_type = clean_input(post('media_type'));
        $media_genre = clean_input(post('media_genre'));
        $year = post('year') ? (int)post('year') : null;
        $stock = post('stock') ? (int)post('stock') : 1;
        $description = clean_input(post('description'));
        $image = clean_input(post('image'));
        
        // Validation
        $errors = [];
        if (empty($title)) {
            $errors[] = 'Le titre est obligatoire.';
        }
        if (empty($media_type) || !in_array($media_type, ['book', 'movie', 'game'])) {
            $errors[] = 'Le type de média est obligatoire (book, movie, game).';
        }
        if ($stock < 1) {
            $errors[] = 'Le stock doit être au minimum de 1.';
        }
        
        if (!empty($errors)) {
            foreach ($errors as $error) {
                set_flash('error', $error);
            }
            // Recharger les valeurs saisies si erreur
            $media = array_merge($media, [
                'title' => $title,
                'media_type' => $media_type,
                'media_genre' => $media_genre,
                'year' => $year,
                'stock' => $stock,
                'description' => $description,
                'image' => $image
            ]);
        } else {
            // Mettre à jour le média
            if (update_media($id, $title, $media_type, $media_genre, $year, $stock, $description, $image)) {
                set_flash('success', 'Média mis à jour avec succès !');
                redirect('medias/show/' . $id);
                return;
            } else {
                set_flash('error', 'Erreur lors de la mise à jour du média.');
            }
        }
    }
    
    $data = [
        'title' => 'Modifier : ' . $media['title'],
        'media' => $media
    ];
    
    load_view_with_layout('medias/edit', $data);
}

/**
 * Supprimer un média
 */
function medias_delete($id) {
    $media = get_media_by_id($id);
    
    if (!$media) {
        set_flash('error', 'Média introuvable.');
        redirect('medias/index');
        return;
    }
    
    if (is_post()) {
        // Vérifier le token CSRF
        if (!verify_csrf_token(post('csrf_token'))) {
            set_flash('error', 'Token CSRF invalide.');
            redirect('medias/show/' . $id);
            return;
        }
        
        // Supprimer le média (les relations books/movies/games seront supprimées automatiquement par CASCADE)
        if (delete_media($id)) {
            set_flash('success', 'Média supprimé avec succès.');
            redirect('medias/index');
        } else {
            set_flash('error', 'Erreur lors de la suppression du média.');
            redirect('medias/show/' . $id);
        }
        return;
    }
    
    $data = [
        'title' => 'Supprimer : ' . $media['title'],
        'media' => $media
    ];
    
    load_view_with_layout('medias/delete', $data);
}
