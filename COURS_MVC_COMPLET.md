# 📚 COURS COMPLET - ARCHITECTURE MVC EN PHP
## Projet Médiathèque - Examen Mardi

---

## 🎯 OBJECTIF DU COURS
Comprendre l'architecture MVC (Model-View-Controller) et son implémentation en PHP procédural, en utilisant votre projet de médiathèque comme exemple concret.

---

## 1. QU'EST-CE QUE L'ARCHITECTURE MVC ?

### 🏗️ Définition
L'architecture MVC est un **pattern de conception** qui sépare une application en **3 couches distinctes** :

#### **M - MODEL (Modèle)**
- **Rôle** : Gestion des données et logique métier
- **Responsabilités** :
  - Accès à la base de données
  - Validation des données
  - Calculs et logique métier
  - Transformation des données

#### **V - VIEW (Vue)**
- **Rôle** : Présentation des données à l'utilisateur
- **Responsabilités** :
  - Affichage HTML/CSS
  - Formatage des données
  - Interface utilisateur
  - Templates et layouts

#### **C - CONTROLLER (Contrôleur)**
- **Rôle** : Coordination entre le modèle et la vue
- **Responsabilités** :
  - Traitement des requêtes HTTP
  - Appel des modèles appropriés
  - Préparation des données pour la vue
  - Gestion des redirections

---

## 2. IMPLÉMENTATION DANS VOTRE PROJET

### 📁 Structure des dossiers

```
php-starter-cdpi/
├── 📁 models/           # COUCHE MODÈLE
│   ├── user_model.php
│   ├── media_model.php
│   ├── rent_model.php
│   └── ...
├── 📁 views/            # COUCHE VUE
│   ├── layouts/
│   ├── home/
│   ├── auth/
│   └── ...
├── 📁 controllers/      # COUCHE CONTRÔLEUR
│   ├── home_controller.php
│   ├── auth_controller.php
│   └── ...
└── 📁 core/             # CŒUR DE L'APPLICATION
    ├── database.php
    ├── router.php
    └── view.php
```

---

## 3. ANALYSE DÉTAILLÉE DE CHAQUE COUCHE

### 🔧 COUCHE MODÈLE (Models)

#### **Exemple : `models/user_model.php`**
```php
<?php
// MODÈLE - Gestion des utilisateurs

/**
 * Récupère un utilisateur par son email
 * @param string $email
 * @return array|false
 */
function get_user_by_email($email) {
    $query = "SELECT * FROM users WHERE email = ?";
    return db_select_one($query, [$email]);
}

/**
 * Crée un nouvel utilisateur
 * @param string $first_name
 * @param string $last_name
 * @param string $email
 * @param string $password
 * @return bool
 */
function create_user($first_name, $last_name, $email, $password) {
    $query = "INSERT INTO users (first_name, last_name, email, password, role) 
              VALUES (?, ?, ?, ?, 'user')";
    return db_execute($query, [$first_name, $last_name, $email, $password]);
}

/**
 * Vérifie si un email existe déjà
 * @param string $email
 * @return bool
 */
function email_exists($email) {
    $query = "SELECT COUNT(*) as count FROM users WHERE email = ?";
    $result = db_select_one($query, [$email]);
    return $result && $result['count'] > 0;
}
?>
```

#### **Caractéristiques du Modèle :**
- ✅ **Fonctions pures** : Pas d'affichage, pas de redirection
- ✅ **Requêtes SQL** : Accès à la base de données
- ✅ **Validation** : Vérification des données
- ✅ **Réutilisabilité** : Fonctions utilisables partout

---

### 🎨 COUCHE VUE (Views)

#### **Exemple : `views/auth/login.php`**
```php
<!-- VUE - Formulaire de connexion -->

<div class="login-container">
    <h1>Connexion</h1>
    
    <!-- Messages d'erreur/succès -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?php echo escape($_SESSION['error']); 
                  unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <!-- Formulaire -->
    <form method="POST" action="<?php echo url('auth/login'); ?>">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-pink">Se connecter</button>
    </form>
</div>
```

#### **Caractéristiques de la Vue :**
- ✅ **HTML pur** : Structure de la page
- ✅ **PHP minimal** : Affichage des données uniquement
- ✅ **Pas de logique** : Pas de calculs complexes
- ✅ **Réutilisabilité** : Templates réutilisables

---

