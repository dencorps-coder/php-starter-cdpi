<?php

function get_media_by_id($id)
{
   $query = "SELECT * FROM medias WHERE id = ?";
   return db_select_one($query, [$id]);
}

// Validators
function is_valid_title($title)
{
   return !($title === null || strlen(trim($title)) < 1 || strlen(trim($title)) > 200);
}

function is_valid_media_type($media_type)
{
   return in_array($media_type, ['book', 'movie', 'game']);
}

function is_valid_media_genre($media_genre)
{
   $allowed_genre = ['action', 'fantasy', 'sci-fi', 'horror', 'crime', 'rpg', 'fps', 'mmo', 'strategy', 'romance', 'history', 'biography', 'documentary'];
   return (in_array($media_genre, $allowed_genre));
}

function is_valid_year($year)
{
   if ($year === null)
      return true; // optional field in db
   if (!ctype_digit((string) $year)) {
      return false; // reject non-numeric strings
   }
   return ((int) $year >= 1900 && $year <= 2025);
}

function is_valid_stock($stock)
{
   // Must be digits only and >= 1
   return ctype_digit((string) $stock) && (int) $stock >= 1;
}

function is_valid_description($description)
{
   if ($description === null)
      return true;

   $description = trim($description);
   return is_string($description) && strlen($description) <= 500;
}

function is_valid_image($image)
{
   if ($image === null)
      return true;

   $image = trim($image);
   return is_string($image) && strlen($image) <= 250;
}

// Models Crud
function create_media($title, $media_type, $media_genre, $year, $stock, $description, $image)
{
   $yearInput = $year === null ? null : (int) $year;
   $stockInput = $stock !== null ? (int) $stock : 1;
   if (!is_valid_title($title)) {
      return ['error' => "Titre invalide."];
   }
   if (!is_valid_media_type($media_type)) {
      return ['error' => "Media Type invalide."];
   }
   if (!is_valid_media_genre($media_genre)) {
      return ['error' => "Media Genre invalide."];
   }
   if (!is_valid_year($yearInput)) {
      return ['error' => "Année invalide (doit être entre 1900 et 2025)."];
   }
   if (!is_valid_stock($stockInput)) {
      return ['error' => "Stock invalide."];
   }
   if (!is_valid_description($description)) {
      return ['error' => "Description invalide (maximum 500 caractères)."];
   }
   if (!is_valid_image($image)) {
      return ['error' => "Erreur avec le path de l'image."];
   }
   $query = "INSERT INTO medias (title, media_type, media_genre, year, stock, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)";
   if (db_execute($query, [$title, $media_type, $media_genre, $yearInput, $stockInput, $description, $image])) {
      return db_last_insert_id();
   }
   return false;
}

function update_media($id, $title, $media_type, $media_genre, $year, $stock, $description, $image)
{
   $media = get_media_by_id($id);

   if (!$media)
      return false;

   $title = $title ?? $media['title'];
   $media_type = $media_type ?? $media['media_type'];
   $media_genre = $media_genre ?? $media['media_genre'];
   $yearInput = $year ?? $media['year'];
   $stockInput = $stock ?? $media['stock'];
   $description = $description ?? $media['description'];
   $image = $image ?? $media['image'];

   if (!is_valid_title($title)) {
      return ['error' => "Titre invalide."];
   }
   if (!is_valid_media_type($media_type)) {
      return ['error' => "Media Type invalide."];
   }
   if (!is_valid_media_genre($media_genre)) {
      return ['error' => "Media Genre invalide."];
   }
   if (!is_valid_year($yearInput)) {
      return ['error' => "Année invalide (doit être entre 1900 et 2025)."];
   }
   if (!is_valid_stock($stockInput)) {
      return ['error' => "Stock invalide."];
   }
   if (!is_valid_description($description)) {
      return ['error' => "Description invalide (maximum 500 caractères)."];
   }
   if (!is_valid_image($image)) {
      return ['error' => "Erreur avec le path de l'image."];
   }

   $query = "UPDATE medias SET title = ?, media_type = ?, media_genre = ?, year = ?, stock = ?, description = ?, image = ? WHERE id = ?";
   if (db_execute($query, [$title, $media_type, $media_genre, $yearInput, $stockInput, $description, $image, $id])) {
      return true;
   }
   return false;
}

// get all medias
function get_paginated_medias($limit = 20, $offset = 0)
{
   $query = "SELECT * FROM medias LIMIT ? OFFSET ?";
   return db_select($query, [$limit, $offset]);
}

// get total count for medias
function get_medias_count()
{
   $query = "SELECT COUNT(*) as total FROM medias";
   $result = db_select($query);
   return $result[0]['total'] ?? 0;
}

// Alias pour compatibilité
function get_all_media()
{
   return get_all_medias();
}

/**
 * Supprime un média
 */
function delete_media($id)
{
   $query = "DELETE FROM medias WHERE id = ?";
   return db_execute($query, [$id]);
}
