<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Mon Profil</h1>
                <p style="color: var(--text-muted);">Gérez vos informations personnelles et médicales.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/patient" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour au tableau de bord</a>
        </div>

        <?php if (isset($message) && $message): ?>
            <div style="background: <?php echo $success ? '#f0fdf4' : '#fef2f2'; ?>; color: <?php echo $success ? '#166534' : '#991b1b'; ?>; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem; align-items: start;">
            
            <!-- Left Column: Avatar & Actions -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div class="card" style="text-align: center; padding: 2rem;">
                    <div style="position: relative; width: 120px; height: 120px; margin: 0 auto 1.5rem;">
                        <?php if (!empty($patient['avatar_url'])): ?>
                            <img src="<?= e(asset($patient['avatar_url'])) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--accent);">
                                <i class="fas fa-user-circle"></i>
                            </div>
                        <?php endif; ?>
                        
                        <label for="avatar_upload" style="position: absolute; bottom: 0; right: 0; background: var(--primary); color: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: transform 0.2s;">
                            <i class="fas fa-camera"></i>
                        </label>
                    </div>

                    <form action="<?= e(basePath()) ?>/dashboard/patient/avatar" method="post" enctype="multipart/form-data" id="avatar_form">
                        <?php echo csrfField(); ?>
                        <input type="file" name="avatar" id="avatar_upload" style="display: none;" accept="image/*" onchange="document.getElementById('avatar_form').submit();">
                    </form>

                    <h3 style="margin-bottom: 0.25rem;"><?php echo htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']); ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.875rem;"><?php echo htmlspecialchars($patient['email']); ?></p>
                </div>


            </div>

            <!-- Right Column: Forms -->
            <div style="display: flex; flex-direction: column; gap: 2rem;">
                
                <!-- Personal Info -->
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h2 style="font-size: 1.25rem; margin: 0;">Informations Personnelles</h2>
                    </div>
                    <form action="<?= e(basePath()) ?>/dashboard/patient/update-profile" method="post">
                        <?php echo csrfField(); ?>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="input-group">
                                <label class="input-label">Prénom</label>
                                <input type="text" value="<?php echo htmlspecialchars($patient['prenom']); ?>" class="input-field" disabled style="background: var(--gray-50);">
                            </div>
                            <div class="input-group">
                                <label class="input-label">Nom</label>
                                <input type="text" value="<?php echo htmlspecialchars($patient['nom']); ?>" class="input-field" disabled style="background: var(--gray-50);">
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label class="input-label">Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($patient['email']); ?>" class="input-field" disabled style="background: var(--gray-50);">
                        </div>

                        <div class="input-group">
                            <label class="input-label">Téléphone</label>
                            <input type="tel" name="telephone" value="<?php echo htmlspecialchars($patient['telephone'] ?? ''); ?>" class="input-field" placeholder="06 12 34 56 78">
                        </div>

                        <div class="input-group">
                            <label class="input-label">Adresse</label>
                            <textarea name="adresse" class="input-field" rows="2" placeholder="Votre adresse complète"><?php echo htmlspecialchars($patient['adresse'] ?? ''); ?></textarea>
                        </div>

                        <div style="text-align: right;">
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>

                <!-- Medical Info -->
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h2 style="font-size: 1.25rem; margin: 0;">Informations Médicales</h2>
                    </div>
                    <form action="<?= e(basePath()) ?>/dashboard/patient/medical-info" method="post">
                        <?php echo csrfField(); ?>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="input-group">
                                <label class="input-label">Groupe Sanguin</label>
                                <select name="groupe_sanguin" class="input-field">
                                    <option value="">Sélectionner</option>
                                    <?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $g): ?>
                                        <option value="<?php echo $g; ?>" <?php echo ($medicalInfo['groupe_sanguin'] ?? '') === $g ? 'selected' : ''; ?>><?php echo $g; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="input-group">
                                <label class="input-label">Médecin Traitant</label>
                                <input type="text" name="medecin_traitant" value="<?php echo htmlspecialchars($medicalInfo['medecin_traitant'] ?? ''); ?>" class="input-field">
                            </div>
                        </div>

                        <div class="input-group">
                            <label class="input-label">Allergies</label>
                            <textarea name="allergies" class="input-field" rows="2"><?php echo htmlspecialchars($medicalInfo['allergies'] ?? ''); ?></textarea>
                        </div>

                        <div class="input-group">
                            <label class="input-label">Traitements en cours</label>
                            <textarea name="traitements_actuels" class="input-field" rows="2"><?php echo htmlspecialchars($medicalInfo['traitements_actuels'] ?? ''); ?></textarea>
                        </div>

                        <div class="input-group">
                            <label class="input-label">Antécédents médicaux</label>
                            <textarea name="antecedents" class="input-field" rows="2"><?php echo htmlspecialchars($medicalInfo['antecedents'] ?? ''); ?></textarea>
                        </div>

                        <div style="text-align: right;">
                            <button type="submit" class="btn btn-primary">Mettre à jour le dossier médical</button>
                        </div>
                    </form>
                </div>

                <!-- Privacy & Consents -->
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h2 style="font-size: 1.25rem; margin: 0;">Confidentialité et Consentements</h2>
                    </div>
                    <form action="<?= e(basePath()) ?>/dashboard/patient/consents" method="post">
                        <?php echo csrfField(); ?>
                        <div style="display: grid; gap: 1rem;">
                            <label style="display: flex; align-items: center; gap: 0.75rem;">
                                <input type="checkbox" name="email_notifications" <?php echo !empty($consents['email_notifications']) ? 'checked' : ''; ?>>
                                <span>Recevoir des notifications par email</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.75rem;">
                                <input type="checkbox" name="sms_notifications" <?php echo !empty($consents['sms_notifications']) ? 'checked' : ''; ?>>
                                <span>Recevoir des notifications par SMS</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.75rem;">
                                <input type="checkbox" name="data_sharing" <?php echo !empty($consents['data_sharing']) ? 'checked' : ''; ?>>
                                <span>Autoriser le partage de données pour améliorer le service</span>
                            </label>
                        </div>
                        <div style="text-align: right; margin-top: 1rem;">
                            <button type="submit" class="btn btn-primary">Enregistrer les préférences</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
