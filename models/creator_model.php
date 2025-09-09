<?php

function validate_creator_name($name)
{
   if ($name === null || strlen(trim($name)) < 2 || strlen(trim($name)) > 100) {
      set_flash('error', "Le nom du créateur doit être entre 2 et 100 caractères.");
      return false;
   }
   return true;
}

function get_creator_by_name($name)
{
   $name = clean_input($name);
   if (!validate_creator_name($name))
      return false;

   $query = "SELECT * FROM creators WHERE name = ?";
   return db_select_one($query, [$name]);
}

function create_creator($name)
{
   $name = clean_input($name);
   if (!validate_creator_name($name))
      return false;

   $name = trim($name);

   $query = "INSERT INTO creators (name) VALUES (?)";
   if (db_execute($query, [$name])) {
      return db_last_insert_id();
   }

   return false;
}

function find_or_create_creator($name)
{
   $creator = get_creator_by_name($name);
   if ($creator) {
      $creator['name'] = trim($creator['name']);
      return $creator['id'];
   }
   return create_creator($name);
}

function update_creator($id, $name)
{
   $name = trim($name);
   if (!validate_creator_name($name)) {
      return false;
   }

   $query = "UPDATE creators SET name = ? WHERE id = ?";
   return db_execute($query, [$name, $id]);
}

// Delete a creator by id
function delete_creator($id)
{
   $query = "DELETE FROM creators WHERE id = ?";
   return db_execute($query, [$id]);
}

// get creator by id
function get_creator_by_id($id)
{
   $query = "SELECT * FROM creators WHERE id = ?";
   return db_select_one($query, [$id]);
}