<section class="hero-home">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">🔧 <?= htmlspecialchars($title) ?></h1>
            <p class="hero-subtitle">Correction de la structure de la table users</p>
        </div>
    </div>
</section>

<section class="media-section">
    <div class="container">
        
        <?php if ($error): ?>
            <div class="media-card alert-error">
                <div class="media-content">
                    <h3>❌ Erreur</h3>
                    <p><?= htmlspecialchars($error) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($action === 'check'): ?>
            <div class="media-card">
                <div class="media-content">
                    <h2 class="media-title">📋 Structure actuelle de la table users</h2>
                    <div style="overflow-x: auto;">
                        <table class="diagnostic-table">
                            <thead>
                                <tr>
                                    <th>Champ</th>
                                    <th>Type</th>
                                    <th>Null</th>
                                    <th>Clé</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($structure as $column): ?>
                                <tr class="<?= $column['Field'] === 'name' ? 'highlight' : '' ?>">
                                    <td>
                                        <strong><?= $column['Field'] ?></strong>
                                        <?php if ($column['Field'] === 'name'): ?>
                                            <span style="color: #28a745;">✅</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $column['Type'] ?></td>
                                    <td style="text-align: center;"><?= $column['Null'] == 'YES' ? '✅' : '❌' ?></td>
                                    <td style="text-align: center;"><?= $column['Key'] ?: '-' ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php if (!$has_name_column): ?>
                <div class="media-card alert-warning">
                    <div class="media-content">
                        <h3>❌ Problème détecté !</h3>
                        <p>La colonne <code class="inline-code">name</code> n'existe pas dans votre table <code class="inline-code">users</code>.</p>
                        <p style="color: var(--text-color-secondary);">Votre code essaie d'insérer dans cette colonne, ce qui cause l'erreur PDO.</p>
                    </div>
                </div>

                <div class="media-card">
                    <div class="media-content">
                        <h3 class="media-title">🔧 Solutions disponibles</h3>
                        
                        <div class="info-box alert-info">
                            <h4>Option 1 : Ajouter la colonne name (Recommandé)</h4>
                            <p style="color: var(--text-color);">Cette option garde vos données existantes et ajoute simplement la colonne manquante.</p>
                            <pre class="code-block">ALTER TABLE users ADD COLUMN name VARCHAR(100) NOT NULL DEFAULT '';</pre>
                            <a href="<?= BASE_URL ?>?page=home/fix_users_table&action=add_name_column" 
                               class="btn-pink" 
                               onclick="return confirm('Voulez-vous ajouter la colonne name à la table users ?')">
                               ✅ Ajouter la colonne name
                            </a>
                        </div>
                        
                        <div class="info-box alert-error">
                            <h4>Option 2 : Recréer la table complète</h4>
                            <p style="color: var(--text-color);"><strong>⚠️ ATTENTION :</strong> Cette option supprime toutes vos données utilisateurs existantes !</p>
                            <details>
                                <summary style="cursor: pointer; color: var(--text-color); font-weight: bold;">Voir le script SQL</summary>
                                <pre class="code-block">DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);</pre>
                            </details>
                            <a href="<?= BASE_URL ?>?page=home/fix_users_table&action=recreate_table" 
                               class="btn-danger"
                               onclick="return confirm('ATTENTION : Cette action supprimera TOUTES vos données utilisateurs existantes !\\n\\nÊtes-vous sûr de vouloir continuer ?')">
                               ⚠️ Recréer la table (PERTE DE DONNÉES)
                            </a>
                        </div>
                    </div>
                </div>
                
            <?php else: ?>
                <div class="media-card alert-success">
                    <div class="media-content">
                        <h3>✅ Aucun problème détecté !</h3>
                        <p style="color: var(--text-color);">La colonne <code class="inline-code">name</code> existe bien. Le problème peut venir d'autre part.</p>
                    </div>
                </div>
            <?php endif; ?>

        <?php elseif ($action === 'add_name_column' || $action === 'recreate_table'): ?>
            <div class="media-card">
                <div class="media-content">
                    <h2 class="media-title">
                        <?= $action === 'add_name_column' ? '➕ Ajout de colonne' : '🔄 Recréation de table' ?>
                    </h2>
                    
                    <?php if (isset($success) && $success): ?>
                        <div class="alert-success" style="padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                            <p><strong>✅ Succès :</strong> <span style="color: var(--text-color);"><?= htmlspecialchars($message) ?></span></p>
                        </div>
                        
                        <div class="hero-buttons">
                            <a href="<?= BASE_URL ?>?page=home/fix_users_table&action=check" class="btn-pink">🔍 Vérifier la structure</a>
                            <a href="<?= BASE_URL ?>?page=auth/register" class="btn-pink">📝 Tester l'inscription</a>
                        </div>
                        
                    <?php elseif (isset($success) && !$success): ?>
                        <div class="alert-error" style="padding: 1rem; border-radius: 8px;">
                            <p><strong>❌ Erreur :</strong> <span style="color: var(--text-color);"><?= htmlspecialchars($message) ?></span></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Navigation -->
        <div class="hero-buttons">
            <a href="<?= BASE_URL ?>" class="btn-pink">🏠 Accueil</a>
            <a href="<?= BASE_URL ?>?page=home/check_users" class="btn-pink">👥 Vérifier utilisateurs</a>
            <a href="<?= BASE_URL ?>?page=auth/register" class="btn-pink">📝 Test inscription</a>
            <a href="<?= BASE_URL ?>?page=home/fix_users_table" class="btn-pink">🔧 Correction table</a>
        </div>
    </div>
</section>
