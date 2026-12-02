<div class="container" style="padding: 4rem 0;">
    <div class="reveal" style="max-width: 700px; margin: 0 auto;">
        <h1 style="margin-bottom: 1rem;">Vérificateur de Symptômes</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">
            Sélectionnez vos symptômes pour obtenir une recommandation de spécialité. 
            <strong>Attention:</strong> Ceci n'est pas un diagnostic médical.
        </p>
        
        <?php if ($recommendation): ?>
            <div class="card" style="padding: 2rem; background: #f0fdf4; border-color: #10b981; margin-bottom: 2rem;">
                <h2 style="color: #166534; margin-bottom: 1rem;">Recommandation</h2>
                <p style="font-size: 1.1rem; margin-bottom: 1rem;">
                    Nous vous recommandons de consulter un spécialiste en <strong><?php echo htmlspecialchars($recommendation); ?></strong>.
                </p>
                <a href="<?= e(url('/search?q=' . urlencode($recommendation))) ?>" class="btn btn-primary">
                    Rechercher un médecin
                </a>
            </div>
        <?php endif; ?>
        
        <div class="card" style="padding: 2rem;">
            <form method="post" action="<?= e(url('/dashboard/patient/symptoms')) ?>">
                <?php echo csrfField(); ?>
                <h3 style="margin-bottom: 1.5rem;">Sélectionnez vos symptômes</h3>
                <div style="display: grid; gap: 1rem;">
                    <?php foreach ($symptoms as $symptom): ?>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.75rem; border: 1px solid var(--gray-200); border-radius: var(--radius-sm); transition: all 0.2s;">
                            <input type="checkbox" name="symptoms[]" value="<?php echo $symptom['id']; ?>" style="width: 18px; height: 18px;">
                            <div>
                                <div style="font-weight: 500;"><?php echo htmlspecialchars($symptom['nom'] ?? $symptom['name'] ?? 'Symptôme'); ?></div>
                                <div style="font-size: 0.875rem; color: var(--text-muted);"><?php echo htmlspecialchars($symptom['description'] ?? ''); ?></div>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;">
                    Obtenir une recommandation
                </button>
            </form>
        </div>
    </div>
</div>
