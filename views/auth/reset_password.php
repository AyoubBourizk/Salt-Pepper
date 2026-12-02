<div class="container" style="padding: 6rem 0;">
    <div style="max-width: 420px; margin: 0 auto;">
        <div class="card reveal">
            <div style="text-align: center; margin-bottom: 2.5rem;">
                <h2 style="text-align: center; margin-bottom: 0.5rem;">Réinitialisation</h2>
                <p style="text-align: center; color: var(--text-muted);">Créez votre nouveau mot de passe.</p>
            </div>

            <?php if (isset($message) && $message): ?>
                <div style="background: <?php echo $success ? '#f0fdf4' : '#fef2f2'; ?>; color: <?php echo $success ? '#166534' : '#991b1b'; ?>; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.875rem;">
                    <?php echo e($message); ?>
                </div>
                <?php if ($success): ?>
                    <div style="text-align: center; margin-top: 1rem;">
                        <a href="<?= e(url('/login')) ?>" class="btn btn-primary">Se connecter</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (empty($success)): ?>
            <form action="<?= e(url('/reset-password')) ?>" method="post">
                <?php echo csrfField(); ?>
                <input type="hidden" name="token" value="<?php echo e($token ?? ''); ?>">
                
                <div class="input-group">
                    <label for="password" class="input-label">Nouveau mot de passe</label>
                    <input type="password" name="password" id="password" class="input-field" required>
                </div>
                <div class="input-group">
                    <label for="password_confirm" class="input-label">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirm" id="password_confirm" class="input-field" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Changer le mot de passe</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
