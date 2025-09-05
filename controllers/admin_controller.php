<?php


   function admin_create()
   {
      // if (!is_logged_in()) {
      //    redirect('auth/login');
      // }

      // if (current_user_role() !== 'admin') {
      //    redirect('home');
      // }

      $data = [
         'title' => 'Create Media',
      ];

      if (is_post()) {
         $title = clean_input(post('title'));
         $media_type = clean_input(post('type'));
         $media_genre = clean_input(post('genre'));
         $year = filter_input(INPUT_POST, 'year', FILTER_VALIDATE_INT);
         $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT) ?? 1;
         $description = clean_input(post('description')) ?? null;

         if($year === false || $year === null || $year === '') {
            $year = null;
         } else if ($year < 1900 || $year > 2025) {
            set_flash('error', 'L\'année doit être entre 1900 et 2025');
            return load_view_with_layout('admin/create', $data);
         }

         $image = upload_image($_FILES['image']) ?? null;

         if (empty($title) || empty($media_type) || empty($media_genre)) {
            set_flash('error', 'Veuillez remplir les champs avec un astérisque');
         }
         else {
            $media_id = create_media($title, $media_type, $media_genre, $year, $stock, $description, $image);
            if ($media_id) {
               set_flash('success', 'Media créé avec succès');
               // redirect('admin/show/' . $media_id);
            } else {
               set_flash('error', 'Erreur lors de la création du media');
            }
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