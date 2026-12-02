<?php
/**
 * Notifications Page
 */
?>
<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Notifications</h1>
                <p style="color: var(--text-muted);">Restez informés de vos messages et rendez-vous.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/patient" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div style="display: grid; gap: 2rem;">
            
            <!-- Appointments Section -->
            <div class="card">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: #e0f2fe; color: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div>
                        <h2 style="font-size: 1.25rem; margin: 0;">Rendez-vous Aujourd'hui</h2>
                        <?php if (empty($appointments)): ?>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Aucun rendez-vous prévu ce jour.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($appointments)): ?>
                    <div style="display: grid; gap: 1rem;">
                        <?php foreach ($appointments as $rdv): ?>
                            <div style="padding: 1rem; border: 1px solid var(--gray-200); border-radius: var(--radius-md); display: flex; justify-content: space-between; align-items: center; background: #fafafa;">
                                <div>
                                    <div style="font-weight: 600; margin-bottom: 0.25rem;">Dr. <?php echo htmlspecialchars($rdv['prenom'] . ' ' . $rdv['nom']); ?></div>
                                    <div style="color: var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($rdv['specialite']); ?></div>
                                    <div style="font-weight: 500; color: var(--primary); margin-top: 0.5rem;">
                                        <i class="far fa-clock"></i> <?php echo date('H:i', strtotime($rdv['heure_rdv'])); ?>
                                    </div>
                                </div>
                                <a href="<?= e(basePath()) ?>/dashboard/patient" class="btn btn-sm btn-primary">Voir détails</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Messages Section -->
            <div class="card">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: #f0fdf4; color: #166534; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h2 style="font-size: 1.25rem; margin: 0;">Messages Non Lus</h2>
                        <?php if (empty($messages)): ?>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Vous êtes à jour dans vos messages.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($messages)): ?>
                    <div style="display: grid; gap: 1rem;">
                        <?php foreach ($messages as $msg): ?>
                            <a href="<?= e(basePath()) ?>/dashboard/patient/messages" style="text-decoration: none; color: inherit; display: block; padding: 1rem; border: 1px solid var(--gray-200); border-radius: var(--radius-md); transition: background 0.2s; background: white;" onmouseover="this.style.background='var(--gray-50)'" onmouseout="this.style.background='white'">
                                <div style="display: flex; gap: 1rem;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--gray-200); overflow: hidden; flex-shrink: 0;">
                                        <?php if ($msg['avatar_url']): ?>
                                            <img src="<?= e(asset($msg['avatar_url'])) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else: ?>
                                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                                            <span style="font-weight: 600;"><?php echo htmlspecialchars($msg['prenom'] . ' ' . $msg['nom']); ?></span>
                                            <span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo getElapsedTime($msg['created_at']); ?></span>
                                        </div>
                                        <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 500px;">
                                            <?php echo e(($msg['sujet'] ? $msg['sujet'] . ' — ' : '') . mb_strimwidth((string) $msg['corps'], 0, 160, '…')); ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
