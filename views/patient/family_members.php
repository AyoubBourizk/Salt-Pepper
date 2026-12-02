<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <h1 style="margin-bottom: 2rem;">Membres de la famille</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">
            Gérez les profils de votre famille pour une prise de rendez-vous simplifiée.
        </p>

        <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?php echo e($flash['type']); ?>">
                <?php echo e($flash['message']); ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Add Member Form -->
            <div class="card" style="padding: 2rem;">
                <h2 style="margin-bottom: 1.5rem;">Ajouter un membre</h2>
                <form method="post" action="<?= e(url('/dashboard/patient/family')) ?>">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="action" value="add">
                    
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                        <input type="text" name="nom" class="input-field" placeholder="Nom" required style="flex: 1;">
                        <input type="text" name="prenom" class="input-field" placeholder="Prénom" required style="flex: 1;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Date de naissance</label>
                        <input type="date" name="date_naissance" class="input-field" required>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Sexe</label>
                        <select name="sexe" class="input-field" required>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Relation</label>
                        <select name="relationship" class="input-field" required>
                            <option value="enfant">Enfant</option>
                            <option value="conjoint">Conjoint(e)</option>
                            <option value="parent">Parent</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Ajouter</button>
                    <p style="margin-top: 1rem; font-size: 0.875rem; color: var(--text-muted);">
                        * Un compte utilisateur simplifié sera créé pour ce membre.
                    </p>
                </form>
            </div>

            <!-- List Members -->
            <div>
                <h2 style="margin-bottom: 1.5rem;">Membres existants</h2>
                <?php if (empty($familyMembers)): ?>
                    <div class="card" style="padding: 2rem; text-align: center; color: var(--text-muted);">
                        Aucun membre ajouté.
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php foreach ($familyMembers as $member): ?>
                            <div class="card" style="padding: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 50px; height: 50px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <?php if (!empty($member['avatar_url'])): ?>
                                        <img src="<?= e(asset($member['avatar_url'])) ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"> 
                                    <?php else: ?>
                                        <i class="fas fa-user"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></div>
                                    <div style="font-size: 0.875rem; color: var(--text-muted);">
                                        <?php echo ucfirst($member['relationship'] ?? 'Famille'); ?> • 
                                        <?php echo date('d/m/Y', strtotime($member['date_naissance'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
