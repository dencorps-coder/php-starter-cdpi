<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?php echo url('rents'); ?>">Mes emprunts</a> 
            <span class="separator">/</span>
            <span>Test des fonctions</span>
        </div>
        <h1>Test des fonctions de location</h1>
        <p>Page de débogage pour tester toutes les fonctions du modèle rent</p>
    </div>
</div>

<section class="rent-test-section">
    <div class="container">
        <div class="test-results">
            <h2>Résultats des tests</h2>
            
            <?php if (isset($test_results)): ?>
                <!-- Test 1: Emprunts de l'utilisateur -->
                <div class="test-section">
                    <h3>1. Emprunts de l'utilisateur actuel</h3>
                    <div class="test-result">
                        <pre><?php print_r($test_results['user_rents']); ?></pre>
                    </div>
                </div>

                <!-- Test 2: Emprunts en retard -->
                <div class="test-section">
                    <h3>2. L'utilisateur a-t-il des emprunts en retard ?</h3>
                    <div class="test-result">
                        <p><strong>Résultat :</strong> <?php echo $test_results['has_late_rents'] ? 'Oui' : 'Non'; ?></p>
                    </div>
                </div>

                <!-- Test 3: Tous les emprunts avec détails -->
                <div class="test-section">
                    <h3>3. Tous les emprunts avec détails</h3>
                    <div class="test-result">
                        <pre><?php print_r($test_results['all_rents_details']); ?></pre>
                    </div>
                </div>

                <!-- Test 4: Emprunts en retard -->
                <div class="test-section">
                    <h3>4. Emprunts en retard</h3>
                    <div class="test-result">
                        <pre><?php print_r($test_results['late_rents']); ?></pre>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-error">
                    <p>Aucun résultat de test disponible.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Actions de test -->
        <div class="test-actions">
            <h3>Actions de test</h3>
            <div class="test-buttons">
                <a href="<?php echo url('rents/test'); ?>" class="btn btn-primary">
                    <i class="fas fa-refresh"></i> Relancer les tests
                </a>
                <a href="<?php echo url('rents'); ?>" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Retour aux emprunts
                </a>
            </div>
        </div>

        <!-- Informations de débogage -->
        <div class="debug-info">
            <h3>Informations de débogage</h3>
            <div class="debug-grid">
                <div class="debug-item">
                    <label>ID Utilisateur :</label>
                    <span><?php echo current_user_id(); ?></span>
                </div>
                <div class="debug-item">
                    <label>Connecté :</label>
                    <span><?php echo is_logged_in() ? 'Oui' : 'Non'; ?></span>
                </div>
                <div class="debug-item">
                    <label>Session ID :</label>
                    <span><?php echo session_id(); ?></span>
                </div>
                <div class="debug-item">
                    <label>Timestamp :</label>
                    <span><?php echo date('Y-m-d H:i:s'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>
