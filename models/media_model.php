<?php

function get_media_by_id($id) {
   $query = "SELECT * FROM medias WHERE id = ?";
   return db_select_one($query, [$id]);
}

function create_media($title, $media_type, $media_genre, $year, $stock, $description, $image) {
   $yearInpt = $year ?? null;
   $stockInput = $stock ?? 1;
   $query = "INSERT INTO medias (title, media_type, media_genre, year, stock, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)";
   if (db_execute($query, [$title, $media_type, $media_genre, $yearInpt, $stockInput, $description, $image])) {
      return db_last_insert_id();
   }
   return false;
}

function update_media($id, $title, $media_type, $media_genre, $year, $stock, $description, $image) {
   $yearInpt = $year ?? null;
   $stockInput = $stock ?? 1;
   $query = "UPDATE medias SET title = ?, media_type = ?, media_genre = ?, year = ?, stock = ?, description = ?, image = ? WHERE id = ?";
   if (db_execute($query, [$title, $media_type, $media_genre, $yearInpt, $stockInput, $description, $image, $id])) {
      return true;
   }
   return false;
}

function get_all_medias() {
   $query = "SELECT * FROM medias";
   return db_select($query);
}

// Alias pour compatibilité
function get_all_media() {
   return get_all_medias();
}

/**
 * Supprime un média
 */
function delete_media($id) {
   $query = "DELETE FROM medias WHERE id = ?";
   return db_execute($query, [$id]);
}
