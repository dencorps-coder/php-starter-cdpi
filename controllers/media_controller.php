<?php


function media_create()
{
   if (is_logged_in()) {
      redirect('home');
   }
   $data = [
      'title' => 'Create Media',
   ];

   if (is_post()) {
      $title = clean_input(post('title'));
      $description = clean_input(post('description'));
      $type = clean_input(post('type'));
      $genre = clean_input(post('genre'));
      $image = clean_input(post('image'));
      $year = clean_input(post('year'));

      if (empty($title) || empty($year) || empty($type) || empty($genre) || empty($image)) {
         set_flash('error', 'Veuillez remplir les champs avec un astérisque');
      } else {
         $media_id = create_media($title, $description, $type, $genre, $image, $year);
         if ($media_id) {
            set_flash('success', 'Media créé avec succès');
            redirect('media/show/' . $media_id);
         } else {
            set_flash('error', 'Erreur lors de la création du media');
         }
      }
   }
   load_view_with_layout('media/create', $data);
}


