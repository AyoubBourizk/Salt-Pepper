<?php
/**
 * Patient Settings View
 */
?>
<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Paramètres</h1>
                <p style="color: var(--text-muted);">Gérez vos préférences de sécurité et de confidentialité.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/patient" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Tableau de bord</a>
        </div>

        <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?php echo $flash['type'] === 'success' ? 'success' : 'danger'; ?>" style="margin-bottom: 2rem;">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start;">
            
            <!-- Security / Password -->
            <div class="card">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h2 style="font-size: 1.25rem; margin: 0;">Sécurité</h2>
                </div>
                
                <form action="<?= e(basePath()) ?>/dashboard/patient/change-password" method="post">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="redirect_to" value="/dashboard/patient/settings">
                    
                    <div class="input-group">
                        <label class="input-label">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="input-field" required>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Nouveau mot de passe</label>
                        <input type="password" name="new_password" class="input-field" required>
                        <small style="color: var(--text-muted);">Minimum 8 caractères</small>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="confirm_password" class="input-field" required>
                    </div>
                    
                    <div style="text-align: right; margin-top: 1rem;">
                        <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                    </div>
                </form>
            </div>

            <!-- Notifications / Consents -->
            <div class="card">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h2 style="font-size: 1.25rem; margin: 0;">Notifications & Confidentialité</h2>
                </div>

                <form action="<?= e(basePath()) ?>/dashboard/patient/consents" method="post">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="redirect_to" value="/dashboard/patient/settings">

                    <div style="display: grid; gap: 1rem; margin-bottom: 2rem;">
                        <label style="display: flex; align-items: flex-start; gap: 1rem; cursor: pointer;">
                            <input type="checkbox" name="email_notifications" style="margin-top: 4px;" <?php echo !empty($consents['email_notifications']) ? 'checked' : ''; ?>>
                            <div>
                                <div style="font-weight: 500;">Notifications par Email</div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);">Recevez des rappels de rendez-vous et des messages de votre médecin.</div>
                            </div>
                        </label>
                        
                        <label style="display: flex; align-items: flex-start; gap: 1rem; cursor: pointer;">
                            <input type="checkbox" name="sms_notifications" style="margin-top: 4px;" <?php echo !empty($consents['sms_notifications']) ? 'checked' : ''; ?>>
                            <div>
                                <div style="font-weight: 500;">Notifications SMS</div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);">Recevez des alertes urgentes par SMS.</div>
                            </div>
                        </label>

                        <div style="height: 1px; background: var(--gray-100); margin: 0.5rem 0;"></div>

                        <label style="display: flex; align-items: flex-start; gap: 1rem; cursor: pointer;">
                            <input type="checkbox" name="data_sharing" style="margin-top: 4px;" <?php echo !empty($consents['data_sharing']) ? 'checked' : ''; ?>>
                            <div>
                                <div style="font-weight: 500;">Partage de données anonymes</div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);">Autoriser l'utilisation de données anonymisées pour l'amélioration du service.</div>
                            </div>
                        </label>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn btn-primary">Enregistrer les préférences</button>
                    </div>
                </form>
            <!-- Two-Factor Authentication (New) -->
            <div class="card">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h2 style="font-size: 1.25rem; margin: 0;">Double Authentification</h2>
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                    Protégez votre compte avec une couche de sécurité supplémentaire.
                </p>
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-weight: 500;">Statut 2FA</span>
                    <label class="switch">
                        <input type="checkbox" disabled>
                        <span class="slider round" style="cursor: not-allowed; opacity: 0.6;"></span>
                    </label>
                </div>
                <small style="display: block; margin-top: 0.5rem; color: var(--text-muted);">Disponible prochainement.</small>
            </div>

            <!-- Appearance (New) -->
            <div class="card">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h2 style="font-size: 1.25rem; margin: 0;">Apparence</h2>
                </div>
                <div class="input-group">
                    <label class="input-label">Thème</label>
                    <select class="input-field" disabled>
                        <option>Clair (Défaut)</option>
                        <option>Sombre</option>
                        <option>Système</option>
                    </select>
                </div>
            </div>

             <!-- Danger Zone (New) -->
             <div class="card" style="border: 1px solid #fee2e2;">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: #fee2e2; color: #dc2626; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h2 style="font-size: 1.25rem; margin: 0; color: #dc2626;">Zone de Danger</h2>
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                    Une fois votre compte supprimé, il n'y a pas de retour en arrière.
                </p>
                <button type="button" class="btn btn-outline" style="width: 100%; border-color: #dc2626; color: #dc2626;" onclick="alert('Veuillez contacter le support pour supprimer votre compte médical.');">
                    Supprimer mon compte
                </button>
            </div>

            </div> <!-- Closing Grid -->

        </div>
    </div>
</div>
