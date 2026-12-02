<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Mes Disponibilités</h1>
                <p style="color: var(--text-muted);">Gérez vos créneaux horaires habituels.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <?php if (isset($_SESSION['flash_message'])): ?>
            <div style="background: <?php echo $_SESSION['flash_message']['type'] === 'success' ? '#f0fdf4' : '#fef2f2'; ?>; color: <?php echo $_SESSION['flash_message']['type'] === 'success' ? '#166534' : '#991b1b'; ?>; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                <?php echo htmlspecialchars($_SESSION['flash_message']['message']); ?>
            </div>
            <?php unset($_SESSION['flash_message']); ?>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 3rem;">
            <!-- Formulaire d'ajout -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.25rem;">Ajouter un créneau</h3>
                <form action="<?= e(basePath()) ?>/dashboard/medecin/disponibilites/add" method="post">
                    <?php echo csrfField(); ?>
                    <div class="input-group">
                        <label class="input-label">Date</label>
                        <input type="date" name="date_specifique" class="input-field" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="input-group">
                        <label class="input-label">Heure de début</label>
                        <input type="time" name="heure_debut" class="input-field" required>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Heure de fin</label>
                        <input type="time" name="heure_fin" class="input-field" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Ajouter</button>
                </form>
            </div>

            <!-- Liste des disponibilités -->
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.25rem;">Créneaux actuels</h3>
                <?php if (empty($disponibilites)): ?>
                    <p style="color: var(--text-muted);">Aucune disponibilité définie.</p>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <?php foreach ($disponibilites as $dispo): ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--gray-50); border-radius: var(--radius-sm);">
                                <div>
                                    <span style="font-weight: 600; margin-right: 1rem;">
                                        <?php echo !empty($dispo['date_specifique']) ? date('d/m/Y', strtotime($dispo['date_specifique'])) : htmlspecialchars($dispo['jour_semaine']); ?>
                                    </span>
                                    <span style="color: var(--text-muted);">
                                        <?php echo substr($dispo['heure_debut'], 0, 5); ?> - <?php echo substr($dispo['heure_fin'], 0, 5); ?>
                                    </span>
                                </div>
                                    <form action="<?= e(basePath()) ?>/dashboard/medecin/disponibilites/delete" method="post" onsubmit="return confirm('Êtes-vous sûr ?');">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="id" value="<?php echo $dispo['id']; ?>">
                                        <button type="submit" class="btn btn-ghost" style="color: #ef4444;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                </div>
</div>


        </div>
    </div>
</div>
