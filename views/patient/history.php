<?php
/**
 * Patient History View
 */
?>
<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Historique Médical</h1>
                <p style="color: var(--text-muted);">Retrouvez l'historique complet de vos rendez-vous et consultations.</p>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button class="btn btn-outline" onclick="window.print()">
                    <i class="fas fa-print" style="margin-right: 0.5rem;"></i> Imprimer
                </button>
                <a href="<?= e(basePath()) ?>/dashboard/patient" class="btn btn-primary">
                    <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour
                </a>
            </div>
        </div>

        <?php if (empty($appointments)): ?>
            <div class="card" style="text-align: center; padding: 4rem;">
                <div style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;">
                    <i class="fas fa-history"></i>
                </div>
                <h3>Aucun historique disponible</h3>
                <p style="color: var(--text-muted);">Vous n'avez pas encore de rendez-vous passés.</p>
                <a href="<?= e(basePath()) ?>/rendezvous/new" class="btn btn-outline" style="margin-top: 1rem;">Prendre un rendez-vous</a>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Médecin</th>
                                <th>Spécialité</th>
                                <th>Motif</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $rdv): ?>
                                <tr>
                                    <td style="font-weight: 500;">
                                        <?php echo date('d/m/Y', strtotime($rdv['date_rdv'])); ?>
                                        <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo date('H:i', strtotime($rdv['heure_rdv'])); ?></div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <div style="width: 32px; height: 32px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; color: var(--text-muted); font-size: 0.8rem;">
                                                <?php echo strtoupper(substr($rdv['prenom'], 0, 1) . substr($rdv['nom'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                Dr. <?php echo htmlspecialchars($rdv['prenom'] . ' ' . $rdv['nom']); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-gray"><?php echo htmlspecialchars($rdv['specialite']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($rdv['motif']); ?></td>
                                    <td>
                                        <?php 
                                        $statusClass = 'badge-gray';
                                        $statusLabel = ucfirst($rdv['statut']);
                                        
                                        if ($rdv['statut'] === 'confirme') {
                                            $statusClass = 'badge-success';
                                            $statusLabel = 'Terminé'; // Assume past confirmed are done
                                        } elseif ($rdv['statut'] === 'annule') {
                                            $statusClass = 'badge-danger';
                                            $statusLabel = 'Annulé';
                                        }
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                    </td>
                                    <td>
                                        <a href="<?= e(url('/rendezvous/' . (int) $rdv['id'])) ?>" class="btn btn-sm btn-ghost">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
