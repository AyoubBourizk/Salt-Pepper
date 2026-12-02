<div class="container" style="padding: 6rem 0;">
    <div style="max-width: 420px; margin: 0 auto;">
        <div class="card reveal">
            <div style="text-align: center; margin-bottom: 2.5rem;">
                <h2 style="text-align: center; margin-bottom: 0.5rem;">Mot de passe oublié</h2>
                <p style="text-align: center; color: var(--text-muted);">Entrez votre email pour recevoir un lien de réinitialisation.</p>
            </div>

            <?php if (isset($message) && $message): ?>
                <div style="background: <?php echo $success ? '#f0fdf4' : '#fef2f2'; ?>; color: <?php echo $success ? '#166534' : '#991b1b'; ?>; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.875rem;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('/forgot-password')) ?>" method="post">
                <?php echo csrfField(); ?>
                <div class="input-group">
                    <label for="email" class="input-label">Email</label>
                    <input type="email" name="email" id="email" class="input-field" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Envoyer le lien</button>
            </form>

            <div style="margin-top: 2rem; text-align: center; font-size: 0.875rem;">
                <a href="<?= e(url('/login')) ?>" style="color: var(--text-muted);">Retour à la connexion</a>
            </div>
        </div>
    </div>
</div>
