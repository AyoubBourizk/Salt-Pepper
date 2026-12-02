<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Liste d'attente</h2>
        
        <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show" role="alert">
                <?php echo e($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <?php if (empty($requests)): ?>
                    <p class="text-muted text-center py-4">Aucune demande en attente.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Patient</th>
                                    <th>Contact</th>
                                    <th>Préférence</th>
                                    <th>Date demande</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $req): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-light rounded-circle text-primary fw-bold d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <?php echo strtoupper(substr($req['prenom'], 0, 1) . substr($req['nom'], 0, 1)); ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($req['prenom'] . ' ' . $req['nom']); ?></div>
                                                    <a href="<?= e(url('/dashboard/medecin/patient/' . (int) $req['patient_id'] . '/vaccinations')) ?>" class="text-xs text-muted">Voir dossier</a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div><?php echo htmlspecialchars($req['email']); ?></div>
                                            <div class="text-muted text-xs"><?php echo htmlspecialchars($req['telephone']); ?></div>
                                        </td>
                                        <td>
                                            <div><?php echo date('d/m/Y', strtotime($req['preferred_date'])); ?></div>
                                            <small class="text-muted"><?php echo substr($req['preferred_time_start'], 0, 5); ?> - <?php echo substr($req['preferred_time_end'], 0, 5); ?></small>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y H:i', strtotime($req['created_at'])); ?>
                                        </td>
                                        <td>
                                            <form method="POST" action="<?= e(url('/dashboard/medecin/waitlist')) ?>" class="d-inline">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="action" value="notify">
                                                <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-success" title="Notifier le patient d'un créneau libre">
                                                    <i class="fas fa-bell"></i> Notifier
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
