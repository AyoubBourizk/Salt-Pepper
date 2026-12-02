<div class="container" style="padding: 6rem 0;">
    <div style="max-width: 420px; margin: 0 auto;">
        <div class="card reveal">
            <div style="text-center; margin-bottom: 2.5rem;">
                <h2 style="text-align: center; margin-bottom: 0.5rem;">Connexion</h2>
                <p style="text-align: center; color: var(--text-muted);">Accédez à votre espace</p>
            </div>

            <?php if (!empty($success)): ?>
                <div style="background: #f0fdf4; color: #166534; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.875rem;">
                    <?php echo e($success); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error) && $error): ?>
                <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; font-size: 0.875rem;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('/login')) ?>" method="post" onsubmit="showLoader(this.querySelector('button[type=submit]'))">
                <?php echo csrfField(); ?>
                <div class="input-group">
                    <label for="email" class="input-label">Email</label>
                    <input type="email" name="email" id="email" class="input-field" required>
                </div>
                <div class="input-group">
                    <label for="password" class="input-label">Mot de passe</label>
                    <input type="password" name="password" id="password" class="input-field" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Se connecter</button>
            </form>

            <div style="margin-top: 1rem; text-align: center; font-size: 0.875rem;">
                <a href="<?= e(url('/forgot-password')) ?>" style="color: var(--accent);">Mot de passe oublié ?</a>
            </div>

            <div style="margin-top: 2rem; text-align: center; font-size: 0.875rem; color: var(--text-muted);">
                Pas encore de compte ? <a href="<?= e(url('/register')) ?>" style="font-weight: 600; color: var(--accent);">S'inscrire</a>
            </div>
        </div>
    </div>
</div>
