<div class="container" style="padding: 3rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="margin-bottom: 0.5rem;">Gestion des Assurances</h1>
            <p style="color: var(--text-muted);">Assurances acceptées par le système.</p>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <a href="<?= e(basePath()) ?>/dashboard/admin" class="btn btn-outline" style="padding: 0.5rem 1rem;"><i class="fas fa-arrow-left"></i> Retour</a>
            <button onclick="document.getElementById('addModal').style.display='block'" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvelle Assurance
            </button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Nom de l'Organisme</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($insurances as $ins): ?>
                    <tr>
                        <td style="font-family: monospace; font-weight: 600;"><?php echo htmlspecialchars($ins['code']); ?></td>
                        <td><?php echo htmlspecialchars($ins['nom']); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Supprimer cette assurance ?');" style="display:inline;">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="code" value="<?php echo htmlspecialchars($ins['code']); ?>">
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
        <h3 style="margin-bottom: 1.5rem;">Ajouter une Assurance</h3>
        <form method="POST">
            <?php echo csrfField(); ?>
            <div class="input-group">
                <label class="input-label">Code (Identifiant Unique)</label>
                <input type="text" name="code" class="input-field" required placeholder="EX: CNOPS">
            </div>
            <div class="input-group">
                <label class="input-label">Nom de l'Organisme</label>
                <input type="text" name="name" class="input-field" required placeholder="EX: CNOPS / CNSS">
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="btn btn-outline" style="flex: 1;">Annuler</button>
                <button type="submit" class="btn btn-primary" style="flex: 1;">Ajouter</button>
            </div>
        </form>
    </div>
</div>
