<div class="container" style="padding: 3rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="margin-bottom: 0.5rem;">Santé du Système</h1>
            <p style="color: var(--text-muted);">Indicateurs techniques et état des services.</p>
        </div>
        <a href="<?= e(basePath()) ?>/dashboard/admin" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <!-- DB Stats -->
        <div class="card" style="text-align: center; padding: 2rem;">
            <div style="width: 60px; height: 60px; background: #e0f2fe; color: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">
                <i class="fas fa-database"></i>
            </div>
            <h3 style="margin-bottom: 0.5rem;">Base de Données</h3>
            <div style="font-size: 2rem; font-weight: 700; color: var(--accent);"><?php echo $stats['db_size_mb']; ?> MB</div>
            <p style="font-size: 0.9rem; color: var(--text-muted);">Taille totale utilisée</p>
        </div>

        <!-- PHP Version -->
        <div class="card" style="text-align: center; padding: 2rem;">
            <div style="width: 60px; height: 60px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">
                <i class="fab fa-php"></i>
            </div>
            <h3 style="margin-bottom: 0.5rem;">Version PHP</h3>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--accent);"><?php echo $stats['php_version']; ?></div>
            <p style="font-size: 0.9rem; color: var(--text-muted);"><?php echo htmlspecialchars($stats['server']); ?></p>
        </div>

        <!-- Error Log -->
        <div class="card" style="text-align: center; padding: 2rem;">
            <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 style="margin-bottom: 0.5rem;">Logs d'Erreurs</h3>
            <div style="font-size: 2rem; font-weight: 700; color: var(--accent);"><?php echo $stats['error_log_size']; ?></div>
            <p style="font-size: 0.9rem; color: var(--text-muted);">Taille du fichier log</p>
            <button class="btn btn-sm btn-outline" style="margin-top: 1rem;">Voir les logs</button>
        </div>
    </div>
    
    <div class="card" style="padding: 2rem;">
        <h3 style="margin-bottom: 1.5rem;">État des Services</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-100);">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 12px; height: 12px; background: #22c55e; border-radius: 50%;"></div>
                    <strong>Base de Données</strong>
                </div>
                <span style="color: #22c55e; font-weight: 500;">Opérationnel</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-100);">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 12px; height: 12px; background: #22c55e; border-radius: 50%;"></div>
                    <strong>Serveur Web</strong>
                </div>
                <span style="color: #22c55e; font-weight: 500;">Opérationnel</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 12px; height: 12px; background: #eab308; border-radius: 50%;"></div>
                    <strong>Envoi d'Emails</strong>
                </div>
                <span style="color: #eab308; font-weight: 500;">Simulation (Log)</span>
            </div>
        </div>
    </div>
</div>
