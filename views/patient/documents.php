<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <h1 style="margin-bottom: 2rem;">Documents Médicaux</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">
            Vos résultats d'analyses et documents partagés par vos médecins.
        </p>

        <?php if (empty($documents) && empty($labResults)): ?>
            <div class="card" style="padding: 3rem; text-align: center;">
                <i class="fas fa-file-medical-alt" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted);">Aucun document disponible.</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($documents as $doc): ?>
                    <div class="card" style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-file-medical" style="color: var(--accent); font-size: 1.5rem;"></i>
                                <h3 style="font-size: 1.1rem; margin: 0;"><?= e($doc['titre']) ?></h3>
                            </div>
                            <p style="color: var(--text-muted); font-size: 0.875rem; margin-left: 2.25rem;">
                                Ajouté le <?= e(date('d/m/Y', strtotime($doc['created_at']))) ?>
                                <?php if (!empty($doc['medecin_nom'])): ?>
                                    par Dr. <?= e($doc['medecin_prenom'] . ' ' . $doc['medecin_nom']) ?>
                                <?php endif; ?>
                            </p>
                            <?php if (!empty($doc['contenu'])): ?>
                                <p style="font-size: 0.875rem; margin: 0.5rem 0 0 2.25rem;"><?= nl2br(e($doc['contenu'])) ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($doc['file_url'])): ?>
                            <a href="<?= e(url('/documents/' . (int) $doc['id'] . '/download')) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                                <i class="fas fa-download"></i> Télécharger
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($labResults as $rdv): ?>
                    <div class="card" style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-file-pdf" style="color: #ef4444; font-size: 1.5rem;"></i>
                                <h3 style="font-size: 1.1rem; margin: 0;">Résultats d'analyse</h3>
                            </div>
                            <p style="color: var(--text-muted); font-size: 0.875rem; margin-left: 2.25rem;">
                                Rendez-vous du <?= e(date('d/m/Y', strtotime($rdv['date_rdv']))) ?>
                                avec Dr. <?= e($rdv['medecin_prenom'] . ' ' . $rdv['medecin_nom']) ?>
                            </p>
                        </div>
                        <a href="<?= e(url('/lab-results/' . (int) $rdv['id'] . '/download')) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                            <i class="fas fa-download"></i> Télécharger
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
