<?php /* Forum : Poser une question (patients). Rendered by ForumController. */ ?>
<div class="container" style="padding: 4rem 0;">
    <div class="reveal" style="max-width: 600px; margin: 0 auto;">
        <div style="margin-bottom: 2rem;">
            <a href="<?= e(url('/forum')) ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Retour au forum</a>
        </div>
        
        <div class="card" style="padding: 2rem;">
            <h1 style="margin-bottom: 1.5rem;">Poser une question</h1>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">
                Votre question sera visible publiquement (anonymisée). Les médecins de la plateforme pourront y répondre.
            </p>
            
            <?php if ($error): ?>
                <div style="padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: var(--radius-sm); margin-bottom: 1rem;"><?= e($error) ?></div>
            <?php endif; ?>
            <form action="<?= e(url('/forum/ask')) ?>" method="post">
                <?= csrfField() ?>
                <div class="input-group">
                    <label class="input-label">Titre de la question</label>
                    <input type="text" name="title" class="input-field" placeholder="Ex: Douleurs au dos persistantes" required>
                </div>
                
                <div class="input-group">
                    <label class="input-label">Spécialité concernée</label>
                    <select name="specialty" class="input-field">
                        <option value="">Général</option>
                        <?php foreach ($specialties as $spec): ?>
                            <option value="<?php echo htmlspecialchars($spec); ?>"><?php echo htmlspecialchars($spec); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="input-group">
                    <label class="input-label">Détails</label>
                    <textarea name="content" class="input-field" rows="6" placeholder="Décrivez vos symptômes ou votre interrogation..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Publier la question</button>
            </form>
        </div>
    </div>
</div>