### 🎮 COUCHE CONTRÔLEUR (Controllers)

#### **Exemple : `controllers/auth_controller.php`**
```php
<?php
// CONTRÔLEUR - Gestion de l'authentification

/**
 * Affiche le formulaire de connexion
 */
function auth_login() {
    // 1. Vérifier si déjà connecté
    if (is_logged_in()) {
        redirect('home');
    }
    
    // 2. Préparer les données pour la vue
    $data = [
        'title' => 'Connexion'
    ];
    
    // 3. Gérer la soumission du formulaire
    if (is_post()) {
        // Vérification CSRF
        $csrf_token = post('csrf_token');
        if (empty($csrf_token) || !verify_csrf_token($csrf_token)) {
            set_flash('error', 'Token CSRF invalide');
            redirect('auth/login');
            return;
        }
        
        // Récupération des données
        $email = clean_input(post('email'));
        $password = post('password');
        
        // Validation
        if (empty($email) || empty($password)) {
            set_flash('error', 'Email et mot de passe obligatoires');
        } else {
            // Appel du modèle
            $user = get_user_by_email($email);
            
            if ($user && verify_password($password, $user['password'])) {
                // Connexion réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                set_flash('success', 'Connexion réussie !');
                redirect('home');
            } else {
                set_flash('error', 'Email ou mot de passe incorrect');
            }
        }
    }
    
    // 4. Charger la vue
    load_view_with_layout('auth/login', $data);
}
?>
```

#### **Caractéristiques du Contrôleur :**
- ✅ **Logique métier** : Traitement des requêtes
- ✅ **Coordination** : Appel des modèles et vues
- ✅ **Validation** : Vérification des données
- ✅ **Redirection** : Gestion du flux de l'application

---

## 4. FLUX DE DONNÉES MVC

### 🔄 Exemple concret : Connexion utilisateur

```
1. Utilisateur clique 'Se connecter'
2. Routeur : auth/login
3. Contrôleur : auth_login()
4. Formulaire soumis ?
   ├── Non → Charger vue : auth/login
   └── Oui → Validation CSRF
       ├── Validation données
       ├── Modèle : get_user_by_email()
       ├── Base de données
       ├── Utilisateur trouvé ?
       │   ├── Non → Message erreur
       │   └── Oui → Vérification mot de passe
       │       ├── Password correct ?
       │       │   ├── Non → Message erreur
       │       │   └── Oui → Création session
       │       │       └── Redirection vers home
       └── Affichage HTML final
```

---

## 5. AVANTAGES DE L'ARCHITECTURE MVC

### ✅ Séparation des responsabilités
- **Modèle** : Se concentre sur les données
- **Vue** : Se concentre sur l'affichage
- **Contrôleur** : Se concentre sur la logique

### ✅ Maintenabilité
- **Modifications isolées** : Changer la vue n'affecte pas le modèle
- **Code organisé** : Chaque fichier a un rôle précis
- **Debugging facilité** : Problèmes localisés rapidement

### ✅ Réutilisabilité
- **Modèles** : Fonctions réutilisables dans plusieurs contrôleurs
- **Vues** : Templates réutilisables avec différents données
- **Contrôleurs** : Logique réutilisable

### ✅ Évolutivité
- **Ajout de fonctionnalités** : Facile d'ajouter de nouveaux modèles/vues
- **Changements d'interface** : Modifier les vues sans toucher à la logique
- **Changements de base** : Modifier les modèles sans toucher aux vues

---

## 6. BONNES PRATIQUES MVC

### 📋 Règles d'or

#### **Pour les Modèles :**
- ✅ **Pas d'affichage** : Jamais d'`echo` ou `print`
- ✅ **Pas de redirection** : Jamais de `redirect()`
- ✅ **Fonctions pures** : Entrée → Traitement → Sortie
- ✅ **Validation des données** : Vérifier les paramètres d'entrée

#### **Pour les Vues :**
- ✅ **Pas de logique complexe** : Calculs simples uniquement
- ✅ **Pas d'accès direct à la DB** : Toujours via les modèles
- ✅ **Échappement des données** : Utiliser `escape()` pour la sécurité
- ✅ **Templates réutilisables** : Éviter la duplication

#### **Pour les Contrôleurs :**
- ✅ **Pas d'affichage HTML** : Déléguer aux vues
- ✅ **Validation des entrées** : Vérifier les données utilisateur
- ✅ **Gestion des erreurs** : Messages appropriés
- ✅ **Redirection appropriée** : Après traitement

