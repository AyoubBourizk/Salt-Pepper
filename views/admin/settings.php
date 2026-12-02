<div class="container" style="padding: 3rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Configuration Système</h1>
                <p style="color: var(--text-muted);">Gestion globale et maintenance de la plateforme.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/admin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <?php if (isset($_SESSION['flash_message'])): ?>
            <div style="background: <?php echo $_SESSION['flash_message']['type'] === 'success' ? '#f0fdf4' : '#fef2f2'; ?>; color: <?php echo $_SESSION['flash_message']['type'] === 'success' ? '#166534' : '#991b1b'; ?>; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                <!-- Flash Message Content -->
                <?php echo htmlspecialchars($_SESSION['flash_message']['message']); ?>
            </div>
            <?php unset($_SESSION['flash_message']); ?>
        <?php endif; ?>

        <!-- Tabs Navigation -->
        <?php $activeTab = $_GET['tab'] ?? 'general'; ?>
        <div style="display: flex; border-bottom: 1px solid var(--gray-200); margin-bottom: 2rem;">
            <a href="?tab=general" class="tab-link <?php echo $activeTab === 'general' ? 'active' : ''; ?>" style="padding: 1rem 1.5rem; text-decoration: none; color: <?php echo $activeTab === 'general' ? 'var(--primary)' : 'var(--text-muted)'; ?>; border-bottom: 2px solid <?php echo $activeTab === 'general' ? 'var(--primary)' : 'transparent'; ?>; font-weight: 500;">
                <i class="fas fa-sliders-h" style="margin-right: 0.5rem;"></i> Général
            </a>
            <a href="?tab=security" class="tab-link <?php echo $activeTab === 'security' ? 'active' : ''; ?>" style="padding: 1rem 1.5rem; text-decoration: none; color: <?php echo $activeTab === 'security' ? 'var(--primary)' : 'var(--text-muted)'; ?>; border-bottom: 2px solid <?php echo $activeTab === 'security' ? 'var(--primary)' : 'transparent'; ?>; font-weight: 500;">
                <i class="fas fa-shield-alt" style="margin-right: 0.5rem;"></i> Sécurité
            </a>
            <a href="?tab=logs" class="tab-link <?php echo $activeTab === 'logs' ? 'active' : ''; ?>" style="padding: 1rem 1.5rem; text-decoration: none; color: <?php echo $activeTab === 'logs' ? 'var(--primary)' : 'var(--text-muted)'; ?>; border-bottom: 2px solid <?php echo $activeTab === 'logs' ? 'var(--primary)' : 'transparent'; ?>; font-weight: 500;">
                <i class="fas fa-terminal" style="margin-right: 0.5rem;"></i> Logs Système
            </a>
        </div>

        <!-- Tab Content: General -->
        <?php if ($activeTab === 'general'): ?>
        <div class="card" style="max-width: 800px;">
            <form action="<?= e(url('/dashboard/admin/settings/update')) ?>" method="post">
                <?php echo csrfField(); ?>
                
                <div style="margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Informations Site</h3>
                    <div class="input-group">
                        <label class="input-label">Nom du Site</label>
                        <input type="text" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'Portail Médical'); ?>" class="input-field">
                    </div>
                    <div class="input-group">
                        <label class="input-label">Email de Contact</label>
                        <input type="email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? 'contact@example.com'); ?>" class="input-field">
                    </div>
                </div>

                <div style="margin-bottom: 2rem; padding-top: 2rem; border-top: 1px solid var(--gray-100);">
                    <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Rendez-vous</h3>
                    <div class="input-group">
                        <label class="input-label">Durée par défaut (minutes)</label>
                        <input type="number" name="default_duration" value="<?php echo htmlspecialchars($settings['default_duration'] ?? '30'); ?>" class="input-field" min="15" step="5">
                    </div>
                </div>

                <div style="margin-bottom: 2rem; padding-top: 2rem; border-top: 1px solid var(--gray-100);">
                    <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Maintenance</h3>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <input type="checkbox" name="maintenance_mode" id="maintenance_mode" <?php echo ($settings['maintenance_mode'] ?? false) ? 'checked' : ''; ?> style="width: 20px; height: 20px;">
                        <label for="maintenance_mode" style="margin: 0; font-weight: 500;">Activer le mode maintenance</label>
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 0.5rem;">
                        Si activé, seul les administrateurs pourront accéder au site. Les utilisateurs verront une page de maintenance.
                    </p>
                </div>

                <div style="text-align: right;">
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- Tab Content: Security -->
        <?php if ($activeTab === 'security'): ?>
        <div class="card" style="max-width: 800px;">
            <div style="margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem;">Politique de Sécurité</h3>
                
                <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <span style="font-weight: 600;">Authentification à 2 Facteurs (2FA)</span>
                        <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700;">ACTIVÉ (GLOBAL)</span>
                    </div>
                    <p style="font-size: 0.9rem; color: var(--text-muted);">La 2FA est activée par défaut pour tous les médecins et administrateurs.</p>
                </div>

                <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <span style="font-weight: 600;">Expiration de Session</span>
                        <span style="font-family: monospace;">60 minutes</span>
                    </div>
                    <p style="font-size: 0.9rem; color: var(--text-muted);">Les sessions inactives sont automatiquement déconnectées.</p>
                </div>
            </div>

            <div style="border-top: 1px solid var(--gray-200); padding-top: 2rem;">
                <h3 style="margin-bottom: 1rem; color: #ef4444;">Zone de Danger</h3>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border: 1px solid #fee2e2; background: #fef2f2; border-radius: 8px;">
                    <div>
                        <div style="font-weight: 600; color: #991b1b;">Purger les Logs</div>
                        <div style="font-size: 0.85rem; color: #b91c1c;">Supprimer définitivement l'historique des logs système.</div>
                    </div>
                    <button class="btn btn-outline" style="border-color: #ef4444; color: #ef4444;" onclick="alert('Fonctionnalité désactivée en mode démo.')">Purger</button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Tab Content: Logs -->
        <?php if ($activeTab === 'logs'): ?>
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Logs Système</h3>
            <div style="background: #1e1e1e; color: #4ade80; padding: 1.5rem; border-radius: 8px; font-family: 'Consolas', 'Monaco', monospace; font-size: 0.85rem; height: 500px; overflow-y: auto;">
                <?php if (empty($logs)): ?>
                    Aucun événement enregistré.
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <?php if (is_string($log)): ?>
                            <?= e($log) ?><br>
                        <?php else: ?>
                            [<?= e($log['created_at']) ?>] <?= e($log['event_type']) ?>
                            &mdash; <?= e($log['email'] ?? 'système') ?>
                            (<?= e($log['ip'] ?? '-') ?>)<br>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>
