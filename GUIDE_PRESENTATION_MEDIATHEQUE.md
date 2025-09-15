# 📚 GUIDE COMPLET - PRÉSENTATION MÉDIATHÈQUE
## Examen - Mardi

---

## 🎯 TABLE DES MATIÈRES

1. [Architecture MVC](#1-architecture-mvc)
2. [Structure du Projet](#2-structure-du-projet)
3. [Base de Données](#3-base-de-données)
4. [Fonctionnalités Implémentées](#4-fonctionnalités-implémentées)
5. [Sécurité](#5-sécurité)
6. [Questions Potentielles](#6-questions-potentielles)
7. [Démonstrations](#7-démonstrations)

---

## 1. ARCHITECTURE MVC

### 🏗️ **Principe MVC (Model-View-Controller)**

#### **MODÈLE (M) - Gestion des données**
- **Rôle** : Accès et manipulation des données
- **Fichiers** : `models/` (user_model.php, media_model.php, etc.)
- **Fonctions** : `get_all_media()`, `create_rent()`, `get_user_by_email()`

#### **VUE (V) - Présentation**
- **Rôle** : Affichage des données à l'utilisateur
- **Fichiers** : `views/` (home/index.php, medias/show.php, etc.)
- **Templates** : HTML avec PHP pour l'affichage dynamique

#### **CONTRÔLEUR (C) - Logique métier**
- **Rôle** : Traitement des requêtes et coordination
- **Fichiers** : `controllers/` (home_controller.php, auth_controller.php, etc.)
- **Fonctions** : `home_index()`, `rents_create_direct()`, `auth_login()`

### 🔄 **Flux de données MVC**
```
1. Utilisateur → URL → Routeur
2. Routeur → Contrôleur approprié
3. Contrôleur → Modèle (récupération données)
4. Modèle → Base de données
5. Contrôleur → Vue (préparation données)
6. Vue → HTML final → Utilisateur
```

---

## 2. STRUCTURE DU PROJET

### 📁 **Architecture des dossiers**

```
php-starter-cdpi/
├── 📁 config/           # Configuration (database.php)
├── 📁 core/             # Cœur de l'application
│   ├── database.php     # Connexion BDD
│   ├── router.php       # Système de routage
│   └── view.php         # Système de templates
├── 📁 controllers/      # Contrôleurs MVC
├── 📁 models/           # Modèles MVC
├── 📁 views/            # Vues MVC
│   ├── layouts/         # Layouts communs
│   ├── home/           # Pages d'accueil
│   ├── auth/           # Authentification
│   ├── medias/         # Gestion médias
│   ├── rents/          # Gestion emprunts
│   └── search/         # Recherche
├── 📁 includes/         # Fonctions utilitaires
├── 📁 public/           # Fichiers publics
│   ├── assets/css/     # Styles CSS
│   └── assets/js/      # JavaScript
└── 📁 database/         # Schémas SQL
```

### 🎨 **Structure CSS Modulaire**

#### **Fichier principal : `style.css`**
```css
/* Import des modules CSS */
@import url('styles/base.css');
@import url('styles/layout.css');
@import url('styles/components.css');
@import url('styles/pages.css');
@import url('styles/responsive.css');
```

#### **Modules CSS :**
- **`base.css`** : Reset CSS, variables globales, typographie
- **`layout.css`** : Structure générale (header, navigation, footer)
- **`components.css`** : Composants réutilisables (boutons, formulaires)
- **`pages.css`** : Styles spécifiques aux pages
- **`responsive.css`** : Media queries et responsive design

---

## 3. BASE DE DONNÉES

### 🗄️ **Tables principales**

#### **Table `users`**
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password CHAR(60) NOT NULL,
    role ENUM('user','admin') NOT NULL
);
```

#### **Table `medias`**
```sql
CREATE TABLE medias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    media_type ENUM('book','movie','game') NOT NULL,
    media_genre ENUM('action','fantasy','sci-fi',...) NOT NULL,
    year INT,
    stock INT DEFAULT 1,
    description VARCHAR(500),
    image VARCHAR(250)
);
```

#### **Table `rents`**
```sql
CREATE TABLE rents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    media_id INT NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_returned TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (media_id) REFERENCES medias(id)
);
```

### 🔗 **Relations entre tables**
- **users** ←→ **rents** (1:N) - Un utilisateur peut avoir plusieurs emprunts
- **medias** ←→ **rents** (1:N) - Un média peut être emprunté plusieurs fois
- **medias** ←→ **books/movies/games** (1:1) - Tables spécialisées par type

---

## 4. FONCTIONNALITÉS IMPLÉMENTÉES

### 🔐 **Système d'authentification**

#### **Inscription (`auth_controller.php`)**
```php
function auth_register() {
    // 1. Vérification CSRF
    if (!verify_csrf_token(post('csrf_token'))) {
        set_flash('error', 'Token CSRF invalide');
        return;
    }
    
    // 2. Validation des données
    $email = clean_input(post('email'));
    $password = post('password');
    
    // 3. Vérification unicité email
    if (get_user_by_email($email)) {
        set_flash('error', 'Email déjà utilisé');
        return;
    }
    
    // 4. Hachage du mot de passe
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // 5. Création utilisateur
    create_user($first_name, $last_name, $email, $hashed_password);
}
```

#### **Connexion (`auth_controller.php`)**
```php
function auth_login() {
    // 1. Vérification CSRF
    // 2. Validation email/mot de passe
    // 3. Recherche utilisateur en BDD
    // 4. Vérification mot de passe
    // 5. Création session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_role'] = $user['role'];
}
```

### 📚 **Gestion du catalogue**

#### **Affichage des médias (`home_controller.php`)**
```php
function home_index() {
    // Récupération de tous les médias
    $medias = get_all_media();
    
    // Préparation des données pour la vue
    $data = [
        'title' => 'Accueil',
        'medias' => $medias
    ];
    
    // Chargement de la vue
    load_view_with_layout('home/index', $data);
}
```

#### **Recherche et filtres (`search_controller.php`)**
```php
function search_index() {
    // Récupération des paramètres de recherche
    $query = clean_input(get('q', ''));
    $type = clean_input(get('type', ''));
    
    // Construction de la requête SQL
    $sql = "SELECT * FROM medias WHERE 1=1";
    $params = [];
    
    if (!empty($query)) {
        $sql .= " AND title LIKE ?";
        $params[] = '%' . $query . '%';
    }
    
    // Exécution et affichage
    $medias = db_select($sql, $params);
}
```

### 📅 **Système d'emprunt**

#### **Règles métier respectées**
- ✅ **Maximum 3 emprunts** simultanés par utilisateur
- ✅ **Durée de 14 jours** calendaires
- ✅ **Vérification disponibilité** du média
- ✅ **Calcul automatique** de la date de retour

#### **Création d'emprunt (`rents_controller.php`)**
```php
function rents_create_direct() {
    // 1. Vérification CSRF
    // 2. Vérification utilisateur connecté
    // 3. Vérification limite de 3 emprunts
    // 4. Vérification disponibilité du média
    // 5. Création de l'emprunt
    // 6. Redirection vers "Mes emprunts"
}
```

### 🔧 **Interface d'administration**

#### **Boutons conditionnels**
```php
<?php if (is_admin()): ?>
    <a href="<?php echo url('medias/edit/' . $media['id']); ?>" class="btn btn-secondary">
        ✏️ Modifier
    </a>
    <a href="<?php echo url('medias/delete/' . $media['id']); ?>" class="btn btn-danger">
        🗑️ Supprimer
    </a>
<?php endif; ?>
```

---

## 5. SÉCURITÉ

### 🛡️ **Protection CSRF**

#### **Génération de token**
```php
function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
```

#### **Vérification de token**
```php
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && 
           hash_equals($_SESSION['csrf_token'], $token);
}
```

### 🔒 **Sécurité des données**

#### **Requêtes préparées**
```php
function get_user_by_email($email) {
    $query = "SELECT * FROM users WHERE email = ?";
    return db_select_one($query, [$email]);
}
```

#### **Nettoyage des données**
```php
$email = clean_input(post('email'));
$name = escape($user['name']);
```

#### **Hachage des mots de passe**
```php
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$is_valid = password_verify($password, $user['password']);
```

---

## 6. QUESTIONS POTENTIELLES

### ❓ **Questions techniques**

#### **Q: "Expliquez le principe MVC"**
**R:** Le MVC sépare l'application en 3 couches :
- **Modèle** : Gère les données et la logique métier
- **Vue** : Affiche les données à l'utilisateur
- **Contrôleur** : Coordonne entre le modèle et la vue

#### **Q: "Comment gérez-vous la sécurité ?"**
**R:** 
- **Requêtes préparées** pour éviter les injections SQL
- **Tokens CSRF** pour protéger les formulaires
- **Hachage des mots de passe** avec `password_hash()`
- **Validation et nettoyage** de toutes les données utilisateur

#### **Q: "Pourquoi une structure CSS modulaire ?"**
**R:**
- **Maintenabilité** : Plus facile de modifier un style spécifique
- **Réutilisabilité** : Composants réutilisables
- **Performance** : Chargement optimisé
- **Collaboration** : Plusieurs développeurs peuvent travailler sur différents modules

#### **Q: "Comment fonctionne le système de routage ?"**
**R:** 
```php
// URL: /medias/show/5
// Devient: controller='medias', action='show', params=[5]
// Appelle: medias_show(5)
```

### ❓ **Questions sur les fonctionnalités**

#### **Q: "Comment limitez-vous les emprunts à 3 ?"**
**R:** 
```php
$current_rents = get_rents_by_user($user_id);
if (count($current_rents) >= 3) {
    $_SESSION['error'] = "Limite de 3 emprunts atteinte";
    return;
}
```

#### **Q: "Comment calculez-vous la date de retour ?"**
**R:**
```php
$return_date = date('d/m/Y', strtotime($rent['date_created'] . ' +14 days'));
```

#### **Q: "Comment gérez-vous les rôles utilisateur ?"**
**R:**
```php
function is_admin() {
    return $_SESSION['user_role'] === 'admin';
}
```

### ❓ **Questions pièges**

#### **Q: "Que se passe-t-il si la base de données est indisponible ?"**
**R:** Les fonctions `db_select()` retournent `false`, et on gère l'erreur avec des messages appropriés.

#### **Q: "Comment gérez-vous les sessions expirées ?"**
**R:** La fonction `is_logged_in()` vérifie l'existence de la session et redirige vers la page de connexion.

#### **Q: "Que faites-vous en cas d'erreur SQL ?"**
**R:** Utilisation de `try-catch` et gestion des `PDOException` avec des messages d'erreur appropriés.

---

## 7. DÉMONSTRATIONS

### 🎬 **Scénarios de démonstration**

#### **1. Authentification**
1. Aller sur `/auth/register`
2. Créer un compte utilisateur
3. Se connecter avec les identifiants
4. Vérifier la redirection et la session

#### **2. Navigation et recherche**
1. Page d'accueil avec tous les médias
2. Utiliser la barre de recherche
3. Appliquer des filtres (type, genre)
4. Vérifier les résultats

#### **3. Système d'emprunt**
1. Cliquer sur "Voir" d'un média
2. Cliquer sur "Emprunter" (emprunt direct)
3. Vérifier la redirection vers "Mes emprunts"
4. Tester la limite de 3 emprunts

#### **4. Interface admin**
1. Se connecter avec un compte admin
2. Vérifier l'apparition des boutons "Modifier/Supprimer"
3. Se connecter avec un compte utilisateur normal
4. Vérifier que les boutons n'apparaissent pas

#### **5. Responsive design**
1. Tester sur mobile (Samsung Galaxy)
2. Vérifier le menu hamburger
3. Tester les filtres sur petit écran
4. Vérifier l'adaptabilité des cartes

---

## 📋 **CHECKLIST PRÉSENTATION**

### ✅ **Avant la présentation**
- [ ] Tester toutes les fonctionnalités
- [ ] Vérifier que la base de données est peuplée
- [ ] Préparer des comptes de test (user + admin)
- [ ] Vérifier le responsive sur mobile
- [ ] Préparer des exemples de médias variés

### ✅ **Pendant la présentation**
- [ ] Expliquer l'architecture MVC
- [ ] Montrer la structure des dossiers
- [ ] Démontrer les fonctionnalités principales
- [ ] Expliquer les aspects sécurité
- [ ] Montrer le responsive design

### ✅ **Questions à anticiper**
- [ ] Principe MVC et séparation des responsabilités
- [ ] Gestion de la sécurité (CSRF, SQL injection, XSS)
- [ ] Structure CSS modulaire et ses avantages
- [ ] Gestion des erreurs et cas limites
- [ ] Performance et optimisation

---

## 🎯 **POINTS FORTS À MENTIONNER**

1. **Architecture MVC propre** et respectée
2. **Sécurité renforcée** avec tokens CSRF
3. **Design responsive** et moderne
4. **Code maintenable** et bien structuré
5. **Conformité totale** au cahier des charges
6. **Gestion d'erreurs** appropriée
7. **Interface intuitive** et ergonomique

---

**Bonne chance pour votre présentation ! 🍀**
