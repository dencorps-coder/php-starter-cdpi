<?php

function admin_create()
{
   if (!is_logged_in() || !is_user_admin()) {
      set_flash('error', 'Accès refusé. Vous devez être administrateur.');
      redirect('home');
      return;
   }
   $data = [
      'title' => 'Create Media',
      'media_title' => post('title') ?? '',
      'type' => post('type') ?? '',
      'genre' => post('genre') ?? '',
      'year' => post('year') ?? '',
      'stock' => post('stock') ?? 1,
      'description' => post('description') ?? ''
   ];
   $errors = [];

   if (is_post()) {

      if (!verify_csrf_token(post('csrf_token'))) {
         $errors[] = 'Formulaire invalide ou expiré.';
      }

      $title = clean_input(post('title'));
      $media_type = clean_input(post('type'));
      $media_genre = clean_input(post('genre'));
      $year = filter_input(INPUT_POST, 'year', FILTER_VALIDATE_INT);
      $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT) ?? 1;
      $description = clean_input(post('description')) ?? null;
      $image = upload_image($_FILES['image']) ?? null;

      if (empty($title))
         $errors[] = 'Le titre est obligatoire';
      if (empty($media_type))
         $errors[] = 'Le type est obligatoire';
      if (empty($media_genre))
         $errors[] = 'Le genre est obligatoire';

      if (!empty($errors)) {
         foreach ($errors as $err)
            set_flash('error', $err);
         return load_view_with_layout('admin/create', $data);
      }

      $pdo = db_connect();
      $pdo->beginTransaction();

      try {

         $result = create_media($title, $media_type, $media_genre, $year, $stock, $description, $image);

         if (is_array($result) && isset($result['error'])) {
            $errors[] = $result['error'];
         }
         if (!$result) {
            throw new Exception("Erreur lors de la creation du media.");
         }

         $type_id = 0;

         switch ($media_type) {

            case 'book':

               $creator_id = find_or_create_creator(clean_input(post('author')));

               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération du créateur.");

               $book_result = create_book(
                  $result,
                  $creator_id,
                  clean_input(post('isbn')) ?? null,
                  filter_input(INPUT_POST, 'page_nbr', FILTER_VALIDATE_INT) ?? null
               );

               if (is_array($book_result) && isset($book_result['error'])) {
                  $errors[] = $book_result['error'];
               } elseif (!$book_result) {
                  throw new Exception("Erreur lors de la création du livre.");
               } else {
                  $type_id = $book_result;
               }

               break;

            case 'movie':

               $creator_id = find_or_create_creator(clean_input(post('director')));

               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération du créateur.");

               $duration = filter_input(INPUT_POST, 'duration', FILTER_VALIDATE_INT);
               $duration = ($duration === false || $duration === null || $duration === '') ? null : $duration;

               $movie_result = create_movie(
                  $result,
                  $creator_id,
                  $duration,
                  clean_input(post('classification'))
               );

               if (is_array($movie_result) && isset($movie_result['error'])) {
                  $errors[] = $movie_result['error'];
               } elseif (!$movie_result) {
                  throw new Exception("Erreur lors de la creation du livre.");
               } else {
                  $type_id = $movie_result;
               }

               break;

            case 'game':

               $creator_id = find_or_create_creator(clean_input(post('studio')));

               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération du créateur.");

               $game_result = create_game(
                  $result,
                  clean_input(post('platform')),
                  $creator_id,
                  clean_input(post('minimum_age'))
               );

               if (is_array($game_result) && isset($game_result['error'])) {
                  $errors[] = $game_result['error'];
               } else if (!$game_result) {
                  throw new Exception('Erreur lors de la creation du jeux.');
               } else {
                  $type_id = $game_result;
               }

               break;
         }

         if (!empty($errors)) {
            foreach ($errors as $err) {
               set_flash('error', $err);
            }
            $pdo->rollBack(); // rollback transaction if validators failed
            return load_view_with_layout('admin/create', $data);
         }

         if (!$type_id)
            throw new Exception("Erreur lors de la creation du media type.");
         $pdo->commit();
         set_flash('success', "Media crée avec succes.");
         // redirect('admin/show/' . $result);
         // 
         // HERE I SHOULD REDIRECT TO THE CREATED MEDIA UNLESS I WOULD RATHER STAY ON CREATION IF I HAVE MULTIPLE CREATIONS FOR EXAMPLE
         // 
      } catch (Exception $e) {
         $pdo->rollBack();
         set_flash('error', $e->getMessage());
      }
   }
   load_view_with_layout('admin/create', $data);
}

