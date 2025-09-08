<?php
/**
 * Page d'analyse de la structure de base de données
 * Accessible via : http://localhost/php-starter-cdpi/public/analyze_db.php
 */

session_start();
require_once '../config/database.php';
require_once '../core/database.php';
require_once '../includes/helpers.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analyse Structure BDD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .section { margin: 20px 0; padding: 15px; border-left: 4px solid #007cba; background: #f8f9fa; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #007cba; color: white; }
        .success { color: #28a745; }
        .warning { color: #ffc107; }
        .error { color: #dc3545; }
        .info { color: #17a2b8; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Analyse de la Structure Base de Données</h1>
        
        <?php
        try {
            // Vérifier la connexion
            $pdo = db_connect();
            echo '<p class="success">✅ Connexion à la base de données réussie</p>';

            // 1. STRUCTURE TABLE MEDIAS
            echo '<div class="section">';
            echo '<h2>📋 Structure Table MEDIAS</h2>';
            
            $query = "DESCRIBE medias";
            $structure = db_select($query);
            
            echo '<table>';
            echo '<tr><th>Champ</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th></tr>';
            
            foreach ($structure as $column) {
                echo '<tr>';
                echo '<td><strong>' . $column['Field'] . '</strong></td>';
                echo '<td>' . $column['Type'] . '</td>';
                echo '<td>' . ($column['Null'] == 'YES' ? '✅' : '❌') . '</td>';
                echo '<td>' . ($column['Key'] ? '🔑 ' . $column['Key'] : '-') . '</td>';
                echo '<td>' . ($column['Default'] ?? 'NULL') . '</td>';
                echo '</tr>';
            }
            echo '</table>';
            echo '</div>';

            // 2. STATISTIQUES DONNÉES
            echo '<div class="section">';
            echo '<h2>📊 Statistiques des Données</h2>';
            
            $query = "SELECT COUNT(*) as total FROM medias";
            $count = db_select_one($query);
            echo '<p><strong>Total médias :</strong> ' . $count['total'] . '</p>';
            
            if ($count['total'] > 0) {
                $query = "SELECT media_type, COUNT(*) as count FROM medias GROUP BY media_type";
                $types = db_select($query);
                
                echo '<h3>Répartition par type :</h3><ul>';
                foreach ($types as $type) {
                    echo '<li>' . $type['media_type'] . ' : <strong>' . $type['count'] . '</strong></li>';
                }
                echo '</ul>';
                
                // Genres les plus utilisés
                $query = "SELECT media_genre, COUNT(*) as count FROM medias GROUP BY media_genre ORDER BY count DESC LIMIT 5";
                $genres = db_select($query);
                
                echo '<h3>Top 5 des genres :</h3><ul>';
                foreach ($genres as $genre) {
                    echo '<li>' . $genre['media_genre'] . ' : <strong>' . $genre['count'] . '</strong></li>';
                }
                echo '</ul>';
            }
            echo '</div>';

            // 3. EXEMPLES DE DONNÉES
            if ($count['total'] > 0) {
                echo '<div class="section">';
                echo '<h2>🔍 Exemples de Données</h2>';
                
                $query = "SELECT * FROM medias LIMIT 5";
                $examples = db_select($query);
                
                echo '<table>';
                echo '<tr><th>ID</th><th>Titre</th><th>Type</th><th>Genre</th><th>Année</th><th>Stock</th></tr>';
                
                foreach ($examples as $example) {
                    echo '<tr>';
                    echo '<td>' . $example['id'] . '</td>';
                    echo '<td>' . $example['title'] . '</td>';
                    echo '<td>' . $example['media_type'] . '</td>';
                    echo '<td>' . $example['media_genre'] . '</td>';
                    echo '<td>' . $example['year'] . '</td>';
                    echo '<td>' . $example['stock'] . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
                echo '</div>';
            }

            // 4. ANALYSE ET RECOMMANDATIONS
            echo '<div class="section">';
            echo '<h2>⚠️ Analyse et Recommandations</h2>';
            
            echo '<h3 class="error">❌ Champs manquants selon le cahier des charges :</h3>';
            echo '<div style="background:#fff3cd; padding:10px; border-radius:4px;">';
            echo '<h4>Pour les LIVRES :</h4>';
            echo '<ul>';
            echo '<li><code>auteur</code> - VARCHAR(100)</li>';
            echo '<li><code>isbn</code> - VARCHAR(13) UNIQUE</li>';
            echo '<li><code>nombre_pages</code> - INT</li>';
            echo '<li><code>resume</code> - TEXT</li>';
            echo '</ul>';
            
            echo '<h4>Pour les FILMS :</h4>';
            echo '<ul>';
            echo '<li><code>realisateur</code> - VARCHAR(100)</li>';
            echo '<li><code>duree_minutes</code> - INT</li>';
            echo '<li><code>synopsis</code> - TEXT</li>';
            echo '<li><code>classification</code> - ENUM(\'Tous publics\', \'-12\', \'-16\', \'-18\')</li>';
            echo '</ul>';
            
            echo '<h4>Pour les JEUX VIDÉO :</h4>';
            echo '<ul>';
            echo '<li><code>editeur</code> - VARCHAR(100)</li>';
            echo '<li><code>plateforme</code> - ENUM(\'PC\', \'PlayStation\', \'Xbox\', \'Nintendo\', \'Mobile\')</li>';
            echo '<li><code>age_minimum</code> - ENUM(\'3\', \'7\', \'12\', \'16\', \'18\')</li>';
            echo '</ul>';
            echo '</div>';
            
            echo '<h3 class="info">💡 Solutions recommandées :</h3>';
            echo '<ol>';
            echo '<li><strong>Approche Table Unique</strong> : Ajouter tous les champs optionnels à la table medias</li>';
            echo '<li><strong>Approche Tables Séparées</strong> : Créer tables books, movies, games avec foreign key</li>';
            echo '<li><strong>Approche Hybride</strong> : Table medias + table media_attributes pour champs dynamiques</li>';
            echo '</ol>';
            echo '</div>';

        } catch (Exception $e) {
            echo '<p class="error">❌ Erreur : ' . $e->getMessage() . '</p>';
        }
        ?>
        
        <div class="section">
            <h2>🚀 Prochaines étapes</h2>
            <p>Une fois cette analyse faite, nous pourrons :</p>
            <ol>
                <li>Choisir l'approche de restructuration</li>
                <li>Créer les scripts de migration SQL</li>
                <li>Modifier les modèles PHP</li>
                <li>Tester la migration</li>
            </ol>
            
            <p><a href="<?= BASE_URL ?>">← Retour à l'accueil</a></p>
        </div>
    </div>
</body>
</html>
