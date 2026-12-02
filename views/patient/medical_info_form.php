<div class="container" style="padding: 4rem 0;">
    <div style="max-width: 800px; margin: 0 auto;">
        
        <div class="reveal" style="text-align: center; margin-bottom: 3rem;">
            <h1 style="margin-bottom: 1rem;">Complétez votre profil médical</h1>
            <p style="color: var(--text-muted); font-size: 1.125rem;">Ces informations sont essentielles pour permettre aux médecins de mieux vous prendre en charge.</p>
            <div style="display: flex; justify-content: center; gap: 1rem; margin-top: 2rem;">
                <div style="width: 12px; height: 12px; border-radius: 50%; background: var(--success-500);"></div>
                <div style="width: 12px; height: 12px; border-radius: 50%; background: var(--accent);"></div>
                <div style="width: 12px; height: 12px; border-radius: 50%; background: var(--gray-200);"></div>
            </div>
        </div>

        <div class="card reveal delay-1">
            <?php if (isset($error) && $error): ?>
                <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('/dashboard/patient/medical-info')) ?>" method="post">
                <?php echo csrfField(); ?>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <!-- Colonne Gauche -->
                    <div>
                        <h3 style="margin-bottom: 1.5rem; color: var(--accent); font-size: 1.125rem;">Informations Générales</h3>
                        
                        <div class="input-group">
                            <label for="groupe_sanguin" class="input-label">Groupe Sanguin</label>
                            <select name="groupe_sanguin" id="groupe_sanguin" class="input-field">
                                <option value="">Sélectionner</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>

                        <div class="input-group">
                            <label for="medecin_traitant" class="input-label">Médecin Traitant (Nom)</label>
                            <input type="text" name="medecin_traitant" id="medecin_traitant" class="input-field" placeholder="Ex: Dr. Dupont">
                        </div>

                        <div class="input-group">
                            <label for="personne_contact" class="input-label">Personne à contacter (Urgence)</label>
                            <input type="text" name="personne_contact" id="personne_contact" class="input-field" placeholder="Nom et Prénom">
                        </div>

                        <div class="input-group">
                            <label for="telephone_contact" class="input-label">Téléphone (Urgence)</label>
                            <input type="tel" name="telephone_contact" id="telephone_contact" class="input-field" placeholder="06...">
                        </div>
                    </div>

                    <!-- Colonne Droite -->
                    <div>
                        <h3 style="margin-bottom: 1.5rem; color: var(--accent); font-size: 1.125rem;">Antécédents & Traitements</h3>

                        <div class="input-group">
                            <label for="allergies" class="input-label">Allergies connues</label>
                            <textarea name="allergies" id="allergies" class="input-field" rows="3" placeholder="Médicaments, aliments, etc."></textarea>
                        </div>

                        <div class="input-group">
                            <label for="antecedents" class="input-label">Antécédents médicaux</label>
                            <textarea name="antecedents" id="antecedents" class="input-field" rows="3" placeholder="Maladies chroniques, opérations..."></textarea>
                        </div>

                        <div class="input-group">
                            <label for="traitements_actuels" class="input-label">Traitements en cours</label>
                            <textarea name="traitements_actuels" id="traitements_actuels" class="input-field" rows="3" placeholder="Listez vos médicaments actuels"></textarea>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--gray-100);">
                    <a href="<?= e(url('/dashboard/patient')) ?>" style="color: var(--text-muted); font-size: 0.875rem;">Passer cette étape pour l'instant</a>
                    <button type="submit" class="btn btn-primary">Enregistrer et Continuer <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
