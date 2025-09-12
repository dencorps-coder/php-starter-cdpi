<section class="hero-search">
   <div class="container">
      <div class="hero-content">
         <h1 class="hero-title">Recherche dans les médias</h1>
         <?php if (!empty($query)): ?>
            <p>Résultats pour : "<strong><?php e($query); ?></strong>"</p>
         <?php endif; ?>
         <p>
            <?php e($total_results); ?> média<?php echo $total_results > 1 ? 's' : ''; ?>
            trouvé<?php echo $total_results > 1 ? 's' : ''; ?>
         </p>
      </div>
   </div>

   <!-- Barre de recherche -->
   <form class="search-form" method="GET" action="<?php echo url('search'); ?>">
      <input type="text" name="q" value="<?php e($query); ?>" placeholder="Recherche par titre" class="search-input">
      <?php if (!empty($type)): ?>
         <input type="hidden" name="type" value="<?php e($type); ?>">
      <?php endif; ?>
      <?php if (!empty($genre)): ?>
         <input type="hidden" name="genre" value="<?php e($genre); ?>">
      <?php endif; ?>
      <?php if (!empty($disponibilite)): ?>
         <input type="hidden" name="disponibilite" value="<?php e($disponibilite); ?>">
      <?php endif; ?>
      <button type="submit" class="btn btn-pink">Rechercher</button>
   </form>

   <!-- Filtres -->
   <div class="media-categories">
      <form class="filters-form" method="GET" action="<?php echo url('search'); ?>">
         <?php if (!empty($query)): ?>
            <input type="hidden" name="q" value="<?php e($query); ?>">
         <?php endif; ?>

         <select name="type" class="filter-select">
            <option value="">Type de média</option>
            <option value="livre" <?php echo $type === 'livre' ? 'selected' : ''; ?>>Livres</option>
            <option value="film" <?php echo $type === 'film' ? 'selected' : ''; ?>>Films</option>
            <option value="jeu" <?php echo $type === 'jeu' ? 'selected' : ''; ?>>Jeux</option>
         </select>

         <select name="genre" class="filter-select">
            <option value="">Genre</option>
            <option value="action" <?php echo $genre === 'action' ? 'selected' : ''; ?>>Action</option>
            <option value="fantasy" <?php echo $genre === 'fantasy' ? 'selected' : ''; ?>>Fantasy</option>
            <option value="sci-fi" <?php echo $genre === 'sci-fi' ? 'selected' : ''; ?>>Science-fiction</option>
            <option value="rpg" <?php echo $genre === 'rpg' ? 'selected' : ''; ?>>RPG</option>
            <option value="fps" <?php echo $genre === 'fps' ? 'selected' : ''; ?>>FPS</option>
            <option value="mmo" <?php echo $genre === 'mmo' ? 'selected' : ''; ?>>MMO</option>
            <option value="strategy" <?php echo $genre === 'strategy' ? 'selected' : ''; ?>>Stratégie</option>
            <option value="romance" <?php echo $genre === 'romance' ? 'selected' : ''; ?>>Romance</option>
            <option value="history" <?php echo $genre === 'history' ? 'selected' : ''; ?>>Histoire</option>
            <option value="biographie" <?php echo $genre === 'biographie' ? 'selected' : ''; ?>>Biographie</option>
            <option value="documentary" <?php echo $genre === 'documentary' ? 'selected' : ''; ?>>Documentaire</option>
            <option value="horror" <?php echo $genre === 'horror' ? 'selected' : ''; ?>>Horreur</option>
         </select>

         <select name="disponibilite" class="filter-select">
            <option value="">Tous</option>
            <option value="disponible" <?php echo $disponibilite === 'disponible' ? 'selected' : ''; ?>>Disponible
            </option>
         </select>

         <button type="submit" class="btn btn-pink">Filtrer</button>
      </form>
   </div>
</section>


<!-- Résultats -->
<section class="media-grid container">
   <?php if (!empty($medias)): ?>
      <?php foreach ($medias as $media): ?>
         <?php
         // Use the same image logic as in home/index
         $imagePath = $media['image']
            ? url($media['image'])
            : (
               $media['media_type'] === 'book'
               ? url('assets/uploads/covers/book.jpg')
               : ($media['media_type'] === 'movie'
                  ? url('assets/uploads/covers/movie.jpg')
                  : url('assets/uploads/covers/game.jpg'))
            );
         ?>
         <div class="media-card">
            <div class="media-image-container">
               <img src="<?php echo $imagePath; ?>"
                  alt="<?php if ($media['media_type'] == 'book'): ?>Livre<?php elseif ($media['media_type'] == 'movie'): ?>Film<?php elseif ($media['media_type'] == 'game'): ?>Jeu<?php endif; ?>"
                  class="media-image">
            </div>
            <div class="media-content">
               <span class="media-type media-type-<?php e($media['media_type']); ?>">
                  <?php if ($media['media_type'] == 'book'): ?>
                     📖 Livre
                  <?php elseif ($media['media_type'] == 'movie'): ?>
                     🎬 Film
                  <?php else: ?>
                     🎮 Jeu
                  <?php endif; ?>
               </span>
               <h3 class="media-title">
                  <a href="<?php echo url('medias/show/' . $media['id']); ?>">
                     <?php e($media['title']); ?>
                  </a>
               </h3>
               <p class="media-stock">Stock: <?php e($media['stock']); ?></p>

               <div class="media-actions">
                  <a href="<?php echo url('medias/show/' . $media['id']); ?>" class="btn btn-pink btn-sm">
                     Voir
                  </a>
               </div>
            </div>
         </div>
      <?php endforeach; ?>
   <?php else: ?>
      <div class="empty-state">
         <div class="empty-state-icon">
            <i class="fas fa-search"></i>
         </div>
         <h3>Aucun résultat trouvé</h3>
         <p>Essayez avec d'autres mots-clés ou modifiez vos filtres.</p>
         <a href="<?php echo url(''); ?>" class="btn btn-pink">
            <i class="fas fa-list"></i> Voir tous les médias
         </a>
      </div>
   <?php endif; ?>
</section>



<!-- Pagination -->
<?php if ($total_pages > 1): ?>
   <div class="pagination container">
      <?php if ($current_page > 1): ?>
         <a href="<?php echo url('search'); ?>?q=<?php e($query); ?>&type=<?php e($type); ?>&genre=<?php e($genre); ?>&disponibilite=<?php e($disponibilite); ?>&page=<?php echo $current_page - 1; ?>"
            class="btn btn-pink">Précédent</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
         <?php if ($i == $current_page): ?>
            <span class="btn btn-pink active"><?php echo $i; ?></span>
         <?php else: ?>
            <a href="<?php echo url('search'); ?>?q=<?php e($query); ?>&type=<?php e($type); ?>&genre=<?php e($genre); ?>&disponibilite=<?php e($disponibilite); ?>&page=<?php echo $i; ?>"
               class="btn btn-pink"><?php echo $i; ?></a>
         <?php endif; ?>
      <?php endfor; ?>

      <?php if ($current_page < $total_pages): ?>
         <a href="<?php echo url('search'); ?>?q=<?php e($query); ?>&type=<?php e($type); ?>&genre=<?php e($genre); ?>&disponibilite=<?php e($disponibilite); ?>&page=<?php echo $current_page + 1; ?>"
            class="btn btn-pink">Suivant</a>
      <?php endif; ?>
   </div>
<?php endif; ?>