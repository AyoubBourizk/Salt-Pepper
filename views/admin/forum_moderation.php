<div class="container" style="padding: 3rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="margin-bottom: 0.5rem;">Modération du Forum</h1>
            <p style="color: var(--text-muted);">Gérez les discussions et supprimez le contenu inapproprié.</p>
        </div>
        <a href="<?= e(basePath()) ?>/dashboard/admin" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Auteur</th>
                        <th>Sujet / Extrait</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($posts)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">Aucun post à modérer.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?></td>
                            <td>
                                <div><?php echo htmlspecialchars($post['prenom'] . ' ' . $post['nom']); ?></div>
                                <small style="color: var(--text-muted);">ID: <?php echo $post['user_id']; ?></small>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($post['titre']); ?></div>
                                <div style="font-size: 0.9rem; color: var(--text-muted); max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?php echo htmlspecialchars($post['contenu']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $post['statut'] === 'published' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($post['statut']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Supprimer définitivement ce post ?');">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--danger); border-color: var(--danger);">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
