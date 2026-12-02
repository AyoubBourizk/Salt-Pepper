<div class="container" style="padding: 6rem 0;">
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card reveal">
            <div style="text-center; margin-bottom: 2.5rem;">
                <h2 style="text-align: center; margin-bottom: 0.5rem;">Inscription Médecin</h2>
                <p style="text-align: center; color: var(--text-muted); margin-bottom: 1rem;">Rejoignez notre réseau d'experts</p>
                <div style="text-align: center;">
                    <a href="<?= e(url('/register/patient')) ?>" style="font-size: 0.9rem; color: var(--accent); text-decoration: none;">Pas un médecin ? Vous êtes patient ?</a>
                </div>
            </div>

            <?php if (isset($error) && $error): ?>
                <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.875rem;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($errors) && !empty($errors)): ?>
                <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.875rem;">
                    <ul style="margin-left: 1rem;">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('/register/medecin')) ?>" method="post">
                <?php echo csrfField(); ?>
                
                <h4 style="margin-bottom: 1rem; color: var(--accent); border-bottom: 1px solid var(--gray-200); padding-bottom: 0.5rem;">Informations Personnelles</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="input-group">
                        <label for="nom" class="input-label">Nom</label>
                        <input type="text" name="nom" id="nom" class="input-field" required value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                    </div>
                    <div class="input-group">
                        <label for="prenom" class="input-label">Prénom</label>
                        <input type="text" name="prenom" id="prenom" class="input-field" required value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
                    </div>
                </div>
                <div class="input-group" style="margin-bottom: 1.5rem;">
                    <label for="email" class="input-label">Email</label>
                    <input type="email" name="email" id="email" class="input-field" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="input-group">
                        <label for="password" class="input-label">Mot de passe</label>
                        <input type="password" name="password" id="password" class="input-field" required>
                    </div>
                    <div class="input-group">
                        <label for="password_confirm" class="input-label">Confirmer</label>
                        <input type="password" name="password_confirm" id="password_confirm" class="input-field" required>
                    </div>
                </div>

                <h4 style="margin-bottom: 1rem; color: var(--accent); border-bottom: 1px solid var(--gray-200); padding-bottom: 0.5rem;">Informations Professionnelles</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="input-group">
                        <label for="specialite" class="input-label">Spécialité</label>
                        <input type="text" name="specialite" id="specialite" class="input-field" required value="<?php echo isset($_POST['specialite']) ? htmlspecialchars($_POST['specialite']) : ''; ?>">
                    </div>
                    <div class="input-group">
                        <label for="numero_ordre" class="input-label">Numéro d'ordre</label>
                        <input type="text" name="numero_ordre" id="numero_ordre" class="input-field" required value="<?php echo isset($_POST['numero_ordre']) ? htmlspecialchars($_POST['numero_ordre']) : ''; ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label for="adresse_cabinet" class="input-label">Adresse du cabinet</label>
                    <input type="text" name="adresse_cabinet" id="adresse_cabinet" class="input-field" required value="<?php echo isset($_POST['adresse_cabinet']) ? htmlspecialchars($_POST['adresse_cabinet']) : ''; ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="input-group">
                        <label for="telephone" class="input-label">Téléphone</label>
                        <input type="text" name="telephone" id="telephone" class="input-field" required value="<?php echo isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : ''; ?>">
                    </div>
                    <div class="input-group">
                        <label for="tarif_consultation" class="input-label">Tarif consultation (€)</label>
                        <input type="number" step="0.01" name="tarif_consultation" id="tarif_consultation" class="input-field" required value="<?php echo isset($_POST['tarif_consultation']) ? htmlspecialchars($_POST['tarif_consultation']) : ''; ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label for="description" class="input-label">Description / Bio</label>
                    <textarea name="description" id="description" class="input-field" rows="3"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Créer un compte</button>
            </form>

            <div style="margin-top: 2rem; text-align: center; font-size: 0.875rem; color: var(--text-muted);">
                Déjà inscrit ? <a href="<?= e(url('/login')) ?>" style="font-weight: 600; color: var(--accent);">Se connecter</a>
            </div>
        </div>
    </div>
</div>
