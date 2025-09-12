<?php
// Fonctions utilitaires

/**
 * Sécurise l'affichage d'une chaîne de caractères (protection XSS)
 */
function escape($string)
{
    if ($string === null) {
        return '';
    }
    return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
}

/**
 * Vérifie si l'utilisateur est connecté
 */
function is_logged_in()
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Récupère l'ID de l'utilisateur connecté
 */
function current_user_id()
{
    return $_SESSION['user_id'] ?? null;
}

function is_user_admin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// image upload
function upload_image($file)
{
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    if ($file['size'] > 2097152) {
        set_flash('error', 'L\'image doit être inférieure à 2MB');
        return false;
    }

    // check if the file is a valid image
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($mime_type, $allowed_mimes)) {
        set_flash('error', 'L\'image doit être au format JPG, JPEG, PNG ou GIF');
        return false;
    }

    // check if the image is a valid extension
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $image_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($image_extension, $allowed_extensions)) {
        set_flash('error', 'L\'image doit être au format JPG, JPEG, PNG ou GIF');
        return false;
    }

    // check image dimension
    $dimensions = getimagesize($file['tmp_name']);
    if ($dimensions === false) {
        set_flash('error', 'L\'image doit être une image');
        return false;
    }
    list($width, $height) = $dimensions;
    if ($width < 100 || $height < 100) {
        set_flash('error', 'L\'image doit être supérieure à 100x100');
        return false;
    }

    $upload_dir = PUBLIC_PATH . '/assets/uploads/covers';
    // $image_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $image_name = uniqid('img_', true) . '.' . $image_extension;
    $image_path = $upload_dir . '/' . $image_name;

    if (move_uploaded_file($file['tmp_name'], $image_path)) {
        return 'assets/images/media/' . $image_name;
    }
    return null;
}


/**
 * Affiche une chaîne sécurisée (échappée)
 */
function e($string)
{
    echo escape($string);
}

/**
 * Retourne une chaîne sécurisée sans l'afficher
 */
function esc($string)
{
    return escape($string);
}

/**
 * Génère une URL absolue
 */
function url($path = '')
{
    $base_url = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');
    return $base_url . '/' . $path;
}

/**
 * Redirection HTTP
 */
function redirect($path = '')
{
    $url = url($path);
    header("Location: $url");
    exit;
}

/**
 * Génère un token CSRF
 */
function csrf_token()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie un token CSRF
 */
