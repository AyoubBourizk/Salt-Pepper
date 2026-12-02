<div class="container" style="padding: 6rem 0;">
    <!-- Hero Section -->
    <div class="reveal" style="text-align: center; margin-bottom: 5rem;">
        <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-family: var(--font-display);">
            Bienvenue chez <span style="color: var(--accent);">Salt & Pepper</span>
        </h1>
        <p style="font-size: 1.25rem; color: var(--text-muted); max-width: 600px; margin: 0 auto 2rem;">
            Votre santé, notre priorité. Prenez rendez-vous en ligne avec les meilleurs praticiens.
        </p>
    </div>

    <!-- Choice Cards: Get Started -->
    <div class="reveal" style="margin-bottom: 5rem;">
        <h2 style="text-align: center; margin-bottom: 2rem;">Commencez maintenant</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; max-width: 800px; margin: 0 auto;">
            <!-- Patient Card -->
            <a href="<?= e(basePath()) ?>/register?type=patient" class="card-selection" style="text-decoration: none; cursor: pointer; padding: 2rem; text-align: center; border: 2px solid transparent; transition: all 0.3s; background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); display: block;">
                <div style="width: 70px; height: 70px; background: #eff6ff; color: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.75rem;">
                    <i class="fas fa-user-injured"></i>
                </div>
                <h3 style="margin-bottom: 0.5rem; color: #3b82f6;">Je suis Patient</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Prenez rendez-vous et gérez votre dossier médical.</p>
            </a>

            <!-- Doctor Card -->
            <a href="<?= e(basePath()) ?>/register?type=medecin" class="card-selection" style="text-decoration: none; cursor: pointer; padding: 2rem; text-align: center; border: 2px solid transparent; transition: all 0.3s; background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); display: block;">
                <div style="width: 70px; height: 70px; background: #e0f2fe; color: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 1.75rem;">
                    <i class="fas fa-user-md"></i>
                </div>
                <h3 style="margin-bottom: 0.5rem; color: #0284c7;">Je suis Praticien</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Gérez votre agenda et vos patients.</p>
            </a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="reveal" style="margin-bottom: 5rem;">
        <h2 style="text-align: center; margin-bottom: 3rem;">Pourquoi choisir Salt & Pepper ?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div class="card" style="text-align: center; padding: 2rem;">
                <div style="width: 60px; height: 60px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem; color: var(--accent);">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 style="margin-bottom: 0.5rem;">Rendez-vous en Ligne</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Réservez vos consultations 24/7 en quelques clics.</p>
            </div>

            <div class="card" style="text-align: center; padding: 2rem;">
                <div style="width: 60px; height: 60px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem; color: var(--accent);">
                    <i class="fas fa-user-md"></i>
                </div>
                <h3 style="margin-bottom: 0.5rem;">Praticiens Qualifiés</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Accédez à un réseau de médecins expérimentés.</p>
            </div>

            <div class="card" style="text-align: center; padding: 2rem;">
                <div style="width: 60px; height: 60px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem; color: var(--accent);">
                    <i class="fas fa-file-medical"></i>
                </div>
                <h3 style="margin-bottom: 0.5rem;">Dossier Médical</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Centralisez vos informations de santé en toute sécurité.</p>
            </div>

            <div class="card" style="text-align: center; padding: 2rem;">
                <div style="width: 60px; height: 60px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem; color: var(--accent);">
                    <i class="fas fa-comments"></i>
                </div>
                <h3 style="margin-bottom: 0.5rem;">Forum Médical</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Posez vos questions et recevez des réponses d'experts.</p>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="reveal card" style="text-align: center; padding: 3rem; background: linear-gradient(135deg, var(--gray-100), var(--white));">
        <h2 style="margin-bottom: 1rem;">Prêt à commencer ?</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 1.1rem;">Rejoignez des milliers d'utilisateurs qui font confiance à Salt & Pepper pour leur santé.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?= e(basePath()) ?>/register" class="btn btn-primary" style="padding: 1rem 2rem;">S'inscrire gratuitement</a>
            <a href="<?= e(basePath()) ?>/search" class="btn btn-outline" style="padding: 1rem 2rem;">Trouver un médecin</a>
        </div>
    </div>
</div>
