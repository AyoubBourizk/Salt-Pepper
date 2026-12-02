<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Historique des Consultations</h1>
                <p style="color: var(--text-muted);">Retrouvez l'historique de vos rendez-vous passés.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div class="card">
            <?php if (empty($history)): ?>
                <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                    <i class="fas fa-history" style="font-size: 3rem; margin-bottom: 1rem; color: var(--gray-300);"></i>
                    <p>Aucune consultation passée trouvée.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Date & Heure</th>
                                <th>Motif</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $rdv): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <?php if (!empty($rdv['avatar_url'])): ?>
                                                <img src="<?= e(asset($rdv['avatar_url'])) ?>" alt="Avatar" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                                            <?php else: ?>
                                                <div style="width: 32px; height: 32px; background: var(--accent); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 600;">
                                                    <?php echo strtoupper(substr($rdv['prenom'], 0, 1) . substr($rdv['nom'], 0, 1)); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div style="font-weight: 500;"><?php echo htmlspecialchars($rdv['prenom'] . ' ' . $rdv['nom']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?php echo date('d/m/Y', strtotime($rdv['date_rdv'])); ?></div>
                                        <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo date('H:i', strtotime($rdv['heure_rdv'])); ?></div>
                                    </td>
                                    <td><?php echo htmlspecialchars($rdv['motif'] ?? 'Consultation'); ?></td>
                                    <td>
                                        <?php 
                                        $statusClass = 'status-pending';
                                        $statusText = $rdv['statut'];
                                        
                                        switch($rdv['statut']) {
                                            case 'termine': $statusClass = 'status-success'; $statusText = 'Terminé'; break;
                                            case 'annule': $statusClass = 'status-danger'; $statusText = 'Annulé'; break;
                                            case 'confirme': $statusClass = 'status-success'; $statusText = 'Confirmé'; break;
                                        }
                                        ?>
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo ucfirst($statusText); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= e(url('/dashboard/medecin/patient/' . (int) $rdv['patient_id'] . '/documents')) ?>" class="btn btn-outline btn-sm">
                                            Dossier
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
