<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Paramètres</h1>
                <p style="color: var(--text-muted);">Gérez vos préférences et paramètres du compte.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div style="display: grid; gap: 2rem; max-width: 800px;">
            
            <!-- Change Password -->
            <div class="card">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 style="margin: 0;">Changer le Mot de Passe</h3>
                </div>
                <form action="<?= e(basePath()) ?>/dashboard/medecin/change-password" method="post">
                    <?php echo csrfField(); ?>
                    
                    <div class="input-group">
                        <label class="input-label">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="input-field" required>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Nouveau mot de passe</label>
                        <input type="password" name="new_password" class="input-field" required minlength="8">
                        <small style="color: var(--text-muted);">Minimum 8 caractères</small>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="confirm_password" class="input-field" required>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn btn-primary">Mettre à jour le mot de passe</button>
                    </div>
                </form>
            </div>
            
            <!-- Notifications -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem;">Notifications</h3>
                <form action="<?= e(basePath()) ?>/dashboard/medecin/settings/notifications" method="post">
                    <?php echo csrfField(); ?>
                    <div style="display: grid; gap: 1rem;">
                        <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                            <input type="checkbox" name="email_notifications" <?php echo (!empty($medecin['email_notifications'])) ? 'checked' : ''; ?>>
                            <div>
                                <div style="font-weight: 500;">Notifications par email</div>
                                <div style="font-size: 0.875rem; color: var(--text-muted);">Recevoir des alertes pour les nouveaux rendez-vous</div>
                            </div>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                            <input type="checkbox" name="sms_notifications" <?php echo (!empty($medecin['sms_notifications'])) ? 'checked' : ''; ?>>
                            <div>
                                <div style="font-weight: 500;">Notifications SMS</div>
                                <div style="font-size: 0.875rem; color: var(--text-muted);">Recevoir des rappels par SMS</div>
                            </div>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                            <input type="checkbox" name="appointment_reminders" <?php echo (!empty($medecin['appointment_reminders'])) ? 'checked' : ''; ?>>
                            <div>
                                <div style="font-weight: 500;">Rappels de rendez-vous</div>
                                <div style="font-size: 0.875rem; color: var(--text-muted);">Rappels automatiques 24h avant</div>
                            </div>
                        </label>
                    </div>
                    <div style="text-align: right; margin-top: 1.5rem;">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>

            <!-- Privacy & Security -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem;">Confidentialité et Sécurité</h3>
                <div style="display: grid; gap: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--gray-50); border-radius: var(--radius-sm);">
                        <div>
                            <div style="font-weight: 500;">Authentification à deux facteurs</div>
                            <div style="font-size: 0.875rem; color: var(--text-muted);">Sécurisez votre compte</div>
                        </div>
                        <span style="background: var(--gray-200); color: var(--text-muted); padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.875rem;">Bientôt disponible</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--gray-50); border-radius: var(--radius-sm);">
                        <div>
                            <div style="font-weight: 500;">Sessions actives</div>
                            <div style="font-size: 0.875rem; color: var(--text-muted);">Gérer les connexions actives</div>
                        </div>
                        <a href="#" class="btn btn-outline btn-sm">Gérer</a>
                    </div>
                </div>
            </div>

            <!-- Appearance -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem;">Apparence</h3>
                <form action="<?= e(basePath()) ?>/dashboard/medecin/settings/appearance" method="post">
                    <?php echo csrfField(); ?>
                    <div class="input-group">
                        <label class="input-label">Thème</label>
                        <select name="theme" class="input-field">
                            <option value="light" selected>Clair</option>
                            <option value="dark">Sombre</option>
                            <option value="auto">Automatique</option>
                        </select>
                    </div>
                    <div style="text-align: right; margin-top: 1rem;">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>

            <!-- Danger Zone -->
            <div class="card" style="border-color: #ef4444;">
                <h3 style="margin-bottom: 1.5rem; color: #ef4444;">Zone Dangereuse</h3>
                <div style="display: grid; gap: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #fef2f2; border-radius: var(--radius-sm);">
                        <div>
                            <div style="font-weight: 500; color: #991b1b;">Désactiver le compte</div>
                            <div style="font-size: 0.875rem; color: var(--text-muted);">Votre compte sera temporairement inaccessible</div>
                        </div>
                        <button class="btn btn-outline" style="border-color: #ef4444; color: #ef4444;">Désactiver</button>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #fef2f2; border-radius: var(--radius-sm);">
                        <div>
                            <div style="font-weight: 500; color: #991b1b;">Supprimer le compte</div>
                            <div style="font-size: 0.875rem; color: var(--text-muted);">Supprimer définitivement votre compte et vos données</div>
                        </div>
                        <button class="btn btn-outline" style="border-color: #ef4444; color: #ef4444;">Supprimer</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
