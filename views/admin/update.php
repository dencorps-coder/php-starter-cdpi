<div class="page-header">
   <div class="container">
      <h1><?php e($title); ?></h1>
   </div>
</div>

<section class="content">
   <div class="container">
      <form method="POST" class="create-form" enctype="multipart/form-data">

         <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

         <div class="form-group">
            <label for="image">Image</label>
            <input type="file" id="image" name="image">
            <?php if (!empty($image)): ?>
               <p>Current: <img src="<?php echo e($image); ?>" alt="media image" width="100"></p>
            <?php endif; ?>
         </div>

         <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required placeholder="Media Title"
               value="<?php echo escape(post('title', $media_title)); ?>">
         </div>

         <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" required placeholder="Media Description"><?php
            echo escape(post('description', $description));
            ?></textarea>
         </div>

         <div class="form-group">
            <label for="type">Type:</label>
            <select name="type" id="type">
               <option value="" disabled>Select Type</option>
               <option value="movie" <?php echo (post('type', $type) === 'movie') ? 'selected' : ''; ?>>Movie</option>
               <option value="game" <?php echo (post('type', $type) === 'game') ? 'selected' : ''; ?>>Game</option>
               <option value="book" <?php echo (post('type', $type) === 'book') ? 'selected' : ''; ?>>Book</option>
            </select>
         </div>

         <div class="form-group">
            <label for="genre">Genre:</label>
            <select name="genre" id="genre">
               <option value="" disabled>Select Genre</option>
               <?php
               $genres = ['action', 'fantasy', 'sci-fi', 'horror', 'crime', 'rpg', 'fps', 'mmo', 'strategy', 'romance', 'history', 'biography', 'documentary'];
               foreach ($genres as $g): ?>
                  <option value="<?php echo $g; ?>" <?php echo (post('genre', $genre) === $g) ? 'selected' : ''; ?>>
                     <?php echo ucfirst($g); ?>
                  </option>
               <?php endforeach; ?>
            </select>
         </div>

         <div class="form-group">
            <label for="year">Year</label>
            <input type="number" id="year" name="year" placeholder="Year"
               value="<?php echo escape(post('year', $year)); ?>">
         </div>

         <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" placeholder="Stock"
               value="<?php echo escape(post('stock', $stock)); ?>">
         </div>

         <!-- Book-specific fields -->
         <div class="form-group type-specific type-book" style="display: none;">
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" placeholder="ISBN number"
               value="<?php echo escape(post('isbn', $isbn ?? '')); ?>">

            <label for="pages">Page Number</label>
            <input type="number" id="pages" name="pages" placeholder="Number of pages"
               value="<?php echo escape(post('pages', $pages ?? '')); ?>">

            <label for="author">Auteur</label>
            <input type="text" name="author" id="author" placeholder="Auteur"
               value=" <?php echo escape(post('author', $author ?? '')) ?>">
         </div>

         <!-- Movie-specific fields -->
         <div class="form-group type-specific type-movie" style="display: none;">
            <label for="duration">Duration (minutes)</label>
            <input type="number" id="duration" name="duration" placeholder="duration in minutes"
               value="<?php echo escape(post('duration', $duration ?? '')); ?>">

            <label for="director">Director</label>
            <input type="text" id="director" name="director" placeholder="Director name"
               value="<?php echo escape(post('director', $director ?? '')); ?>">

            <label for="classification">Classification</label>
            <select name="classification" id="classification">
               <option value="" disabled>Select la Classification</option>
               <option value="12" <?php echo (post('classification', $classification ?? '') == '12') ? 'selected' : ''; ?>>12</option>
               <option value="16" <?php echo (post('classification', $classification ?? '') == '16') ? 'selected' : ''; ?>>16</option>
               <option value="18" <?php echo (post('classification', $classification ?? '') == '18') ? 'selected' : ''; ?>>18</option>
            </select>
         </div>

         <!-- Game-specific fields -->
         <div class="form-group type-specific type-game" style="display: none;">
            <label for="platform">Platform</label>
            <input type="text" id="platform" name="platform" placeholder="Platform (PC, PS5, Xbox, etc.)"
               value="<?php echo escape(post('platform', $platform ?? '')); ?>">

            <label for="studio">Studio</label>
            <input type="text" id="studio" name="studio" placeholder="Game Studio"
               value="<?php echo escape(post('studio', $studio ?? '')); ?>">

            <label for="minimum_age">Age Minimum</label>
            <select name="minimum_age" id="minimum_age">
               <option value="" disabled>Select l'age minimum</option>
               <option value="3" <?php echo (post('minimum_age', $minimum_age ?? '') == '3') ? 'selected' : ''; ?>>3
               </option>
               <option value="7" <?php echo (post('minimum_age', $minimum_age ?? '') == '7') ? 'selected' : ''; ?>>7
               </option>
               <option value="12" <?php echo (post('minimum_age', $minimum_age ?? '') == '12') ? 'selected' : ''; ?>>12
               </option>
               <option value="16" <?php echo (post('minimum_age', $minimum_age ?? '') == '16') ? 'selected' : ''; ?>>16
               </option>
               <option value="18" <?php echo (post('minimum_age', $minimum_age ?? '') == '18') ? 'selected' : ''; ?>>18
               </option>
            </select>
         </div>

         <button type="reset" class="btn btn-secondary">Reset</button>
         <button type="submit" class="btn btn-primary">Update</button>
      </form>
   </div>
</section>