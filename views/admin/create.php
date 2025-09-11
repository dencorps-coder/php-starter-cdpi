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
            <label for="image">Image:</label>
            <input type="file" id="image" name="image">
         </div>

         <div class="form-group">
            <label for="title">Titre de Media:</label>
            <input type="text" id="title" name="title" required placeholder="Titre de Media"
               value="<?php echo escape(post('title', '')) ?>">
         </div>

         <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" placeholder="Media Description"
               value="<?php echo escape(post('description', '')) ?>"></textarea>
         </div>

         <!-- Type select -->
         <div class="form-group">
            <label for="type">Type de Media:</label>
            <select name="type" id="type">
               <option value="" selected disabled>Select le Type</option>
               <option value="movie">Film</option>
               <option value="game">Jeux</option>
               <option value="book">Livre</option>
            </select>
         </div>

         <!-- Genre select -->
         <div class="form-group">
            <label for="genre">Genre:</label>
            <select name="genre" id="genre">
               <option value="" selected disabled>Select le Genre</option>
               <option value="action">Action</option>
               <option value="fantasy">Fantasy</option>
               <option value="sci-fi">Sci-Fi</option>
               <option value="horror">Horror</option>
               <option value="crime">Crime</option>
               <option value="rpg">RPG</option>
               <option value="fps">FPS</option>
               <option value="mmo">MMO</option>
               <option value="strategy">Strategy</option>
               <option value="romance">Romance</option>
               <option value="history">History</option>
               <option value="biography">Biography</option>
               <option value="documentary">Documentary</option>
            </select>
         </div>

         <!-- Year input -->
         <div class="form-group">
            <label for="year">Année de sortie:</label>
            <input type="number" id="year" name="year" placeholder="Année" min="1900" max="2025">
         </div>

         <!-- Stock input -->
         <div class="form-group">
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" placeholder="Stock" min="1" value="1">
         </div>

         <!-- Book-specific fields -->
         <div class="form-group type-specific type-book" style="display: none;">
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" placeholder="ISBN number">

            <label for="pages">Nombre de Pages</label>
            <input type="number" id="pages" name="pages" placeholder="Number of pages">

            <label for="author">Auteur</label>
            <input type="text" name="author" id="author" placeholder="Auteur">
         </div>

         <!-- Movie-specific fields -->
         <div class="form-group type-specific type-movie" style="display: none;">
            <label for="duration">Durée</label>
            <input type="number" id="duration" name="duration" min="1" max="999" placeholder="Duration in minutes">

            <label for="director">Director</label>
            <input type="text" id="director" name="director" placeholder="Director">

            <label for="classification">Classification</label>
            <select name="classification" id="classification">
               <option value="" selected disabled>Select la Classification</option>
               <option value="12">12</option>
               <option value="16">16</option>
               <option value="18">18</option>
            </select>
         </div>

         <!-- Game-specific fields -->
         <div class="form-group type-specific type-game" style="display: none;">
            <label for="platform">Platforme</label>
            <input type="text" id="platform" name="platform" placeholder="Platform (PC, PS5, Xbox, etc.)">

            <label for="studio">Studio</label>
            <input type="text" id="studio" name="studio" placeholder="Game Studio">

            <label for="minimum_age">Age Minimum</label>
            <select name="minimum_age" id="minimum_age">
               <option value="" selected disabled>Select l'age minimum</option>
               <option value="3">3</option>
               <option value="7">7</option>
               <option value="12">12</option>
               <option value="16">16</option>
               <option value="18">18</option>
            </select>
         </div>

         <button type="reset" class="btn btn-secondary">Reset</button>
         <button type="submit" class="btn btn-primary">Create</button>
      </form>
   </div>
</section>