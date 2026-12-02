<div class="container" style="padding: 4rem 0;">
    <div class="reveal" style="max-width: 600px; margin: 0 auto;">
        <div style="margin-bottom: 2rem;">
            <a href="<?= e(url('/rendezvous/' . (int) $rdv['id'])) ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>

        <div class="card" style="padding: 2rem;">
            <h1 style="margin-bottom: 1rem;">Téléverser Résultats d'Analyse</h1>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">
                Patient: <strong><?= e($rdv['prenom'] . ' ' . $rdv['nom']) ?></strong><br>
                Rendez-vous: <?= e(date('d/m/Y', strtotime($rdv['date_rdv']))) ?>
            </p>

            <?php if (!empty($rdv['lab_results_file'])): ?>
                <div style="padding: 1rem; background: #f0fdf4; color: #166534; border-radius: var(--radius-sm); margin-bottom: 1rem;">
                    <strong>Un fichier est déjà joint.</strong>
                    <a href="<?= e(url('/lab-results/' . (int) $rdv['id'] . '/download')) ?>" target="_blank" rel="noopener">Voir</a>
                    <p style="margin-top: 0.5rem; font-size: 0.875rem;">Vous pouvez téléverser un nouveau fichier pour le remplacer.</p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('/dashboard/medecin/rendezvous/' . (int) $rdv['id'] . '/lab-results')) ?>" enctype="multipart/form-data">
                <?= csrfField() ?>
                <div class="input-group">
                    <label class="input-label">Fichier (PDF, JPEG ou PNG - max 5 Mo)</label>
                    <input type="file" name="lab_results" class="input-field" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Téléverser</button>
            </form>
        </div>
    </div>
</div>
