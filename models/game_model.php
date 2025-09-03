<?php

// Modèle pour les jeux (games)


function is_valid_platform($platform) {
    if($platform === null) return true; //null dans le schema
    $allowed = ['PC','PlayStation','Xbox','Nintendo','Mobile'];
    return in_array($platform,$allowed, true);
}

var_dump($platform, $allowed);

