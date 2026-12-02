<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Gestion des Utilisateurs</h1>
                <p style="color: var(--text-muted);">Administrez les comptes utilisateurs et gérez les accès administratifs.</p>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <?php if (($_SESSION['admin_type'] ?? '') === 'primary'): ?>
                    <button onclick="document.getElementById('createAdminModal').style.display='flex'" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Créer un Admin
                    </button>
                <?php endif; ?>
                <a href="<?= e(basePath()) ?>/dashboard/admin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
            </div>
        </div>

        <!-- Create Admin Modal -->
        <div id="createAdminModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
            <div class="card" style="width: 100%; max-width: 500px; padding: 2rem; position: relative;">
                <button onclick="this.closest('#createAdminModal').style.display='none'" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">&times;</button>
                <h2 style="margin-bottom: 1.5rem;">Créer un Administrateur Secondaire</h2>
                <form action="<?= e(basePath()) ?>/dashboard/admin/create" method="post">
                    <?php echo csrfField(); ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Nom</label>
                            <input type="text" name="nom" class="input-field" required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Prénom</label>
                            <input type="text" name="prenom" class="input-field" required>
                        </div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Email</label>
                        <input type="email" name="email" class="input-field" required>
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Mot de passe</label>
                        <input type="password" name="password" class="input-field" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Créer le compte</button>
                </form>
            </div>
        </div>


        <!-- Pending Approvals Section -->
        <?php 
        $pendingUsers = array_filter($users, function($u) { return $u['statut'] === 'en_attente' && $u['role'] === 'medecin'; });
        if (!empty($pendingUsers)): 
        ?>
        <div class="card" style="margin-bottom: 2rem; border-left: 4px solid #f59e0b;">
            <div style="padding: 1.5rem; background: #fffbeb; border-bottom: 1px solid #fecaca; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-user-clock" style="color: #b45309; font-size: 1.25rem;"></i>
                <h3 style="color: #92400e; margin: 0; font-size: 1.1rem;">Inscriptions Médecin en Attente</h3>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Médecin</th>
                            <th>Email</th>
                            <th>Date Demande</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingUsers as $pUser): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($pUser['nom'] . ' ' . $pUser['prenom']); ?></div>
                                <span class="badge" style="background: var(--primary-100); color: var(--primary-700);">Médecin</span>
                            </td>
                            <td><?php echo htmlspecialchars($pUser['email']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($pUser['date_creation'])); ?></td>
                            <td style="text-align: right;">
                                <form action="<?= e(basePath()) ?>/dashboard/admin/users/toggle" method="post" onsubmit="return confirm('Valider et activer ce compte médecin ?');" style="display: inline;">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="id" value="<?php echo $pUser['id']; ?>">
                                    <input type="hidden" name="status" value="actif">
                                    <button type="submit" class="btn btn-sm btn-primary" style="background: #10b981; border-color: #10b981;">
                                        <i class="fas fa-check"></i> Valider
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Users Table -->
        <div class="card" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--gray-100); text-align: left;">
                        <th style="padding: 1rem;">Utilisateur</th>
                        <th style="padding: 1rem;">Rôle</th>
                        <th style="padding: 1rem;">Date d'inscription</th>
                        <th style="padding: 1rem;">Statut</th>
                        <th style="padding: 1rem;">Paiements / Sécurité</th>
                        <th style="padding: 1rem; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr style="border-bottom: 1px solid var(--gray-100);">
                            <td style="padding: 1rem;">
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></div>
                                <div style="font-size: 0.875rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.5rem;">
                                    <i class="fas fa-envelope" style="font-size: 0.75rem;"></i> <?php echo htmlspecialchars($user['email']); ?>
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                <span style="
                                    padding: 0.25rem 0.75rem; 
                                    border-radius: 999px; 
                                    font-size: 0.75rem; 
                                    font-weight: 600;
                                    background: <?php echo $user['role'] === 'medecin' ? 'var(--primary-100)' : ($user['role'] === 'admin' ? '#f3e8ff' : 'var(--gray-100)'); ?>;
                                    color: <?php echo $user['role'] === 'medecin' ? 'var(--primary-700)' : ($user['role'] === 'admin' ? '#7e22ce' : 'var(--gray-700)'); ?>;
                                ">
                                    <?php echo ucfirst($user['role']); ?>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <small style="opacity: 0.8; margin-left: 0.25rem;">(<?php echo ($user['admin_type'] ?? 'secondary') === 'primary' ? 'P' : 'S'; ?>)</small>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; color: var(--text-muted); font-size: 0.875rem;">
                                <?php echo date('d/m/Y', strtotime($user['date_creation'])); ?>
                            </td>
                            <td style="padding: 1rem;">
                                <span style="
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 0.375rem;
                                    padding: 0.25rem 0.625rem;
                                    border-radius: 999px;
                                    font-size: 0.75rem;
                                    font-weight: 500;
                                    <?php if ($user['statut'] === 'actif'): ?>
                                        background: #dcfce7; color: #166534;
                                    <?php else: ?>
                                        background: #fee2e2; color: #991b1b;
                                    <?php endif; ?>
                                ">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: currentColor;"></span>
                                    <?php echo ucfirst($user['statut']); ?>
                                </span>
                            </td>
                            <td style="padding: 1rem;">
                                <?php if ($user['role'] === 'patient'): ?>
                                    <div style="font-size: 0.85rem;">
                                        <div style="font-weight: 600; color: #22c55e;">Payé: <?php echo number_format($user['total_paid'] ?? 0, 2); ?> dh</div>
                                        <?php if (($user['unpaid_bills'] ?? 0) > 0): ?>
                                            <div style="color: #ef4444; margin-top: 0.25rem;">
                                                <i class="fas fa-exclamation-triangle"></i> <?php echo $user['unpaid_bills']; ?> impayé(s)
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div style="font-size: 0.85rem; color: #22c55e;">
                                        <i class="fas fa-shield-alt"></i> Mot de passe sécurisé
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 1rem; text-align: right;">
                                <?php if ($user['role'] !== 'admin' || (($_SESSION['admin_type'] ?? 'secondary') === 'primary' && ($user['admin_type'] ?? 'secondary') !== 'primary')): ?>
                                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                        <form action="<?= e(basePath()) ?>/dashboard/admin/users/toggle" method="post" onsubmit="return confirm('Alterner le statut ?');">
                                            <?php echo csrfField(); ?>
                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                            <input type="hidden" name="status" value="<?php echo $user['statut'] === 'actif' ? 'banni' : 'actif'; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline" title="<?php echo $user['statut'] === 'actif' ? 'Désactiver' : 'Activer'; ?>">
                                                <i class="fas <?php echo $user['statut'] === 'actif' ? 'fa-user-slash' : 'fa-user-check'; ?>"></i>
                                            </button>
                                        </form>
                                        <form action="<?= e(basePath()) ?>/dashboard/admin/users/delete" method="post" onsubmit="return confirm('Supprimer définitivement ?');">
                                            <?php echo csrfField(); ?>
                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline" style="color: #ef4444; border-color: #ef4444;" title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 2rem;">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="<?= e(url('/dashboard/admin/users?page=' . (int) $i . '&search=' . urlencode($search))) ?>" 
                       class="btn <?php echo $i === $currentPage ? 'btn-primary' : 'btn-outline'; ?>"
                       style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