function admin_update($id)
{
   if (!is_logged_in() || !is_user_admin()) {
      set_flash('error', 'Accès refusé. Vous devez être administrateur.');
      redirect('home');
      return;
   }
   $errors = [];
   $media_to_update = get_media_by_id($id);

   $data = [
      'title' => 'Update Media',
      'media_title' => $media_to_update['title'],
      'type' => $media_to_update['media_type'],
      'genre' => $media_to_update['media_genre'],
      'year' => $media_to_update['year'],
      'stock' => $media_to_update['stock'],
      'description' => $media_to_update['description'],
      'image' => $media_to_update['image'] ?? null,
   ];

   if (!$media_to_update) {
      throw new Exception("Erreur, la media n'existe pas.");
   }

   switch ($media_to_update['media_type']) {

      case "book":
         $book_to_update = get_book_by_media_id($id);

         if (!$book_to_update) {
            $errors[] = "Le livre n'existes pas.";
            break;
         }
         $creator_to_update = get_creator_by_id((int) $book_to_update['author']);

         if (!$creator_to_update) {
            $errors[] = "L'auteur n'existe pas.";
            break;
         }
         $data = array_merge($data, [
            'author' => $creator_to_update['name'],
            'isbn' => $book_to_update['isbn'] ?? null
         ]);
         break;

      case 'movie':
         $movie_to_update = get_movie_by_media_id($id);

         if (!$movie_to_update) {
            $errors[] = "Le film n'existes pas.";
            break;
         }
         $creator_to_update = get_creator_by_id((int) $movie_to_update['director']);

         if (!$creator_to_update) {
            $errors[] = "Le directeur n'existe pas.";
            break;
         }
         $data = array_merge($data, [
            'director' => $creator_to_update['name'],
            'duration' => $movie_to_update['duration'] ?? null,
            'classification' => $movie_to_update['classification'],
         ]);
         break;

      case 'game':
         $game_to_update = get_game_by_media_id($id);

         if (!$game_to_update) {
            $errors[] = "Le jeux n'existes pas.";
            break;
         }
         $creator_to_update = get_creator_by_id((int) $game_to_update['studio']);

         if (!$creator_to_update) {
            $errors[] = "Le studio n'existe pas.";
            break;
         }
         $data = array_merge($data, [
            'platform' => $game_to_update['platform'],
            'studio' => $creator_to_update['name'],
            'minimum_age' => $game_to_update['minimum_age'],
         ]);
         break;
   }

   if (is_post()) {

      if (!verify_csrf_token(post('csrf_token'))) {
         $errors[] = 'Formulaire invalide ou expiré.';
      }

      $title = clean_input(post('title'));
      $media_type = clean_input(post('type'));
      $media_genre = clean_input(post('genre'));
      $year = filter_input(INPUT_POST, 'year', FILTER_VALIDATE_INT);
      $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT) ?? 1;
      $description = clean_input(post('description')) ?? null;
      $image = upload_image($_FILES['image']) ?? $media_to_update['image']; // keep old image if no new upload

      // Basic validation
      if (empty($title))
         $errors[] = 'Le titre est obligatoire';
      if (empty($media_type))
         $errors[] = 'Le type est obligatoire';
      if (empty($media_genre))
         $errors[] = 'Le genre est obligatoire';

      if (!empty($errors)) {
         foreach ($errors as $err)
            set_flash('error', $err);
         return load_view_with_layout('admin/update', $data);
      }

      $pdo = db_connect();
      $pdo->beginTransaction();

      try {
         // Update media row
         $result = update_media($id, $title, $media_type, $media_genre, $year, $stock, $description, $image);

         if (is_array($result) && isset($result['error'])) {
            $errors[] = $result['error'];
         }
         if (!$result) {
            throw new Exception("Erreur lors de la mise à jour du media.");
         }

         // Update type-specific row
         switch ($media_type) {
            case 'book':
               $creator_id = find_or_create_creator(clean_input(post('author')));
               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération de l'auteur.");

               $book_result = update_book(
                  $id,
                  $creator_id,
                  clean_input(post('isbn')) ?? null,
                  filter_input(INPUT_POST, 'page_nbr', FILTER_VALIDATE_INT) ?? null
               );

               if (is_array($book_result) && isset($book_result['error'])) {
                  $errors[] = $book_result['error'];
               } elseif (!$book_result) {
                  throw new Exception("Erreur lors de la mise à jour du livre.");
               }
               break;

            case 'movie':
               $creator_id = find_or_create_creator(clean_input(post('director')));
               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération du directeur.");

               $duration = filter_input(INPUT_POST, 'duration', FILTER_VALIDATE_INT);
               $duration = ($duration === false || $duration === null || $duration === '') ? null : $duration;

               $movie_result = update_movie(
                  $id,
                  (int) $creator_id,
                  $duration,
                  clean_input(post('classification'))
               );

               if (is_array($movie_result) && isset($movie_result['error'])) {
                  $errors[] = $movie_result['error'];
               } elseif (!$movie_result) {
                  throw new Exception("Erreur lors de la mise à jour du film.");
               }
               break;

            case 'game':
               $creator_id = find_or_create_creator(clean_input(post('studio')));
               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération du studio.");

               $game_result = update_game(
                  $id,
                  clean_input(post('platform')),
                  $creator_id,
                  clean_input(post('minimum_age'))
               );

               if (is_array($game_result) && isset($game_result['error'])) {
                  $errors[] = $game_result['error'];
               } elseif (!$game_result) {
                  throw new Exception("Erreur lors de la mise à jour du jeu.");
               }
               break;
         }

         // If validation failed, rollback and show form again
         if (!empty($errors)) {
            foreach ($errors as $err)
               set_flash('error', $err);
            $pdo->rollBack();
            return load_view_with_layout('admin/update', $data);
         }

         $pdo->commit();
         set_flash('success', "Media mis à jour avec succès.");
         // redirect('admin/show/' . $id);

      } catch (Exception $e) {
         $pdo->rollBack();
         set_flash('error', $e->getMessage());
      }
   }

   load_view_with_layout('admin/update', $data);
}

