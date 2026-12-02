<div class="container" style="padding: 2rem 0;">
    <div class="reveal">
        <h1 style="margin-bottom: 2rem;">Chronologie Médicale</h1>
        
        <?php if (empty($events)): ?>
            <div class="card" style="padding: 3rem; text-align: center;">
                <p style="color: var(--text-muted);">Aucun événement médical enregistré.</p>
            </div>
        <?php else: ?>
            <div style="position: relative; padding-left: 2rem;">
                <!-- Timeline Line -->
                <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 2px; background: var(--gray-200);"></div>
                
                <?php foreach ($events as $event): ?>
                    <div class="card reveal" style="margin-bottom: 1.5rem; margin-left: 1.5rem; position: relative;">
                        <!-- Timeline Dot -->
                        <div style="position: absolute; left: -2.65rem; top: 1.5rem; width: 12px; height: 12px; border-radius: 50%; background: 
                            <?php 
                            if ($event['type'] === 'appointment') echo 'var(--accent)';
                            elseif ($event['type'] === 'prescription') echo '#10b981';
                            else echo '#f59e0b';
                            ?>;
                            border: 3px solid white; box-shadow: 0 0 0 1px var(--gray-200);"></div>
                        
                        <div style="padding: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <span style="background: 
                                        <?php 
                                        if ($event['type'] === 'appointment') echo '#eff6ff; color: #1d4ed8';
                                        elseif ($event['type'] === 'prescription') echo '#f0fdf4; color: #166534';
                                        else echo '#fff7ed; color: #9a3412';
                                        ?>;
                                        padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 600;">
                                        <?php 
                                        if ($event['type'] === 'appointment') echo 'RDV';
                                        elseif ($event['type'] === 'prescription') echo 'Ordonnance';
                                        else echo 'Document';
                                        ?>
                                    </span>
                                    <?php if ($event['status']): ?>
                                        <span style="font-size: 0.75rem; color: var(--text-muted);">
                                            <?php echo htmlspecialchars($event['status']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span style="font-size: 0.875rem; color: var(--text-muted);">
                                    <?php echo date('d/m/Y H:i', strtotime($event['date'])); ?>
                                </span>
                            </div>
                            <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p style="color: var(--text-muted); margin: 0;"><?php echo htmlspecialchars($event['details']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
