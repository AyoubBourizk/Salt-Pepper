<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Planifier un Suivi</h1>
                <p style="color: var(--text-muted);">
                    Pour: <?php echo htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']); ?>
                </p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin/patients" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <form action="<?= e(basePath()) ?>/dashboard/medecin/followup" method="post">
                <?php echo csrfField(); ?>
                <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                
                <div class="input-group">
                    <label class="input-label">Date de début</label>
                    <input type="date" name="start_date" class="input-field" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="input-group">
                    <label class="input-label">Heure</label>
                    <input type="time" name="start_time" class="input-field" required>
                </div>

                <div class="input-group">
                    <label class="input-label">Fréquence</label>
                    <select name="frequency" class="input-field" required>
                        <option value="weekly">Hebdomadaire (Une fois par semaine)</option>
                        <option value="monthly">Mensuel (Une fois par mois)</option>
                    </select>
                </div>

                <div class="input-group">
                    <label class="input-label">Nombre de séances</label>
                    <input type="number" name="occurrences" class="input-field" required min="1" max="12" value="1">
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">Combien de fois ce rendez-vous doit-il se répéter ?</p>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-calendar-check" style="margin-right: 0.5rem;"></i> Planifier le suivi
                </button>
            </form>
        </div>
    </div>
</div>