---

## 7. EXEMPLES CONCRETS DE VOTRE PROJET

### 🔐 Système d'authentification

#### **Modèle (`models/user_model.php`)**
```php
function get_user_by_email($email) {
    $query = "SELECT * FROM users WHERE email = ?";
    return db_select_one($query, [$email]);
}

function create_user($first_name, $last_name, $email, $password) {
    $query = "INSERT INTO users (first_name, last_name, email, password, role) 
              VALUES (?, ?, ?, ?, 'user')";
    return db_execute($query, [$first_name, $last_name, $email, $password]);
}
```

#### **Contrôleur (`controllers/auth_controller.php`)**
```php
function auth_login() {
    if (is_logged_in()) {
        redirect('home');
    }
    
    if (is_post()) {
        $email = clean_input(post('email'));
        $password = post('password');
        
        $user = get_user_by_email($email);
        
        if ($user && verify_password($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            redirect('home');
        }
    }
    
    load_view_with_layout('auth/login', $data);
}
```

#### **Vue (`views/auth/login.php`)**
```php
<form method="POST" action="<?php echo url('auth/login'); ?>">
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <button type="submit">Se connecter</button>
</form>
```

### 📚 Système d'emprunt

#### **Modèle (`models/rent_model.php`)**
```php
function get_rents_by_user($user_id) {
    $query = "SELECT r.*, m.title as media_title 
              FROM rents r 
              LEFT JOIN medias m ON r.media_id = m.id 
              WHERE r.user_id = ? AND r.date_returned IS NULL";
    return db_select($query, [$user_id]);
}

function create_rent($user_id, $media_id) {
    $query = "INSERT INTO rents (user_id, media_id, date_created) 
              VALUES (?, ?, NOW())";
    return db_execute($query, [$user_id, $media_id]);
}
```

#### **Contrôleur (`controllers/rents_controller.php`)**
```php
function rents_create_direct() {
    if (!is_logged_in()) {
        redirect('auth/login');
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user_id = current_user_id();
        $media_id = $_POST['media_id'];
        
        // Vérifier limite de 3 emprunts
        $current_rents = get_rents_by_user($user_id);
        if (count($current_rents) >= 3) {
            $_SESSION['error'] = "Limite de 3 emprunts atteinte";
        } else {
            create_rent($user_id, $media_id);
            $_SESSION['success'] = "Emprunt créé !";
        }
        
        redirect('rents');
    }
}
```

#### **Vue (`views/medias/show.php`)**
```php
<form method="POST" action="<?php echo url('rents/create-direct'); ?>">
    <input type="hidden" name="media_id" value="<?php echo $media['id']; ?>">
    <button type="submit">📅 Emprunter</button>
</form>
```

---

## 8. QUESTIONS D'EXAMEN POSSIBLES

### ❓ Questions théoriques

#### **Q: "Expliquez le principe MVC"**
**R:** MVC sépare l'application en 3 couches :
- **Modèle** : Gère les données et la logique métier
- **Vue** : Affiche les données à l'utilisateur  
- **Contrôleur** : Coordonne entre le modèle et la vue

#### **Q: "Quels sont les avantages de MVC ?"**
**R:**
- **Séparation des responsabilités** : Chaque couche a un rôle précis
- **Maintenabilité** : Modifications isolées et localisées
- **Réutilisabilité** : Composants réutilisables
- **Évolutivité** : Facile d'ajouter des fonctionnalités

#### **Q: "Comment éviter les violations MVC ?"**
**R:**
- **Modèles** : Pas d'affichage, pas de redirection
- **Vues** : Pas de logique complexe, pas d'accès direct à la DB
- **Contrôleurs** : Pas d'affichage HTML, validation des entrées

### ❓ Questions pratiques

#### **Q: "Montrez-moi le flux de données pour un emprunt"**
**R:**
1. **Vue** : Formulaire d'emprunt
2. **Contrôleur** : `rents_create_direct()` - Validation + logique
3. **Modèle** : `create_rent()` - Insertion en base
4. **Vue** : Redirection vers "Mes emprunts"

#### **Q: "Où placeriez-vous la validation d'un email ?"**
**R:** Dans le **modèle** (`user_model.php`) car c'est de la logique métier liée aux données utilisateur.