function verify_csrf_token($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Définit un message flash
 */
function set_flash($type, $message)
{
    $_SESSION['flash_messages'][$type][] = $message;
}

/**
 * Récupère et supprime les messages flash
 */
function get_flash_messages($type = null)
{
    if (!isset($_SESSION['flash_messages'])) {
        return [];
    }

    if ($type) {
        $messages = $_SESSION['flash_messages'][$type] ?? [];
        unset($_SESSION['flash_messages'][$type]);
        return $messages;
    }

    $messages = $_SESSION['flash_messages'];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * Vérifie s'il y a des messages flash
 */
function has_flash_messages($type = null)
{
    if (!isset($_SESSION['flash_messages'])) {
        return false;
    }

    if ($type) {
        return !empty($_SESSION['flash_messages'][$type]);
    }

    return !empty($_SESSION['flash_messages']);
}

/**
 * Nettoie une chaîne de caractères
 */
function clean_input($data)
{
    // Vérifier si la donnée est null
    if ($data === null || $data === '') {
        return '';
    }

    // Convertir en string si nécessaire
    $data = (string) $data;

    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Valide une adresse email
 */
function validate_email($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Génère un mot de passe sécurisé
 */
function generate_password($length = 12)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $password;
}

/**
 * Hache un mot de passe
 */
function hash_password($password)
{
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Vérifie un mot de passe
 */
function verify_password($password, $hash)
{
    return password_verify($password, $hash);
}

/**
 * Formate une date
 */
function format_date($date, $format = 'd/m/Y H:i')
{
    return date($format, strtotime($date));
}

/**
 * Vérifie si une requête est en POST
 */
function is_post()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Vérifie si une requête est en GET
 */
function is_get()
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Retourne la valeur d'un paramètre POST
 */
function post($key, $default = null)
{
    return $_POST[$key] ?? $default;
}

/**
 * Retourne la valeur d'un paramètre GET
 */
function get($key, $default = null)
{
    return $_GET[$key] ?? $default;
}


/**
 * Retourne le nom de l'utilisateur connecté
 */
function current_user_name()
{
    return $_SESSION['user_name'] ?? null;
}

/**
 * Déconnecte l'utilisateur
 */
function logout()
{
    session_destroy();
    redirect('auth/login');
}

/**
 * Formate un nombre
 */
function format_number($number, $decimals = 2)
{
    return number_format($number, $decimals, ',', ' ');
}

/**
 * Génère un slug à partir d'une chaîne
 */
function generate_slug($string)
{
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    $string = preg_replace('/[\s-]+/', '-', $string);
    return trim($string, '-');
}

/**
 * Récupère un paramètre de configuration
 */
function get_setting($key, $default = null)
{
    $query = "SELECT value FROM settings WHERE key_name = ?";
    $result = db_select_one($query, [$key]);
    return $result ? $result['value'] : $default;
}

/**
 * Définit un paramètre de configuration
 */
function set_setting($key, $value)
{
    $query = "INSERT INTO settings (key_name, value) VALUES (?, ?) 
              ON DUPLICATE KEY UPDATE value = VALUES(value)";
    return db_execute($query, [$key, $value]);
}

/**
 * Vérifie si l'utilisateur est administrateur
 */
function is_admin()
{
    if (!is_logged_in()) {
        return false;
    }

    $query = "SELECT role FROM users WHERE id = ?";
    $user = db_select_one($query, [current_user_id()]);

    return $user && $user['role'] === 'admin';
}

/**
 * Redirige vers la page de connexion si l'utilisateur n'est pas connecté
 */
function require_login()
{
    if (!is_logged_in()) {
        redirect('auth/login');
    }
}

/**
 * Redirige vers la page d'accueil si l'utilisateur n'est pas admin
 */
function require_admin()
{
    require_login();
    if (!is_admin()) {
        set_flash('error', 'Accès refusé. Vous devez être administrateur.');
        redirect('home');
    }
}

/**
 * Valide un mot de passe selon les critères
 */
function validate_password($password)
{
    $errors = [];

    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères';
    }

    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Le mot de passe doit contenir au moins une lettre minuscule';
    }

    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Le mot de passe doit contenir au moins une lettre majuscule';
    }

    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Le mot de passe doit contenir au moins un chiffre';
    }

    return $errors;
}

/**
 * Valide un nom (prénom ou nom de famille)
 */
function validate_name($name)
{
    $errors = [];

    if (strlen($name) < 2) {
        $errors[] = 'Le nom doit contenir au moins 2 caractères';
    }

    if (strlen($name) > 50) {
        $errors[] = 'Le nom ne peut pas dépasser 50 caractères';
    }

    if (!preg_match('/^[a-zA-ZÀ-ÿ\s\-]+$/', $name)) {
        $errors[] = 'Le nom ne peut contenir que des lettres, espaces et tirets';
    }

    return $errors;
}

/**
 * Valide un titre de média
 */
function validate_media_title($title)
{
    $errors = [];

    if (strlen($title) < 1) {
        $errors[] = 'Le titre est obligatoire';
    }

    if (strlen($title) > 200) {
        $errors[] = 'Le titre ne peut pas dépasser 200 caractères';
    }

    return $errors;
}

/**
 * Valide un stock
 */
function validate_stock($stock)
{
    $errors = [];

    if (!is_numeric($stock) || $stock < 1) {
        $errors[] = 'Le stock doit être un nombre entier positif';
    }

    if ($stock > 999) {
        $errors[] = 'Le stock ne peut pas dépasser 999';
    }

    return $errors;
}

/**
 * Valide une année
 */
function validate_year($year)
{
    $errors = [];
    $current_year = date('Y');

    if (!is_numeric($year)) {
        $errors[] = 'L\'année doit être un nombre';
    } elseif ($year < 1900 || $year > $current_year) {
        $errors[] = "L'année doit être comprise entre 1900 et $current_year";
    }

    return $errors;
}

/**
 * Valide un genre
 */
