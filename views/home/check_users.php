<section class="hero-home">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">👥 <?= htmlspecialchars($title) ?></h1>
            <p class="hero-subtitle">Vérification de la base de données utilisateurs</p>
        </div>
    </div>
</section>

<section class="container" style="margin-top: 2rem;">
    
    <?php if ($error): ?>
        <div class="alert alert-error">
            <p>❌ Erreur : <?= htmlspecialchars($error) ?></p>
        </div>
    <?php else: ?>
        <div class="alert alert-success">
            <p>✅ Connexion à la base de données réussie</p>
        </div>
    <?php endif; ?>

    <?php if (!$table_exists): ?>
        <div class="media-card" style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 1rem;">
            <h3 style="color: #856404;">❌ La table "users" n'existe pas !</h3>
            <details>
                <summary style="cursor: pointer; font-weight: bold; margin-bottom: 1rem;">🔧 Voir le script de création</summary>
                <pre style="background: #f8f9fa; padding: 1rem; border-radius: 4px; overflow-x: auto; font-size: 0.9rem;">CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);</pre>
            </details>
        </div>
    <?php else: ?>
        <div class="alert alert-success">
            <p>✅ Table "users" existe</p>
        </div>
        
        <!-- Structure de la table -->
        <div class="media-card">
            <h2 style="margin-bottom: 1rem;">📋 Structure table users</h2>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 1rem;">
                    <thead>
                        <tr style="background: #007cba; color: white;">
                            <th style="padding: 0.75rem; border: 1px solid #ddd;">Champ</th>
                            <th style="padding: 0.75rem; border: 1px solid #ddd;">Type</th>
                            <th style="padding: 0.75rem; border: 1px solid #ddd;">Null</th>
                            <th style="padding: 0.75rem; border: 1px solid #ddd;">Clé</th>
                            <th style="padding: 0.75rem; border: 1px solid #ddd;">Défaut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($structure as $column): ?>
                        <tr style="background: <?= ($column['Field'] == 'id') ? '#e3f2fd' : 'white' ?>;">
                            <td style="padding: 0.5rem; border: 1px solid #ddd;"><strong><?= $column['Field'] ?></strong></td>
                            <td style="padding: 0.5rem; border: 1px solid #ddd;"><?= $column['Type'] ?></td>
                            <td style="padding: 0.5rem; border: 1px solid #ddd; text-align: center;"><?= $column['Null'] == 'YES' ? '✅' : '❌' ?></td>
                            <td style="padding: 0.5rem; border: 1px solid #ddd; text-align: center;"><?= $column['Key'] ? '🔑 ' . $column['Key'] : '-' ?></td>
                            <td style="padding: 0.5rem; border: 1px solid #ddd;"><?= $column['Default'] ?? 'NULL' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="media-card" style="background: #e8f5e8;">
            <h2 style="margin-bottom: 1rem;">📊 Statistiques</h2>
            <p style="font-size: 1.1rem;"><strong>Nombre total d'utilisateurs :</strong> <span style="color: #28a745; font-size: 1.3rem; font-weight: bold;"><?= $total_users ?></span></p>
        </div>
        
        <?php if ($total_users > 0): ?>
            <!-- Liste des utilisateurs -->
            <div class="media-card">
                <h2 style="margin-bottom: 1rem;">👥 Liste des utilisateurs</h2>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #28a745; color: white;">
                                <th style="padding: 0.75rem; border: 1px solid #ddd;">ID</th>
                                <th style="padding: 0.75rem; border: 1px solid #ddd;">Nom</th>
                                <th style="padding: 0.75rem; border: 1px solid #ddd;">Email</th>
                                <th style="padding: 0.75rem; border: 1px solid #ddd;">Rôle</th>
                                <th style="padding: 0.75rem; border: 1px solid #ddd;">Créé le</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr style="<?= $user['role'] == 'admin' ? 'background: #fff3cd;' : 'background: white;' ?>">
                                <td style="padding: 0.5rem; border: 1px solid #ddd; text-align: center;"><strong><?= $user['id'] ?></strong></td>
                                <td style="padding: 0.5rem; border: 1px solid #ddd;"><?= htmlspecialchars($user['name']) ?></td>
                                <td style="padding: 0.5rem; border: 1px solid #ddd;"><?= htmlspecialchars($user['email']) ?></td>
                                <td style="padding: 0.5rem; border: 1px solid #ddd; text-align: center;">
                                    <?php if (isset($user['role']) && $user['role'] == 'admin'): ?>
                                        <span style="color: #dc3545; font-weight: bold;">👑 Admin</span>
                                    <?php else: ?>
                                        <span style="color: #6c757d;">👤 User</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 0.5rem; border: 1px solid #ddd; text-align: center;"><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="media-card" style="background: #d1ecf1; border-left: 4px solid #17a2b8;">
                <p style="margin: 0; color: #0c5460;">ℹ️ Aucun utilisateur enregistré pour le moment.</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    
    <!-- Test d'inscription -->
    <div class="media-card" style="background: #f8f9fa; border: 2px dashed #6c757d;">
        <h2 style="margin-bottom: 1rem;">🧪 Test d'inscription en direct</h2>
        <ol style="line-height: 1.8; margin-bottom: 1rem;">
            <li><strong>Avant inscription :</strong> Notez le nombre d'utilisateurs ci-dessus : <span style="background: #ffc107; padding: 2px 6px; border-radius: 3px; font-weight: bold;"><?= $total_users ?></span></li>
            <li><strong>Allez sur :</strong> <a href="<?= BASE_URL ?>?page=auth/register" target="_blank" class="btn btn-pink" style="display: inline; padding: 4px 8px; text-decoration: none;">📝 Page d'inscription</a></li>
            <li><strong>Inscrivez-vous</strong> avec un nouvel email (ex: test@example.com)</li>
            <li><strong>Revenez ici</strong> et <a href="<?= BASE_URL ?>?page=home/check_users" style="color: #007cba; text-decoration: underline;">actualisez cette page</a></li>
            <li><strong>Vérifiez</strong> si le nombre a augmenté !</li>
        </ol>
        
        <div style="background: #e7f3ff; padding: 0.75rem; border-radius: 4px; border-left: 3px solid #007cba;">
            <strong>💡 Astuce :</strong> Ouvrez cette page dans un nouvel onglet pour pouvoir comparer avant/après !
        </div>
    </div>

    <!-- Navigation -->
    <div style="text-align: center; margin: 2rem 0;">
        <a href="<?= BASE_URL ?>" class="btn btn-pink" style="margin-right: 1rem;">← Retour à l'accueil</a>
        <a href="<?= BASE_URL ?>?page=auth/register" class="btn btn-pink">📝 Aller à l'inscription</a>
    </div>
</section>
