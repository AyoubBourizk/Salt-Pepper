<div class="container" style="padding: 6rem 0;">
    <div style="max-width: 600px; margin: 0 auto;">
        <div class="card reveal">
            <div style="text-center; margin-bottom: 2.5rem;">
                <h2 style="text-align: center; margin-bottom: 0.5rem;">Inscription Patient</h2>
                <p style="text-align: center; color: var(--text-muted); margin-bottom: 1rem;">Rejoignez Salt & Pepper</p>
                <div style="text-align: center;">
                    <a href="<?= e(url('/register/medecin')) ?>" style="font-size: 0.9rem; color: var(--accent); text-decoration: none;">Pas un patient ? Vous êtes praticien ?</a>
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

            <form action="<?= e(url('/register/patient')) ?>" method="post">
                <?php echo csrfField(); ?>
                <!-- ... (rest of form) ... -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="input-group">
                        <label for="nom" class="input-label">Nom</label>
                        <input type="text" name="nom" id="nom" class="input-field" required value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                    </div>
                <!-- ... -->
                
                <!-- (Skipping middle parts for brevity in replacement, focusing on structure, actually I must replace contiguous block or use multiple) -->
                <!-- Let's replace the top block and the form tag -->

                    <div class="input-group">
                        <label for="prenom" class="input-label">Prénom</label>
                        <input type="text" name="prenom" id="prenom" class="input-field" required value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label for="email" class="input-label">Email</label>
                    <input type="email" name="email" id="email" class="input-field" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="input-group">
                    <label for="telephone" class="input-label">Téléphone</label>
                    <input type="text" name="telephone" id="telephone" class="input-field" value="<?php echo isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : ''; ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="input-group">
                        <label for="password" class="input-label">Mot de passe</label>
                        <input type="password" name="password" id="password" class="input-field" required>
                    </div>
                    <div class="input-group">
                        <label for="password_confirm" class="input-label">Confirmer</label>
                        <input type="password" name="password_confirm" id="password_confirm" class="input-field" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="input-group">
                        <label for="date_naissance" class="input-label">Date de naissance</label>
                        <input type="date" name="date_naissance" id="date_naissance" class="input-field" required value="<?php echo isset($_POST['date_naissance']) ? htmlspecialchars($_POST['date_naissance']) : ''; ?>">
                    </div>
                    <div class="input-group">
                        <label for="sexe" class="input-label">Sexe</label>
                        <select name="sexe" id="sexe" class="input-field" required>
                            <option value="">Choisir...</option>
                            <option value="M" <?php echo (isset($_POST['sexe']) && $_POST['sexe'] === 'M') ? 'selected' : ''; ?>>Homme</option>
                            <option value="F" <?php echo (isset($_POST['sexe']) && $_POST['sexe'] === 'F') ? 'selected' : ''; ?>>Femme</option>
                            <option value="Autre" <?php echo (isset($_POST['sexe']) && $_POST['sexe'] === 'Autre') ? 'selected' : ''; ?>>Autre</option>
                        </select>
                    </div>
                </div>

                <div class="input-group">
                    <label for="adresse" class="input-label">Adresse</label>
                    <input type="text" name="adresse" id="adresse" class="input-field" value="<?php echo isset($_POST['adresse']) ? htmlspecialchars($_POST['adresse']) : ''; ?>">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Créer mon compte</button>
            </form>

            <div style="margin-top: 2rem; text-align: center; font-size: 0.875rem; color: var(--text-muted);">
                Déjà inscrit ? <a href="<?= e(url('/login')) ?>" style="font-weight: 600; color: var(--accent);">Se connecter</a>
            </div>
        </div>
    </div>
</div>
