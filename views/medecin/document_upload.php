<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Ajouter un document</h1>
                <p style="color: var(--text-muted);">
                    Patient: <?php echo htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']); ?>
                </p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin/patients" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <form action="<?= e(basePath()) ?>/dashboard/medecin/documents/upload" method="post" enctype="multipart/form-data">
                <?php echo csrfField(); ?>
                <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                
                <div class="input-group">
                    <label class="input-label">Type de document</label>
                    <select name="type" class="input-field" required>
                        <option value="analyse">Analyse / Résultat Labo</option>
                        <option value="imagerie">Imagerie (Radio, IRM, Scanner)</option>
                        <option value="compte_rendu">Compte Rendu de Consultation</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <div class="input-group">
                    <label class="input-label">Fichier</label>
                    <div style="border: 2px dashed var(--gray-300); padding: 2rem; text-align: center; border-radius: 0.5rem; cursor: pointer;" onclick="document.getElementById('file-upload').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: var(--primary-500); margin-bottom: 1rem;"></i>
                        <p>Cliquez pour sélectionner un fichier</p>
                        <p style="font-size: 0.8rem; color: var(--text-muted);">PDF, JPG, PNG (Max 10MB)</p>
                        <input type="file" name="document" id="file-upload" style="display: none;" required>
                        <p id="file-name" style="margin-top: 1rem; font-weight: 500;"></p>
                    </div>
                </div>

                <div class="input-group">
                    <label class="input-label">Description (Optionnel)</label>
                    <textarea name="description" class="input-field" rows="3" placeholder="Description courte du document..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-upload" style="margin-right: 0.5rem;"></i> Téléverser
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('file-upload').addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            document.getElementById('file-name').textContent = e.target.files[0].name;
        }
    });
</script>
