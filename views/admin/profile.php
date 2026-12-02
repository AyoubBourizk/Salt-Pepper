<div class="container" style="padding: 3rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Mon Profil</h1>
                <p style="color: var(--text-muted);">Gérez vos informations personnelles et votre sécurité.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/admin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <?php if (isset($_SESSION['flash_message'])): ?>
            <div style="background: <?php echo $_SESSION['flash_message']['type'] === 'success' ? '#f0fdf4' : '#fef2f2'; ?>; color: <?php echo $_SESSION['flash_message']['type'] === 'success' ? '#166534' : '#991b1b'; ?>; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                <?php echo htmlspecialchars($_SESSION['flash_message']['message']); ?>
            </div>
            <?php unset($_SESSION['flash_message']); ?>
        <?php endif; ?>

        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <form action="<?= e(basePath()) ?>/dashboard/admin/profile" method="post">
                <?php echo csrfField(); ?>
                
                <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Informations Personnelles</h2>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Nom</label>
                        <input type="text" name="nom" class="input-field" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Prénom</label>
                        <input type="text" name="prenom" class="input-field" value="<?php echo htmlspecialchars($user['prenom']); ?>" required>
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Email</label>
                    <input type="email" name="email" class="input-field" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div style="border-top: 1px solid var(--gray-200); padding-top: 2rem; margin-top: 2rem;">
                    <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Sécurité</h2>
                    
                    <div class="input-group">
                        <label class="input-label">Mot de passe actuel (requis pour changer de mot de passe)</label>
                        <input type="password" name="current_password" class="input-field" autocomplete="current-password">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                        <input type="password" name="password" class="input-field" placeholder="••••••••">
                    </div>
                    
                    <div style="margin-bottom: 2rem;">
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="password_confirm" class="input-field" placeholder="••••••••">
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
