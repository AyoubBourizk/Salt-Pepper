<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Nouvelle Ordonnance</h1>
                <p style="color: var(--text-muted);">
                    Pour: <?php echo htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']); ?>
                </p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin/patients" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <form action="<?= e(basePath()) ?>/dashboard/medecin/prescription" method="post">
                <?php echo csrfField(); ?>
                <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                
                <div class="input-group">
                    <label class="input-label">Contenu de l'ordonnance</label>
                    <textarea name="texte" class="input-field" rows="10" required placeholder="Médicaments, posologie, conseils..."></textarea>
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem;">
                        <i class="fas fa-info-circle"></i> Cette ordonnance sera accessible au patient dans son espace personnel.
                    </p>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                    <a href="<?= e(basePath()) ?>/dashboard/medecin/patients" class="btn btn-outline">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane" style="margin-right: 0.5rem;"></i> Créer l'ordonnance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
