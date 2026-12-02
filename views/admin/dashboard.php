<?php
if (!isset($stats)) {
    redirect('/dashboard/admin');
    exit();
}
?>
<div class="container" style="padding: 3rem 0;">
    <!-- Header with System Status -->
    <div class="reveal" style="display: flex; justify-content: space-between; align-items: end; margin-bottom: 2.5rem;">
        <div>
            <h1 style="font-size: 2rem; margin-bottom: 0.5rem;"><i class="fas fa-tower-control" style="margin-right: 0.75rem;"></i>Centre de Contrôle</h1>
            <p style="color: var(--text-muted);">Administration système et supervision financière.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <div class="status-indicator active" style="padding: 0.5rem 1rem; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; color: #059669; font-size: 0.875rem; font-weight: 500;">
                <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> Système Opérationnel
            </div>
            <div style="padding: 0.5rem 1rem; background: #fefce8; border: 1px solid #fde047; border-radius: 8px; color: #854d0e; font-size: 0.875rem; font-weight: 500;">
                <i class="fas fa-database" style="margin-right: 0.5rem;"></i> DB: <?php echo $stats['db_size'] ?? 'OK'; ?>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="reveal delay-1" style="display: grid; grid-template-columns: repeat(12, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
        
        <!-- Key Metrics Cards -->
        <div class="card" style="grid-column: span 3; padding: 1.5rem; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-muted); font-size: 0.875rem; font-weight: 600; text-transform: uppercase;">Utilisateurs</div>
            <div style="font-size: 2.5rem; font-weight: 700; margin: 0.5rem 0;"><?php echo $stats['patients'] + $stats['medecins']; ?></div>
            <div style="font-size: 0.875rem; color: var(--text-muted);">
                <i class="fas fa-user-injured"></i> <?php echo $stats['patients']; ?> Patients &bull; 
                <i class="fas fa-user-md"></i> <?php echo $stats['medecins']; ?> Médecins
            </div>
        </div>

        <div class="card" style="grid-column: span 3; padding: 1.5rem; border-left: 4px solid #10b981;">
            <div style="color: var(--text-muted); font-size: 0.875rem; font-weight: 600; text-transform: uppercase;">Revenus (Confirmés)</div>
            <div style="font-size: 2.5rem; font-weight: 700; margin: 0.5rem 0; color: #059669;"><?php echo number_format($finance['revenue'], 2, ',', ' '); ?> <span style="font-size: 1rem;">DH</span></div>
            <div style="font-size: 0.875rem; color: var(--text-muted);">
                + <?php echo number_format($finance['pending'], 2, ',', ' '); ?> DH en attente
            </div>
        </div>

        <div class="card" style="grid-column: span 3; padding: 1.5rem; border-left: 4px solid #f59e0b;">
            <div style="color: var(--text-muted); font-size: 0.875rem; font-weight: 600; text-transform: uppercase;">Activité RDV</div>
            <div style="font-size: 2.5rem; font-weight: 700; margin: 0.5rem 0;"><?php echo $stats['rendezvous']; ?></div>
            <div style="font-size: 0.875rem; color: #d97706;">
                <?php echo $stats['pending']; ?> en attente de confirmation
            </div>
        </div>


    </div>

    <!-- Charts & Tables Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
        
        <!-- Recent Appointments (Scrollable Table) -->
        <div class="card reveal delay-2" style="display: flex; flex-direction: column; overflow: hidden;">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--gray-100); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Flux des Rendez-vous</h3>
                <span class="badge" style="background: #eff6ff; color: #1d4ed8; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600;">Temps réel</span>
            </div>
            <div style="flex: 1; overflow-y: auto; max-height: 400px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                    <thead style="position: sticky; top: 0; background: var(--white); box-shadow: 0 1px 0 var(--gray-100);">
                        <tr style="text-align: left; color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem;">
                            <th style="padding: 0.75rem 1.5rem;">Date / Heure</th>
                            <th style="padding: 0.75rem 1.5rem;">Patient</th>
                            <th style="padding: 0.75rem 1.5rem;">Médecin</th>
                            <th style="padding: 0.75rem 1.5rem;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentAppointments)): ?>
                            <tr><td colspan="4" style="padding: 2rem; text-align: center; color: var(--text-muted);">Aucun rendez-vous récent.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentAppointments as $rdv): ?>
                                <tr style="border-bottom: 1px solid var(--gray-50);">
                                    <td style="padding: 0.75rem 1.5rem;">
                                        <div style="font-weight: 600;"><?php echo date('d/m/Y', strtotime($rdv['date_rdv'])); ?></div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo e($rdv['heure_rdv']); ?></div>
                                    </td>
                                    <td style="padding: 0.75rem 1.5rem;"><?php echo htmlspecialchars($rdv['patient_prenom'] . ' ' . $rdv['patient_nom']); ?></td>
                                    <td style="padding: 0.75rem 1.5rem;">Dr. <?php echo htmlspecialchars($rdv['medecin_nom']); ?></td>
                                    <td style="padding: 0.75rem 1.5rem;">
                                        <span style="padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.7rem; font-weight: 600; 
                                            background: <?php echo $rdv['statut'] === 'confirme' ? '#dcfce7' : ($rdv['statut'] === 'en_attente' ? '#fefce8' : '#fee2e2'); ?>;
                                            color: <?php echo $rdv['statut'] === 'confirme' ? '#166534' : ($rdv['statut'] === 'en_attente' ? '#854d0e' : '#991b1b'); ?>;">
                                            <?php echo ucfirst($rdv['statut']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div style="padding: 1rem; border-top: 1px solid var(--gray-100); text-align: center;">
                 <a href="<?= e(basePath()) ?>/dashboard/admin/export/csv" style="font-size: 0.875rem; font-weight: 500;"><i class="fas fa-download" style="margin-right:0.4rem;"></i>Exporter l'historique</a>
            </div>
        </div>

        <!-- Recent Logs / System Health (Scrollable) -->
        <div class="card reveal delay-2" style="display: flex; flex-direction: column; overflow: hidden;">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--gray-100);">
                <h3 style="margin: 0;">Logs Système Récents</h3>
            </div>
            <div style="flex: 1; overflow-y: auto; max-height: 400px; padding: 0; background: #fafafa;">
                <?php if (empty($logs)): ?>
                    <div style="padding: 1.5rem; text-align: center; color: var(--text-muted);">Aucun log critique.</div>
                <?php else: ?>
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.75rem;">
                        <?php foreach ($logs as $log): ?>
                            <?php if (is_string($log)): ?>
                                <tr><td style="padding: 0.5rem; color: red;"><?php echo htmlspecialchars($log); ?></td></tr>
                            <?php else: ?>
                            <tr style="border-bottom: 1px solid var(--gray-50);">
                                <td style="padding: 0.5rem 1rem; color: var(--text-muted); white-space: nowrap;">
                                    <?php echo date('d/m H:i', strtotime($log['created_at'])); ?>
                                </td>
                                <td style="padding: 0.5rem 1rem; font-weight: 600;">
                                    <?php echo htmlspecialchars($log['event_type']); ?>
                                </td>
                                <td style="padding: 0.5rem 1rem;">
                                    <?php echo htmlspecialchars($log['email'] ?? 'System'); ?>
                                </td>
                                <td style="padding: 0.5rem 1rem; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($log['ip'] ?? '-'); ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
            <div style="padding: 1rem; border-top: 1px solid var(--gray-100); text-align: center;">
                <a href="<?= e(basePath()) ?>/dashboard/admin/settings?tab=logs" style="font-size: 0.875rem; font-weight: 500;">Détails complets</a>
            </div>
        </div>
    </div>
    
    <!-- Management Quick Access -->
    <div class="reveal delay-3">
        <h2 style="font-size: 1.25rem; margin-bottom: 1rem;">Gestion Rapide</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem;">
             <a href="<?= e(basePath()) ?>/dashboard/admin/users" class="card hover-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit;">
                <div style="width: 40px; height: 40px; background: #dcfce7; color: #15803d; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-user-cog"></i></div>
                <div>
                    <div style="font-weight: 600;">Gestion Utilisateurs</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Administrateurs et accès</div>
                </div>
            </a>

             <a href="<?= e(basePath()) ?>/dashboard/admin/users?role=medecin" class="card hover-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit;">
                <div style="width: 40px; height: 40px; background: #dbeafe; color: #2563eb; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-user-md"></i></div>
                <div>
                    <div style="font-weight: 600;">Valider Médecins</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Gérer les inscriptions</div>
                </div>
            </a>
            
            <a href="<?= e(basePath()) ?>/dashboard/admin/users?role=patient" class="card hover-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit;">
                <div style="width: 40px; height: 40px; background: #f3e8ff; color: #9333ea; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-users"></i></div>
                <div>
                    <div style="font-weight: 600;">Comptes Patients</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Support technique</div>
                </div>
            </a>

            <a href="<?= e(basePath()) ?>/dashboard/admin/forum_moderation" class="card hover-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit;">
                <div style="width: 40px; height: 40px; background: #fee2e2; color: #dc2626; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-bug"></i></div>
                <div>
                    <div style="font-weight: 600;">Modération</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Forum et commentaires</div>
                </div>
            </a>

            <a href="<?= e(basePath()) ?>/dashboard/admin/settings" class="card hover-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit;">
                <div style="width: 40px; height: 40px; background: #e5e7eb; color: #374151; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-cogs"></i></div>
                <div>
                    <div style="font-weight: 600;">Paramètres Globaux</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Configuration plateforme</div>
                </div>
            </a>
        </div>
    </div>
</div>
