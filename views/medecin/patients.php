<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Mes Patients</h1>
                <p style="color: var(--text-muted);">Gérez les dossiers médicaux et prescriptions de vos patients.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <?php if (empty($patients)): ?>
            <div class="card" style="text-align: center; padding: 4rem 2rem;">
                <div style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Aucun patient</h3>
                <p style="color: var(--text-muted);">Vous n'avez pas encore de patients enregistrés.</p>
            </div>
        <?php else: ?>
            <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                <?php foreach ($patients as $p): ?>
                    <div class="card hover-card" style="display: flex; flex-direction: column;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            <div style="width: 50px; height: 50px; background: var(--primary-100); color: var(--primary-600); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                                <?php echo strtoupper(substr($p['prenom'], 0, 1) . substr($p['nom'], 0, 1)); ?>
                            </div>
                            <div>
                                <h3 style="font-size: 1.125rem; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($p['prenom'] . ' ' . $p['nom']); ?></h3>
                                <div style="font-size: 0.875rem; color: var(--text-muted);">
                                    <?php echo $p['sexe'] === 'F' ? 'Femme' : 'Homme'; ?> • 
                                    <?php 
                                        $age = 'N/A';
                                        if (!empty($p['date_naissance'])) {
                                            $dob = new DateTime($p['date_naissance']);
                                            $now = new DateTime();
                                            $age = $now->diff($dob)->y . ' ans';
                                        }
                                        echo $age;
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 1.5rem; font-size: 0.875rem;">
                            <div style="margin-bottom: 0.5rem;"><i class="fas fa-envelope" style="width: 20px; color: var(--text-muted);"></i> <?php echo htmlspecialchars($p['email']); ?></div>
                            <div style="margin-bottom: 0.5rem;"><i class="fas fa-phone" style="width: 20px; color: var(--text-muted);"></i> <?php echo htmlspecialchars($p['telephone'] ?? 'N/A'); ?></div>
                            <div><i class="fas fa-calendar-check" style="width: 20px; color: var(--text-muted);"></i> Dernier RDV: <?php echo $p['dernier_rdv'] ? date('d/m/Y', strtotime($p['dernier_rdv'])) : 'Aucun'; ?></div>
                        </div>

                        <div style="margin-top: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                            <a href="<?= e(basePath()) ?>/dashboard/medecin/patient/<?php echo $p['id']; ?>/prescription" class="btn btn-sm btn-outline" style="justify-content: center;">
                                <i class="fas fa-file-prescription" style="margin-right: 0.5rem;"></i> Ordonnance
                            </a>
                            <a href="<?= e(basePath()) ?>/dashboard/medecin/patient/<?php echo $p['id']; ?>/document/upload" class="btn btn-sm btn-outline" style="justify-content: center;">
                                <i class="fas fa-file-upload" style="margin-right: 0.5rem;"></i> Document
                            </a>
                            <a href="<?= e(basePath()) ?>/dashboard/medecin/patient/<?php echo $p['id']; ?>/followup" class="btn btn-sm btn-primary" style="grid-column: span 2; justify-content: center;">
                                <i class="fas fa-calendar-plus" style="margin-right: 0.5rem;"></i> Planifier Suivi
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
