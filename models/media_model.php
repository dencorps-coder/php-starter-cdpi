<?php

function get_media_by_id($id) {
   $query = "SELECT * FROM media WHERE id = ?";
   return db_select_one($query, [$id]);
}

function create_media($title, $media_type, $media_genre, $year, $stock, $description, $image) {
   $yearInpt = $year ?? null;
   $query = "INSERT INTO media (title, type, genre, year, stock, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)";
   if (db_execute($query, [$title, $media_type, $media_genre, $yearInpt, $stock, $description, $image])) {
      return db_last_insert_id();
   }
   return false;
}

function update_media($id, $title, $media_type, $media_genre, $year, $stock, $description, $image) {
   $yearInpt = $year ?? null;
   $query = "UPDATE media SET title = ?, type = ?, genre = ?, year = ?, stock = ?, description = ?, image = ? WHERE id = ?";
   if (db_execute($query, [$title, $media_type, $media_genre, $yearInpt, $stock, $description, $image, $id])) {
      return true;
   }
   return false;
}

function get_all_media() {
   $query = "SELECT * FROM medias";
   return db_select($query);
}