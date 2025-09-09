<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?php echo url('medias'); ?>">Médias</a> 
            <span class="separator">/</span>
            <span>Ajouter un média</span>
        </div>
        <h1>Ajouter un nouveau média</h1>
    </div>
</div>

<section class="form-section">
    <div class="container">
        <form method="POST" class="media-form">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            
            <div class="form-section">
                <h3>Informations principales</h3>
                
                <div class="form-group">
                    <label for="title" class="form-label">Titre *</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           class="form-input" 
                           value="<?php echo isset($form_data['title']) ? esc($form_data['title']) : ''; ?>"
                           placeholder="Titre du média" 
                           required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="media_type" class="form-label">Type *</label>
                        <select id="media_type" name="media_type" class="form-select" required>
                            <option value="">Sélectionner un type</option>
                            <option value="book" <?php echo (isset($form_data['media_type']) && $form_data['media_type'] === 'book') ? 'selected' : ''; ?>>
                                📚 Livre
                            </option>
                            <option value="movie" <?php echo (isset($form_data['media_type']) && $form_data['media_type'] === 'movie') ? 'selected' : ''; ?>>
                                🎬 Film
                            </option>
                            <option value="game" <?php echo (isset($form_data['media_type']) && $form_data['media_type'] === 'game') ? 'selected' : ''; ?>>
                                🎮 Jeu
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="media_genre" class="form-label">Genre</label>
                        <input type="text" 
                               id="media_genre" 
                               name="media_genre" 
                               class="form-input" 
                               value="<?php echo isset($form_data['media_genre']) ? esc($form_data['media_genre']) : ''; ?>"
                               placeholder="Genre (ex: Fantasy, Action, RPG)">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="year" class="form-label">Année</label>
                        <input type="number" 
                               id="year" 
                               name="year" 
                               class="form-input" 
                               value="<?php echo isset($form_data['year']) ? esc($form_data['year']) : ''; ?>"
                               placeholder="2024" 
                               min="1900" 
                               max="<?php echo date('Y') + 5; ?>">
                    </div>

                    <div class="form-group">
                        <label for="stock" class="form-label">Stock *</label>
                        <input type="number" 
                               id="stock" 
                               name="stock" 
                               class="form-input" 
                               value="<?php echo isset($form_data['stock']) ? esc($form_data['stock']) : '1'; ?>"
                               placeholder="1" 
                               min="1" 
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" 
                              name="description" 
                              class="form-textarea" 
                              placeholder="Description du média..."><?php echo isset($form_data['description']) ? esc($form_data['description']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="image" class="form-label">URL de l'image</label>
                    <input type="url" 
                           id="image" 
                           name="image" 
                           class="form-input" 
                           value="<?php echo isset($form_data['image']) ? esc($form_data['image']) : ''; ?>"
                           placeholder="https://exemple.com/image.jpg">
                    <small class="form-help">URL complète vers l'image du média (optionnel)</small>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?php echo url('medias'); ?>" class="btn btn-outline">
                    <i class="fas fa-times"></i> Annuler
                </a>
                <button type="submit" class="btn btn-pink">
                    <i class="fas fa-save"></i> Créer le média
                </button>
            </div>
        </form>
    </div>
</section>
