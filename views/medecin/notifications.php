<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Notifications</h1>
                <p style="color: var(--text-muted);">Vos alertes et rappels importants.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div style="display: grid; gap: 2rem; max-width: 800px;">
            
            <!-- Unread Messages -->
            <div class="card">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 style="margin: 0;">Messages non lus</h3>
                    </div>
                </div>

                <?php if (empty($unreadMessages)): ?>
                    <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        Aucun nouveau message.
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php foreach ($unreadMessages as $msg): ?>
                            <a href="<?= e(basePath()) ?>/dashboard/medecin/messages" style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--gray-50); border-radius: var(--radius-sm); text-decoration: none; color: inherit; transition: background 0.2s;" onmouseover="this.style.background='var(--gray-100)'" onmouseout="this.style.background='var(--gray-50)'">
                                <div style="position: relative;">
                                    <?php if (!empty($msg['avatar_url'])): ?>
                                        <img src="<?= e(asset($msg['avatar_url'])) ?>" alt="Avatar" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;">
                                    <?php else: ?>
                                        <div style="width: 48px; height: 48px; background: var(--accent); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                            <?php echo strtoupper(substr($msg['prenom'], 0, 1) . substr($msg['nom'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div style="position: absolute; bottom: 0; right: 0; width: 12px; height: 12px; background: #ef4444; border: 2px solid white; border-radius: 50%;"></div>
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                                        <span style="font-weight: 600;"><?php echo htmlspecialchars($msg['prenom'] . ' ' . $msg['nom']); ?></span>
                                        <span style="font-size: 0.75rem; color: var(--text-muted);"><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></span>
                                    </div>
                                    <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?php echo e(($msg['sujet'] ? $msg['sujet'] . ' — ' : '') . mb_strimwidth((string) $msg['corps'], 0, 160, '…')); ?>
                                    </p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Upcoming Appointments -->
            <div class="card">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: var(--accent-light); color: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3 style="margin: 0;">Rendez-vous à venir (24h)</h3>
                    </div>
                </div>

                <?php if (empty($upcomingAppointments)): ?>
                    <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        Aucun rendez-vous dans les prochaines 24 heures.
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php foreach ($upcomingAppointments as $rdv): ?>
                            <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--gray-50); border-radius: var(--radius-sm);">
                                <div style="text-align: center; padding: 0.5rem; background: white; border-radius: var(--radius-sm); min-width: 60px;">
                                    <div style="font-weight: 700; color: var(--primary); font-size: 1.25rem;">
                                        <?php echo date('H:i', strtotime($rdv['date_heure'])); ?>
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">
                                        <?php echo date('M d', strtotime($rdv['date_heure'])); ?>
                                    </div>
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($rdv['prenom'] . ' ' . $rdv['nom']); ?>
                                    </div>
                                    <div style="font-size: 0.875rem; color: var(--text-muted);">
                                        <i class="fas fa-info-circle" style="margin-right: 0.25rem;"></i>
                                        <?php echo htmlspecialchars($rdv['motif'] ?? 'Consultation'); ?>
                                    </div>
                                </div>
                                <a href="<?= e(basePath()) ?>/dashboard/medecin/calendar" class="btn btn-outline btn-sm">
                                    Voir
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
