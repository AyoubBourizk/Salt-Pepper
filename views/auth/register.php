<div class="container" style="padding: 6rem 0;">
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card reveal">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2 style="margin-bottom: 0.5rem;">Inscription</h2>
                <p style="color: var(--text-muted);">Créez votre compte Salt & Pepper</p>
            </div>

            <!-- Role Selector (Cards) -->
            <div id="role-selector" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                <div onclick="showForm('patient')" class="card-selection" style="cursor: pointer; padding: 2rem; text-align: center; border: 2px solid transparent; transition: all 0.3s; background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                    <div style="width: 70px; height: 70px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.75rem;">
                        <i class="fas fa-user-injured"></i>
                    </div>
                    <h3 style="margin-bottom: 0.5rem; color: var(--primary);">Je suis Patient</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Prenez rendez-vous et gérez votre dossier médical.</p>
                </div>

                <div onclick="showForm('medecin')" class="card-selection" style="cursor: pointer; padding: 2rem; text-align: center; border: 2px solid transparent; transition: all 0.3s; background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                    <div style="width: 70px; height: 70px; background: #e0f2fe; color: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.75rem;">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3 style="margin-bottom: 0.5rem; color: #0284c7;">Je suis Praticien</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Gérez votre agenda et vos patients.</p>
                </div>
            </div>

            <!-- Patient Form -->
            <div id="form-patient" style="display: none;">
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <button type="button" onclick="showSelector()" class="btn btn-outline" style="padding: 0.5rem; border: none; color: var(--text-muted);"><i class="fas fa-arrow-left"></i> Retour</button>
                    <h3 style="margin: 0; color: var(--primary); flex-grow: 1; text-align: center; margin-right: 4rem;">Espace Patient</h3>
                </div>
                <form action="<?= e(basePath()) ?>/register/patient" method="post" onsubmit="showLoader(this.querySelector('button[type=submit]'))">
                    <?php echo csrfField(); ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="nom_p" class="input-label">Nom</label>
                            <input type="text" name="nom" id="nom_p" class="input-field" required>
                        </div>
                        <div class="input-group">
                            <label for="prenom_p" class="input-label">Prénom</label>
                            <input type="text" name="prenom" id="prenom_p" class="input-field" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="email_p" class="input-label">Email</label>
                        <input type="email" name="email" id="email_p" class="input-field" required>
                    </div>
                    <div class="input-group">
                        <label for="telephone_p" class="input-label">Téléphone</label>
                        <input type="text" name="telephone" id="telephone_p" class="input-field">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="pass_p" class="input-label">Mot de passe</label>
                            <input type="password" name="password" id="pass_p" class="input-field" required>
                        </div>
                        <div class="input-group">
                            <label for="pass_conf_p" class="input-label">Confirmer</label>
                            <input type="password" name="password_confirm" id="pass_conf_p" class="input-field" required>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="dob" class="input-label">Date de naissance</label>
                            <input type="date" name="date_naissance" id="dob" class="input-field" required>
                        </div>
                        <div class="input-group">
                            <label for="sexe" class="input-label">Sexe</label>
                            <select name="sexe" id="sexe" class="input-field" required>
                                <option value="">Choisir...</option>
                                <option value="M">Homme</option>
                                <option value="F">Femme</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="addr_p" class="input-label">Adresse</label>
                        <input type="text" name="adresse" id="addr_p" class="input-field">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Créer mon compte Patient</button>
                </form>
            </div>

            <!-- Medecin Form -->
            <div id="form-medecin" style="display: none;">
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <button type="button" onclick="showSelector()" class="btn btn-outline" style="padding: 0.5rem; border: none; color: var(--text-muted);"><i class="fas fa-arrow-left"></i> Retour</button>
                    <h3 style="margin: 0; color: #0284c7; flex-grow: 1; text-align: center; margin-right: 4rem;">Espace Praticien</h3>
                </div>
                <form action="<?= e(basePath()) ?>/register/medecin" method="post" onsubmit="showLoader(this.querySelector('button[type=submit]'))">
                    <?php echo csrfField(); ?>
                    <h4 style="margin-bottom: 1rem; color: var(--accent); border-bottom: 1px solid var(--gray-200); padding-bottom: 0.5rem;">Personnel</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="nom_m" class="input-label">Nom</label>
                            <input type="text" name="nom" id="nom_m" class="input-field" required>
                        </div>
                        <div class="input-group">
                            <label for="prenom_m" class="input-label">Prénom</label>
                            <input type="text" name="prenom" id="prenom_m" class="input-field" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="email_m" class="input-label">Email</label>
                        <input type="email" name="email" id="email_m" class="input-field" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="pass_m" class="input-label">Mot de passe</label>
                            <input type="password" name="password" id="pass_m" class="input-field" required>
                        </div>
                        <div class="input-group">
                            <label for="pass_conf_m" class="input-label">Confirmer</label>
                            <input type="password" name="password_confirm" id="pass_conf_m" class="input-field" required>
                        </div>
                    </div>

                    <h4 style="margin-bottom: 1rem; color: var(--accent); border-bottom: 1px solid var(--gray-200); padding-bottom: 0.5rem; margin-top: 1.5rem;">Professionnel</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group" style="position: relative;">
                            <label for="spec" class="input-label">Spécialité</label>
                            
                            <?php 
                            $specialitiesList = [
                                'Addictologue', 'Allergologue', 'Anatomopathologiste', 'Anesthésiste-réanimateur', 'Angiologue', 
                                'Cardiologue', 'Chirurgien dentiste', 'Chirurgien général', 'Chirurgien maxillo-facial', 
                                'Chirurgien oral', 'Chirurgien orthopédiste', 'Chirurgien pédiatrique', 'Chirurgien plasticien', 
                                'Chirurgien thoracique et cardio-vasculaire', 'Chirurgien urologue', 'Chirurgien vasculaire', 
                                'Chirurgien viscéral et digestif', 'Dermatologue', 'Diabétologue', 'Endocrinologue', 
                                'Gastro-entérologue et hépatologue', 'Généticien', 'Gériatre', 'Généraliste', 'Gynécologue médical', 
                                'Gynécologue obstétricien', 'Hématologue', 'Infectiologue', 'Infirmier', 'Kinésithérapeute', 
                                'Médecin biologique', 'Médecin du sport', 'Médecin du travail', 'Médecin légiste', 
                                'Médecin nucléaire', 'Médecin physique et de réadaptation', 'Médecin urgentiste', 'Néphrologue', 
                                'Neurochirurgien', 'Neurologue', 'Nutritionniste', 'Obstétricien', 'Odontologue', 'Oncologue', 
                                'Ophtalmologue', 'ORL', 'Orthodontiste', 'Orthophoniste', 'Orthoptiste', 'Ostéopathe', 
                                'Pédiatre', 'Pédicure-podologue', 'Pneumologue', 'Psychiatre', 'Psychologue', 'Psychothérapeute', 
                                'Radiologue', 'Radiothérapeute', 'Rhumatologue', 'Sage-femme', 'Sexologue', 'Stomatologue', 
                                'Urologue'
                            ];
                            sort($specialitiesList);
                            ?>

                            <input type="text" id="spec" name="specialite" class="input-field" required autocomplete="off" placeholder="Sélectionner ou écrire...">
                            
                            <!-- Dropdown List -->
                            <div id="specList" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid var(--gray-300); border-top: none; border-radius: 0 0 var(--radius-md) var(--radius-md); max-height: 200px; overflow-y: auto; z-index: 1000; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                                <?php foreach ($specialitiesList as $s): ?>
                                    <div class="spec-item" onclick="selectSpec('<?php echo e($s); ?>')" style="padding: 0.75rem 1rem; cursor: pointer; border-bottom: 1px solid var(--gray-100);">
                                        <?php echo e($s); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const specInput = document.getElementById('spec');
                                const specList = document.getElementById('specList');
                                const specItems = specList.querySelectorAll('.spec-item');

                                specInput.addEventListener('focus', () => specList.style.display = 'block');
                                
                                specInput.addEventListener('input', function() {
                                    const val = this.value.toLowerCase();
                                    let visible = false;
                                    specItems.forEach(item => {
                                        if(item.textContent.toLowerCase().includes(val)) {
                                            item.style.display = 'block';
                                            visible = true;
                                        } else {
                                            item.style.display = 'none';
                                        }
                                    });
                                    specList.style.display = visible ? 'block' : 'none';
                                });

                                document.addEventListener('click', (e) => {
                                    if (!specInput.contains(e.target) && !specList.contains(e.target)) {
                                        specList.style.display = 'none';
                                    }
                                });

                                specItems.forEach(item => {
                                    item.addEventListener('mouseover', () => item.style.background = 'var(--gray-100)');
                                    item.addEventListener('mouseout', () => item.style.background = 'white');
                                });
                            });

                            function selectSpec(val) {
                                document.getElementById('spec').value = val;
                                document.getElementById('specList').style.display = 'none';
                            }
                            </script>
                        </div>
                        <div class="input-group">
                            <label for="ordre" class="input-label">Numéro d'ordre</label>
                            <input type="text" name="numero_ordre" id="ordre" class="input-field" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="addr_m" class="input-label">Adresse Cabinet</label>
                        <input type="text" name="adresse_cabinet" id="addr_m" class="input-field" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="tel_m" class="input-label">Téléphone</label>
                            <input type="text" name="telephone" id="tel_m" class="input-field" required>
                        </div>
                        <div class="input-group">
                            <label for="tarif" class="input-label">Tarif (€)</label>
                            <input type="number" step="0.01" name="tarif_consultation" id="tarif" class="input-field" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="desc" class="input-label">Bio (Optionnel)</label>
                        <textarea name="description" id="desc" class="input-field" rows="2"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem; background: #0284c7; border-color: #0284c7;">Créer un compte</button>
                </form>
            </div>

            <div style="margin-top: 2rem; text-align: center; font-size: 0.875rem; color: var(--text-muted);">
                Déjà inscrit ? <a href="<?= e(basePath()) ?>/login" style="font-weight: 600; color: var(--accent);">Se connecter</a>
            </div>
        </div>
    </div>
</div>


