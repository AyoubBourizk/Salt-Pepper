<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Mes Documents</h1>
                <p style="color: var(--text-muted);">Gestion des documents médicaux.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div class="card" style="text-align: center; padding: 4rem 2rem;">
            <div style="width: 80px; height: 80px; background: var(--accent-light); color: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem;">
                <i class="fas fa-folder-open"></i>
            </div>
            <h2 style="margin-bottom: 1rem;">Gestion centralisée des documents</h2>
            <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto 2rem;">
                Les documents (ordonnances, certificats, comptes-rendus) sont classés par patient. 
                Veuillez accéder au dossier d'un patient spécifique pour consulter ou ajouter des documents.
            </p>
            <a href="<?= e(basePath()) ?>/dashboard/medecin/patients" class="btn btn-primary">
                <i class="fas fa-users" style="margin-right: 0.5rem;"></i> Accéder à la liste des patients
            </a>
        </div>
    </div>
</div>