#### **Q: "Comment gérez-vous la limite de 3 emprunts ?"**
**R:**
```php
$current_rents = get_rents_by_user($user_id);
if (count($current_rents) >= 3) {
    $_SESSION['error'] = "Limite de 3 emprunts atteinte";
    return;
}
```

---

## 9. STRUCTURE CSS MODULAIRE

### 🎨 Organisation des styles

#### **Fichier principal (`style.css`)**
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

### ✅ Avantages de la structure modulaire :
- **Maintenabilité** : Plus facile de modifier un style spécifique
- **Réutilisabilité** : Composants réutilisables
- **Performance** : Chargement optimisé
- **Collaboration** : Plusieurs développeurs peuvent travailler sur différents modules

---

## 10. SÉCURITÉ IMPLÉMENTÉE

### 🛡️ Protection CSRF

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

### 🔒 Sécurité des données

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

## 11. BASE DE DONNÉES

### 🗄️ Tables principales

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

### 🔗 Relations entre tables
- **users** ←→ **rents** (1:N) - Un utilisateur peut avoir plusieurs emprunts
- **medias** ←→ **rents** (1:N) - Un média peut être emprunté plusieurs fois
- **medias** ←→ **books/movies/games** (1:1) - Tables spécialisées par type

---

## 12. FONCTIONNALITÉS IMPLÉMENTÉES

### ✅ Système d'authentification
- Inscription avec validation email unique
- Connexion avec vérification mot de passe
- Gestion des sessions utilisateur
- Déconnexion sécurisée

### ✅ Gestion du catalogue
- Affichage de tous les médias
- Recherche par titre (recherche partielle)
- Filtres par type de média (livre/film/jeu)
- Filtres par genre et disponibilité
- Page de détail pour chaque média

### ✅ Système d'emprunt
- Limite de 3 emprunts simultanés par utilisateur
- Durée d'emprunt de 14 jours calendaires
- Vérification de disponibilité du média
- Calcul automatique de la date de retour
- Interface de retour d'emprunt

### ✅ Interface d'administration
- Boutons "Modifier" et "Supprimer" visibles uniquement pour les admins
- Gestion des rôles utilisateur (user/admin)
- Vérification des permissions

### ✅ Design responsive
- Interface adaptée mobile et desktop
- Menu hamburger sur mobile
- Grilles adaptatives
- Filtres optimisés pour petits écrans

---

## 13. POINTS FORTS À MENTIONNER

### 🎯 Architecture
1. **Architecture MVC propre** et respectée
2. **Séparation claire** des responsabilités
3. **Code maintenable** et bien structuré
4. **Structure CSS modulaire** et organisée

### 🔐 Sécurité
1. **Sécurité renforcée** avec tokens CSRF
2. **Requêtes préparées** contre les injections SQL
3. **Hachage sécurisé** des mots de passe
4. **Validation** de toutes les données utilisateur

### 🎨 Interface
1. **Design responsive** et moderne
2. **Interface intuitive** et ergonomique
3. **Cohérence visuelle** sur toutes les pages
4. **Messages d'erreur** informatifs

### 📋 Fonctionnalités
1. **Conformité totale** au cahier des charges
2. **Gestion d'erreurs** appropriée
3. **Flux utilisateur** optimisé
4. **Performance** et rapidité

---

## 14. CONCLUSION

### 🎯 Points clés à retenir

1. **MVC = Séparation claire** des responsabilités
2. **Modèle = Données** et logique métier
3. **Vue = Affichage** et interface utilisateur
4. **Contrôleur = Coordination** et traitement des requêtes
5. **Respecter les règles** de chaque couche
6. **Avantages** : Maintenabilité, réutilisabilité, évolutivité

### 💡 Conseil pour l'examen
- **Montrez** le flux de données concret
- **Expliquez** pourquoi chaque couche est importante
- **Démontrez** la séparation des responsabilités
- **Citez** les avantages de cette architecture
- **Présentez** les aspects sécurité
- **Montrez** le responsive design

### 🚀 Votre projet
- **Architecture MVC** parfaitement implémentée
- **Sécurité** renforcée et professionnelle
- **Design** moderne et responsive
- **Fonctionnalités** complètes et conformes
- **Code** propre et maintenable

**L'architecture MVC est un pattern fondamental en développement web !** 🚀

---

**Bonne chance pour votre examen ! 🍀**
