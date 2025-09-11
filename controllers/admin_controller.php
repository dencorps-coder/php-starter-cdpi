<?php

function admin_create()
{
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

function admin_update()
{
   $data = [
      'title' => 'Update Media',
   ];

   if (is_post()) {
      $title = clean_input(post('title'));
      $description = clean_input(post('description'));
      $type = clean_input(post('type'));
      $genre = clean_input(post('genre'));
      $image = clean_input(post('image'));
      $year = clean_input(post('year'));

      if (empty($title) || empty($year) || empty($type) || empty($genre)) {
         set_flash('error', 'Veuillez remplir les champs avec un astérisque');
      }
      // else {
      //    $media_id = update_media($title, $description, $type, $genre, $image, $year);
      //    if ($media_id) {
      //       set_flash('success', 'Media mis à jour avec succès');
      //       redirect('media/show/' . $media_id);
      //    } else {
      //       set_flash('error', 'Erreur lors de la mise à jour du media');
      //    }
      // }
   }
   load_view_with_layout('admin/update', $data);
}

/**
 * page de gestion de rent pour les admin !
 */
function admin_rent() {
   //avec le model recuperer les rent en cours
   $active_rents = get_all_active_rents();
   // var_dump($active_rents);
   //les envoyer a la vue ! 
   load_view_with_layout('admin/rent', ['rents' => $active_rents]);
   
}

