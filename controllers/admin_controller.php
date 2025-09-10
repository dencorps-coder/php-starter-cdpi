<?php



function is_valid_title($title)
{
   if ($title === null || strlen(trim($title)) < 1 || strlen(trim($title)) > 200) {
      set_flash('error', "Le titre doit etre entre 1 et 200 characteres.");
      return false;
   }
   return true;
}

function admin_create()
{
   $data = [
      'title_page' => 'Create Media',
      'title' => post('title') ?? '',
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

      if (!is_valid_title($title)) {
         $errors[] = "Le titre n'est pas valide";
      }

      $year = ($year === false || $year === null || $year === '') ? null : $year;
      if ($year !== null && ($year < 1900 || $year > 2025)) {
         $errors[] = 'L\'année doit être entre 1900 et 2025';
      }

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
         $media_id = create_media($title, $media_type, $media_genre, $year, $stock, $description, $image);
         if (!$media_id) {
            throw new Exception("Erreur lors de la creation du media.");
         }
         $type_id = 0;
         switch ($media_type) {
            case 'Book':
               $creator_id = find_or_create_creator(clean_input(post('author')));
               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération du créateur.");
               $type_id = create_book($media_id, $creator_id, clean_input(post('isbn')) ?? null, filter_input(INPUT_POST, 'page_nbr', FILTER_VALIDATE_INT) ?? null);
               break;
            case 'Movie':
               $creator_id = find_or_create_creator(clean_input(post('director')));
               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération du créateur.");
               $duration = filter_input(INPUT_POST, 'duration', FILTER_VALIDATE_INT) ?? null;
               $classification = clean_input(post('classification'));
               $type_id = create_movie($media_id, $creator_id, filter_input(INPUT_POST, 'duration', FILTER_VALIDATE_INT) ?? null, $classification);
               break;
            case 'Game':
               $creator_id = find_or_create_creator(clean_input(post('studio')));
               if (!$creator_id)
                  throw new Exception("Erreur lors de la création ou récupération du créateur.");
               $type_id = create_game($media_id, clean_input(post('platform')), $creator_id, clean_input(post('minimum_age')));
               break;
         }
         if (!$type_id)
            throw new Exception("blabla");
         $pdo->commit();
         set_flash('success', "Media crée avec succes.");
         // redirect('admin/show/' . $media_id);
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

