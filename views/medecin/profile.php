<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Mon Profil</h1>
                <p style="color: var(--text-muted);">Gérez vos informations professionnelles.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour au tableau de bord</a>
        </div>

        <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem; align-items: start;">
            
            <!-- Left Column: Avatar & Info -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div class="card" style="text-align: center; padding: 2rem;">
                    <div style="position: relative; width: 120px; height: 120px; margin: 0 auto 1.5rem;">
                        <?php if (!empty($medecin['avatar_url'])): ?>
                            <img src="<?= e(asset($medecin['avatar_url'])) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--accent);">
                                <i class="fas fa-user-md"></i>
                            </div>
                        <?php endif; ?>
                        
                        <label for="avatar_upload" style="position: absolute; bottom: 0; right: 0; background: var(--primary); color: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: transform 0.2s;">
                            <i class="fas fa-camera"></i>
                        </label>
                    </div>

                    <form action="<?= e(basePath()) ?>/dashboard/medecin/avatar" method="post" enctype="multipart/form-data" id="avatar_form">
                        <?php echo csrfField(); ?>
                        <input type="file" name="avatar" id="avatar_upload" style="display: none;" accept="image/*" onchange="document.getElementById('avatar_form').submit();">
                    </form>

                    <h3 style="margin-bottom: 0.25rem;">Dr. <?php echo htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']); ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.875rem;"><?php echo htmlspecialchars($medecin['specialite']); ?></p>
                    <p style="color: var(--text-muted); font-size: 0.875rem;"><?php echo htmlspecialchars($medecin['email']); ?></p>
                </div>
            </div>

            <!-- Right Column: Edit Forms -->
            <div style="display: flex; flex-direction: column; gap: 2rem;">
                
                <!-- Professional Info Card -->
                <div class="card">
                    <h3 style="margin-bottom: 1.5rem;">Informations Professionnelles</h3>
                    <form action="<?= e(basePath()) ?>/dashboard/medecin/update-profile" method="post">
                        <?php echo csrfField(); ?>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="input-group">
                                <label class="input-label">Prénom</label>
                                <input type="text" value="<?php echo htmlspecialchars($medecin['prenom']); ?>" class="input-field" disabled style="background: var(--gray-50);">
                            </div>
                            <div class="input-group">
                                <label class="input-label">Nom</label>
                                <input type="text" value="<?php echo htmlspecialchars($medecin['nom']); ?>" class="input-field" disabled style="background: var(--gray-50);">
                            </div>
                        </div>

                        <div class="input-group">
                            <label class="input-label">Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($medecin['email']); ?>" class="input-field" disabled style="background: var(--gray-50);">
                        </div>

                        <div class="input-group">
                            <label class="input-label">Spécialité</label>
                            <input type="text" name="specialite" value="<?php echo htmlspecialchars($medecin['specialite'] ?? ''); ?>" class="input-field" placeholder="Ex: Médecine Générale">
                        </div>

                        <div class="input-group">
                            <label class="input-label">Téléphone</label>
                            <input type="tel" name="telephone" value="<?php echo htmlspecialchars($medecin['telephone'] ?? ''); ?>" class="input-field" placeholder="06 12 34 56 78">
                        </div>

                        <div class="input-group">
                            <label class="input-label">Adresse Cabinet</label>
                            <textarea name="adresse_cabinet" class="input-field" rows="2" placeholder="Adresse complète du cabinet"><?php echo htmlspecialchars($medecin['adresse_cabinet'] ?? ''); ?></textarea>
                        </div>

                        <div class="input-group">
                            <label class="input-label">Biographie</label>
                            <textarea name="bio" class="input-field" rows="4" placeholder="Décrivez votre parcours, expertises, diplômes..."><?php echo htmlspecialchars($medecin['bio'] ?? ''); ?></textarea>
                        </div>

                        <div style="text-align: right;">
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
