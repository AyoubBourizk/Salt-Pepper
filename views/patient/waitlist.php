<div class="container" style="padding: 2rem 0;">
    <div class="reveal">
        <h1 style="margin-bottom: 2rem;">Liste d'attente</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">
            Rejoignez une liste d'attente pour être notifié lorsqu'un créneau se libère.
        </p>
        
        <?php if (empty($waitlists)): ?>
            <div class="card" style="padding: 3rem; text-align: center;">
                <p style="color: var(--text-muted);">Vous n'êtes sur aucune liste d'attente.</p>
                <a href="<?= e(basePath()) ?>/search" class="btn btn-primary" style="margin-top: 1rem;">Rechercher un médecin</a>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($waitlists as $w): ?>
                    <div class="card" style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 style="margin-bottom: 0.5rem;">Dr. <?php echo htmlspecialchars($w['prenom'] . ' ' . $w['nom']); ?></h3>
                            <p style="color: var(--text-muted); margin-bottom: 0.25rem;"><?php echo htmlspecialchars($w['specialite']); ?></p>
                            <p style="font-size: 0.875rem;">
                                Préférence: <?php echo date('d/m/Y', strtotime($w['preferred_date'])); ?> 
                                entre <?php echo date('H:i', strtotime($w['preferred_time_start'])); ?> 
                                et <?php echo date('H:i', strtotime($w['preferred_time_end'])); ?>
                            </p>
                        </div>
                        <form method="post" action="<?= e(url('/dashboard/patient/waitlist/join')) ?>">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="id" value="<?= (int) $w['id'] ?>">
                            <button type="submit" class="btn btn-outline btn-sm">Retirer</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