/**
 * page de gestion de rent pour les admin !
 */
function admin_rent()
{
   //avec le model recuperer les rent en cours
   $active_rents = get_all_active_rents();
   //les envoyer a la vue ! 
   load_view_with_layout('admin/rent', ['rents' => $active_rents]);

}

function admin_delete($id)
{
   if (!is_logged_in() || !is_user_admin()) {
      set_flash('error', 'Accès refusé. Vous devez être administrateur.');
      redirect('home'); // or wherever you want non-admins to go
      return;
   }
   $media_to_delete = delete_media($id);

   if (!$media_to_delete) {
      set_flash('error', "Erreur lors de supprimation du media.");
   } else {
      set_flash('error', "Media supprime avec succes.");
      redirect('home');
      return;
   }
}

//  afficher tout les emprunts en retard
// admin autorisé
function admin_late()
{
   if (is_logged_in() && is_user_admin()) {
      var_dump('accepté comme admin');
      //on va pouvoir faire notre logique d'affiche
   } else {
      //si ils sont pas admin on les redirige
      redirect('home');
   }
   // user pas autorisé
}

function admin_dashboard()
{
   if (!is_logged_in() || !is_user_admin()) {
      set_flash('error', 'Accès refusé. Vous devez être administrateur.');
      redirect('home');
      return;
   }

   $users = get_all_users_dashboard();

   $data = [
      'title' => "Admin Dashboard",
      'users' => $users
   ];

   load_view_with_layout('admin/dashboard', $data);

}

function admin_rents()
{
   if (!is_logged_in() || !is_user_admin()) {
      $_SESSION['error'] = "Accès interdit";
      redirect('');
      return;
   }

   // 2️⃣ Get all rents with details
   $all_rents = get_all_rents_with_details();

   // 3️⃣ Prepare arrays
   $late_rents = [];
   $current_rents = [];
   $returned_rents = [];

   $now = time();

   foreach ($all_rents as $rent) {
      $date_created = strtotime($rent['date_created']);
      $date_limit = strtotime('+14 days', $date_created);

      if (is_null($rent['date_returned'])) {
         if ($now > $date_limit) {
            $late_rents[] = $rent;
         } else {
            $current_rents[] = $rent;
         }
      } else {
         $returned_rents[] = $rent;
      }
   }

   // 4️⃣ Load admin view with the three arrays
   load_view_with_layout('admin/rents', [
      'late_rents' => $late_rents,
      'current_rents' => $current_rents,
      'returned_rents' => $returned_rents
   ]);
}

function admin_force_return($rent_id = null)
{
   // 1️⃣ Vérifier que l'utilisateur est admin
   if (!is_logged_in() || !is_user_admin()) {
      $_SESSION['error'] = "Accès refusé. Vous devez être administrateur.";
      redirect('');
      return;
   }

   // 2️⃣ Vérifier que l'ID de l'emprunt est fourni
   if (!$rent_id) {
      $_SESSION['error'] = "ID d'emprunt manquant.";
      redirect('admin/rents');
      return;
   }

   // 3️⃣ Vérifier que l'emprunt existe
   $rent = get_rent_by_id($rent_id);
   if (!$rent) {
      $_SESSION['error'] = "Emprunt introuvable (ID: $rent_id).";
      redirect('admin/rents');
      return;
   }

   // 4️⃣ Vérifier si l'emprunt n'est pas déjà retourné
   if (!is_null($rent['date_returned'])) {
      $_SESSION['error'] = "Cet emprunt a déjà été retourné.";
      redirect('admin/rents');
      return;
   }

   // 5️⃣ Forcer le retour
   if (return_rent($rent_id)) {
      $_SESSION['success'] = "Emprunt retourné avec succès !";
   } else {
      $_SESSION['error'] = "Erreur lors du retour de l'emprunt.";
   }

   // 6️⃣ Rediriger vers la liste des emprunts admin
   redirect('admin/rents');
}
