<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Documents Médicaux</h2>
            <a href="<?= e(url('/dashboard/medecin/patients')) ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Retour aux patients
            </a>
        </div>
        
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
                        <?php echo strtoupper(substr($patient['prenom'], 0, 1) . substr($patient['nom'], 0, 1)); ?>
                    </div>
                    <div>
                        <h4 class="mb-0"><?php echo htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']); ?></h4>
                        <div class="text-muted"><?php echo htmlspecialchars($patient['email']); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show">
                <?php echo e($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Upload Form -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Ajouter un document</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" action="<?= e(url('/dashboard/medecin/documents/upload')) ?>">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Titre du document *</label>
                                <input type="text" name="titre" class="form-control" required placeholder="Ex: Résultats prise de sang...">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Fichier (PDF, IMG) *</label>
                                <input type="file" name="document" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">Max 5 Mo.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Description / Notes</label>
                                <textarea name="contenu" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-upload"></i> Téléverser
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Documents List -->
            <div class="col-md-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Documents du patient</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($documents)): ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-2x mb-3 opacity-50"></i>
                                <p>Aucun document dans le dossier.</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($documents as $doc): ?>
                                    <div class="list-group-item p-3">
                                        <div class="d-flex w-100 justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-alt text-secondary me-3 fa-lg"></i>
                                                <div>
                                                    <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($doc['titre']); ?></h6>
                                                    <small class="text-muted">Ajouté le <?php echo date('d/m/Y H:i', strtotime($doc['created_at'])); ?></small>
                                                </div>
                                            </div>
                                            <?php if ($doc['file_url']): ?>
                                                <a href="<?= e(url('/documents/' . (int) $doc['id'] . '/download')) ?>" rel="noopener" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($doc['contenu']): ?>
                                            <p class="mb-0 mt-2 text-sm text-muted bg-light p-2 rounded small">
                                                <?php echo htmlspecialchars($doc['contenu']); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
