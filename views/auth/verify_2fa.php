<div class="container" style="padding: 6rem 0;">
    <div style="max-width: 420px; margin: 0 auto;">
        <div class="card reveal">
            <div style="text-align: center; margin-bottom: 2.5rem;">
                <div style="width: 60px; height: 60px; background: var(--gray-100); border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--accent);">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h2 style="text-align: center; margin-bottom: 0.5rem;">Vérification</h2>
                <p style="text-align: center; color: var(--text-muted);">Un code a été envoyé à votre email.</p>
                <?php if (appEnv() === 'local'): ?>
                    <p style="text-align: center; font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">(Mode local : le code est écrit dans logs/email.log)</p>
                <?php endif; ?>
            </div>

            <?php if (isset($error) && $error): ?>
                <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.875rem;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('/verify-2fa')) ?>" method="post">
                <?php echo csrfField(); ?>
                <div class="input-group">
                    <label for="code" class="input-label">Code de vérification</label>
                    <input type="text" name="code" id="code" class="input-field" placeholder="000000" maxlength="6" inputmode="numeric" autocomplete="one-time-code" style="text-align: center; letter-spacing: 0.5em; font-size: 1.5rem;" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Vérifier</button>
            </form>

            <div style="margin-top: 2rem; text-align: center; font-size: 0.875rem;">
                <a href="<?= e(url('/login')) ?>" style="color: var(--text-muted);">Retour à la connexion</a>
            </div>
        </div>
    </div>
</div>
