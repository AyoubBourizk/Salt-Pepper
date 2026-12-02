<div class="container" style="padding: 3rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="margin-bottom: 0.5rem;">Gestion des Symptômes</h1>
            <p style="color: var(--text-muted);">Symptômes utilisés par le checker.</p>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <a href="<?= e(basePath()) ?>/dashboard/admin" class="btn btn-outline" style="padding: 0.5rem 1rem;"><i class="fas fa-arrow-left"></i> Retour</a>
            <button onclick="document.getElementById('addModal').style.display='block'" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouveau Symptôme
            </button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Spécialité Recommandée</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($symptoms as $sym): ?>
                    <tr>
                        <td style="font-weight: 500;"><?php echo htmlspecialchars($sym['nom']); ?></td>
                        <td><?php echo htmlspecialchars($sym['description']); ?></td>
                        <td>
                            <span class="badge badge-primary">
                                <?php echo htmlspecialchars($sym['specialite_recommandee']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Supprimer ce symptôme ?');" style="display:inline;">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $sym['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline" style="color: var(--danger); border-color: var(--danger);">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 3000;">
    <div class="card" style="margin: 5% auto; max-width: 500px; padding: 2rem;">
        <h3 style="margin-bottom: 1.5rem;">Ajouter un Symptôme</h3>
        <form method="POST">
            <?php echo csrfField(); ?>
            <div class="input-group">
                <label class="input-label">Nom</label>
                <input type="text" name="name" class="input-field" required>
            </div>
            <div class="input-group">
                <label class="input-label">Description</label>
                <textarea name="description" class="input-field" required></textarea>
            </div>
            <div class="input-group">
                <label class="input-label">Spécialité Recommandée</label>
                <select name="recommended_specialty" class="input-field" required>
                    <option value="Généraliste">Généraliste</option>
                    <option value="Cardio">Cardiologue</option>
                    <option value="Dermato">Dermatologue</option>
                    <option value="Ophtalmo">Ophtalmologue</option>
                    <option value="Orl">ORL</option>
                    <option value="Pediatre">Pédiatre</option>
                    <option value="Psychiatre">Psychiatre</option>
                    <option value="Rhumato">Rhumatologue</option>
                    <option value="Gynéco">Gynécologue</option>
                    <option value="Urgences">Urgences</option>
                </select>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="btn btn-outline" style="flex: 1;">Annuler</button>
                <button type="submit" class="btn btn-primary" style="flex: 1;">Ajouter</button>
            </div>
        </form>
    </div>
</div>
