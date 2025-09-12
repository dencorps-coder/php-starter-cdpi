<div class="page-header">
    <div class="container">
        <h1><?php e($title); ?></h1>
        <p class="subtitle">Gestion des utilisateurs (membres)</p>
    </div>
</div>

<section class="content">
    <div class="container">

        <?php if (!empty($users)): ?>
            <div class="table-container">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Emprunts en cours</th>
                            <th>Retards</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php e($user['id']); ?></td>
                                <td><?php e($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                <td><?php e($user['email']); ?></td>
                                <td><?php e($user['current_rents']); ?></td>
                                <td>
                                    <?php if ($user['late_rents'] > 0): ?>
                                        <span class="badge badge-danger"><?php e($user['late_rents']); ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-success">0</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Aucun utilisateur trouvé</h3>
                <p>Les membres inscrits apparaîtront ici.</p>
            </div>
        <?php endif; ?>

    </div>
</section>