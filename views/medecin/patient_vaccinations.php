<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Carnet de Vaccination</h2>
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
            <!-- Add Vaccination Form -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Ajouter un vaccin</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?= e(url('/dashboard/medecin/patient/' . (int) $patient['id'] . '/vaccinations')) ?>">
                            <?php echo csrfField(); ?>
                            
                            <div class="mb-3">
                                <label class="form-label">Nom du vaccin *</label>
                                <input type="text" name="vaccine_name" class="form-control" required placeholder="Ex: Grippe, Tétanos...">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Date d'administration *</label>
                                <input type="date" name="date_administered" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Prochaine dose (Rappel)</label>
                                <input type="date" name="next_dose_date" class="form-control">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Notes / Lot</label>
                                <textarea name="notes" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-plus-circle"></i> Enregistrer
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Vaccination History -->
            <div class="col-md-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Historique des vaccinations</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($vaccinations)): ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-syringe fa-2x mb-3 opacity-50"></i>
                                <p>Aucune vaccination enregistrée pour ce patient.</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($vaccinations as $v): ?>
                                    <div class="list-group-item p-3">
                                        <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                            <h6 class="mb-0 text-primary fw-bold"><?php echo htmlspecialchars($v['vaccine_name']); ?></h6>
                                            <small class="text-muted"><?php echo date('d/m/Y', strtotime($v['date_administered'])); ?></small>
                                        </div>
                                        <?php if ($v['notes']): ?>
                                            <p class="mb-1 text-sm bg-light p-2 rounded"><?php echo htmlspecialchars($v['notes']); ?></p>
                                        <?php endif; ?>
                                        <?php if ($v['next_dose_date']): ?>
                                            <small class="text-warning">
                                                <i class="fas fa-clock"></i> Rappel : <?php echo date('d/m/Y', strtotime($v['next_dose_date'])); ?>
                                            </small>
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
