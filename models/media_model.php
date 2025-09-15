<?php

/**
 * Retrieve a single media row by its primary key.
 *
 * @param int $id Media identifier
 * @return array|null Associative row or null if not found
 */
function get_media_by_id($id)
{
   $query = "SELECT * FROM medias WHERE id = ?";
   return db_select_one($query, [$id]);
}

// Validators
/**
 * Validate the media title length (1..200, trimmed).
 *
 * @param string|null $title
 * @return bool
 */
function is_valid_title($title)
{
   return !($title === null || strlen(trim($title)) < 1 || strlen(trim($title)) > 200);
}

/**
 * Validate allowed media types.
 *
 * @param string $media_type
 * @return bool
 */
function is_valid_media_type($media_type)
{
   return in_array($media_type, ['book', 'movie', 'game']);
}

/**
 * Validate allowed media genres.
 *
 * @param string $media_genre
 * @return bool
 */
function is_valid_media_genre($media_genre)
{
   $allowed_genre = ['action', 'fantasy', 'sci-fi', 'horror', 'crime', 'rpg', 'fps', 'mmo', 'strategy', 'romance', 'history', 'biography', 'documentary'];
   return (in_array($media_genre, $allowed_genre));
}

/**
 * Validate year input: null allowed, numeric, and within [1900, 2025].
 *
 * @param int|string|null $year
 * @return bool
 */
function is_valid_year($year)
{
   if ($year === null)
      return true; // Optional field in the database
   if (!ctype_digit((string) $year)) {
      return false; // Reject non-numeric strings
   }
   return ((int) $year >= 1900 && $year <= 2025);
}

/**
 * Validate stock: numeric digits and >= 1.
 *
 * @param int|string $stock
 * @return bool
 */
function is_valid_stock($stock)
{
   // Must be digits only and >= 1
   return ctype_digit((string) $stock) && (int) $stock >= 1;
}

/**
 * Validate optional description: <= 500 characters.
 *
 * @param string|null $description
 * @return bool
 */
function is_valid_description($description)
{
   if ($description === null)
      return true;

   $description = trim($description);
   return is_string($description) && strlen($description) <= 500;
}

/**
 * Validate optional image path: <= 250 characters.
 *
 * @param string|null $image
 * @return bool
 */
function is_valid_image($image)
{
   if ($image === null)
      return true;

   $image = trim($image);
   return is_string($image) && strlen($image) <= 250;
}

// CRUD operations
/**
 * Create a new media row after validating inputs.
 *
 * @param string $title
 * @param string $media_type
 * @param string $media_genre
 * @param int|null $year
 * @param int|null $stock
 * @param string|null $description
 * @param string|null $image
 * @return array|int|false Insert id on success, error array or false on failure
 */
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

/**
 * Update an existing media row; null inputs keep current values.
 *
 * @param int $id
 * @param string|null $title
 * @param string|null $media_type
 * @param string|null $media_genre
 * @param int|null $year
 * @param int|null $stock
 * @param string|null $description
 * @param string|null $image
 * @return bool|array True on success, error array or false on failure
 */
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

/**
 * Retrieve a page of media rows.
 *
 * @param int $limit Number of rows to return
 * @param int $offset Number of rows to skip
 * @return array List of rows
 */
function get_paginated_medias($limit = 20, $offset = 0)
{
   // cast to int to avoid SQL injection
   $limit = (int) $limit;
   $offset = (int) $offset;
   $query = "SELECT * FROM medias LIMIT ? OFFSET ?";
   return db_select($query, [$limit, $offset]);
}

/**
 * Get total number of media rows for pagination.
 *
 * @return int
 */
function get_medias_count()
{
   $query = "SELECT COUNT(*) as total FROM medias";
   $result = db_select($query);
   return $result[0]['total'] ?? 0;
}

/**
 * Fetch media with filters and pagination.
 *
 * Supports title search, type mapping (FR -> DB), genre match,
 * and availability filter. Results ordered by title ASC.
 *
 * @param string $query Title substring
 * @param string $type 'livre'|'film'|'jeu' or DB values
 * @param string $genre Partial genre match
 * @param string $disponibilite 'disponible' to restrict to stock > 0
 * @param int $limit Page size
 * @param int $offset Offset for pagination
 * @return array Matching rows
 */
function search_medias($query = '', $type = '', $genre = '', $disponibilite = '', $limit = 20, $offset = 0)
{
   $sql = "SELECT * FROM medias WHERE 1=1";
   $params = [];

   // Search by title
   if (!empty($query)) {
      $sql .= " AND title LIKE ?";
      $params[] = '%' . $query . '%';
   }

   // Filter by type (convert FR -> DB values)
   if (!empty($type)) {
      $type_mapping = [
         'livre' => 'book',
         'film' => 'movie',
         'jeu' => 'game'
      ];
      $db_type = $type_mapping[$type] ?? $type;
      if (in_array($db_type, ['book', 'movie', 'game'])) {
         $sql .= " AND media_type = ?";
         $params[] = $db_type;
      }
   }

   // Filter by genre
   if (!empty($genre)) {
      $sql .= " AND media_genre LIKE ?";
      $params[] = '%' . $genre . '%';
   }

   // Filter by availability
   if ($disponibilite === 'disponible') {
      $sql .= " AND stock > 0";
   }

   // Order results
   $sql .= " ORDER BY title ASC LIMIT ? OFFSET ?";
   $params[] = $limit;
   $params[] = $offset;

   return db_select($sql, $params);
}

/**
 * Count media with filters (for pagination)
 *
 * Mirrors search_medias filters to compute total pages.
 *
 * @param string $query
 * @param string $type French or DB type value
 * @param string $genre Partial genre match
 * @param string $disponibilite 'disponible' to restrict to stock > 0
 * @return int Total matching rows
 */
function count_search_medias($query = '', $type = '', $genre = '', $disponibilite = '')
{
   $sql = "SELECT COUNT(*) as total FROM medias WHERE 1=1";
   $params = [];

   if (!empty($query)) {
      $sql .= " AND title LIKE ?";
      $params[] = '%' . $query . '%';
   }

   if (!empty($type)) {
      $type_mapping = [
         'livre' => 'book',
         'film' => 'movie',
         'jeu' => 'game'
      ];
      $db_type = $type_mapping[$type] ?? $type;
      if (in_array($db_type, ['book', 'movie', 'game'])) {
         $sql .= " AND media_type = ?";
         $params[] = $db_type;
      }
   }

   if (!empty($genre)) {
      $sql .= " AND media_genre LIKE ?";
      $params[] = '%' . $genre . '%';
   }

   if ($disponibilite === 'disponible') {
      $sql .= " AND stock > 0";
   }

   $result = db_select($sql, $params);
   return $result[0]['total'] ?? 0;
}

/**
 * Delete a media item by id.
 *
 * @param int $id
 * @return bool
 */
function delete_media($id)
{
   $query = "DELETE FROM medias WHERE id = ?";
   return db_execute($query, [$id]);
}