<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <h1 style="margin-bottom: 2rem;">Carnet de Vaccination</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">
            Consultez l'historique de vos vaccinations.
        </p>

        <?php if (empty($vaccinations)): ?>
            <div class="card" style="padding: 3rem; text-align: center;">
                <i class="fas fa-syringe" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-muted);">Aucun vaccin enregistré.</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($vaccinations as $v): ?>
                    <div class="card" style="padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--accent);">
                                    <?php echo htmlspecialchars($v['vaccine_name']); ?>
                                </h3>
                                <p style="color: var(--text-muted); margin-bottom: 0.5rem;">
                                    <i class="far fa-calendar-check"></i> Administré le : <strong><?php echo date('d/m/Y', strtotime($v['date_administered'])); ?></strong>
                                </p>
                                <?php if ($v['next_dose_date']): ?>
                                    <p style="color: #ea580c; font-weight: 500;">
                                        <i class="far fa-clock"></i> Prochaine dose : <?php echo date('d/m/Y', strtotime($v['next_dose_date'])); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <?php if ($v['notes']): ?>
                                <div style="max-width: 40%; background: var(--gray-100); padding: 1rem; border-radius: var(--radius-sm); font-size: 0.875rem; color: var(--text-muted);">
                                    <?php echo nl2br(htmlspecialchars($v['notes'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
