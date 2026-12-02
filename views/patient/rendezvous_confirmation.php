<div class="container" style="padding: 4rem 0;">
    <div style="max-width: 700px; margin: 0 auto;">
        <!-- Success Icon -->
        <div class="reveal" style="text-align: center; margin-bottom: 2rem;">
            <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
                <i class="fas fa-check" style="font-size: 4rem; color: white;"></i>
            </div>
            <h1 style="font-size: 2.25rem; margin-bottom: 0.5rem; color: #059669;">Rendez-vous confirmé !</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Votre demande a été envoyée avec succès</p>
        </div>

        <!-- Appointment Details Card -->
        <div class="card reveal delay-1" style="margin-bottom: 2rem; padding: 0; overflow: hidden;">
            <div style="background: linear-gradient(135deg, var(--accent), var(--gray-800)); color: white; padding: 1.5rem;">
                <h3 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-calendar-check"></i>
                    Détails du rendez-vous
                </h3>
            </div>
            
            <div style="padding: 2rem;">
                <div style="display: grid; gap: 1.5rem;">
                    <!-- Doctor -->
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--gray-100); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-user-md" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.25rem;">Praticien</div>
                            <div style="font-weight: 600; font-size: 1.15rem;">Dr. <?php echo htmlspecialchars($appointment['medecin_nom']); ?></div>
                            <div style="color: var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($appointment['specialite']); ?></div>
                        </div>
                    </div>

                    <div style="border-top: 1px solid var(--gray-100);"></div>

                    <!-- Date & Time -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div style="display: flex; align-items: start; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--gray-100); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="far fa-calendar" style="font-size: 1.5rem; color: var(--accent);"></i>
                            </div>
                            <div>
                                <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.25rem;">Date</div>
                                <div style="font-weight: 600; font-size: 1.1rem;">
                                    <?php 
                                    $date = new DateTime($appointment['date']);
                                    echo $date->format('d/m/Y');
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; align-items: start; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--gray-100); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="far fa-clock" style="font-size: 1.5rem; color: var(--accent);"></i>
                            </div>
                            <div>
                                <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.25rem;">Heure</div>
                                <div style="font-weight: 600; font-size: 1.1rem;"><?php echo htmlspecialchars($appointment['heure']); ?></div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($appointment['motif'])): ?>
                        <div style="border-top: 1px solid var(--gray-100);"></div>
                        
                        <!-- Motif -->
                        <div style="display: flex; align-items: start; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--gray-100); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-notes-medical" style="font-size: 1.5rem; color: var(--accent);"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.25rem;">Motif de consultation</div>
                                <div style="color: var(--text-main); line-height: 1.6;"><?php echo nl2br(htmlspecialchars($appointment['motif'])); ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Information Card -->
        <div class="card reveal delay-2" style="background: #eff6ff; border-color: #3b82f6; margin-bottom: 2rem;">
            <div style="display: flex; gap: 1rem;">
                <div style="flex-shrink: 0;">
                    <i class="fas fa-info-circle" style="font-size: 1.5rem; color: #3b82f6;"></i>
                </div>
                <div>
                    <h4 style="margin-bottom: 0.5rem; color: #1e40af;">Prochaines étapes</h4>
                    <ul style="margin: 0; padding-left: 1.25rem; color: #1e3a8a; line-height: 1.8;">
                        <li>Vous recevrez un email de confirmation à l'adresse enregistrée</li>
                        <li>Le médecin validera votre demande dans les plus brefs délais</li>
                        <li>Une notification vous sera envoyée dès la validation</li>
                        <li>Vous pourrez suivre l'état de votre rendez-vous dans votre tableau de bord</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="reveal delay-3" style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="<?= e(basePath()) ?>/dashboard/patient" class="btn btn-primary" style="flex: 1; min-width: 200px;">
                <i class="fas fa-th-large"></i> Retour au tableau de bord
            </a>
            <a href="<?= e(basePath()) ?>/rendezvous/new" class="btn btn-outline" style="flex: 1; min-width: 200px;">
                <i class="fas fa-plus"></i> Prendre un autre RDV
            </a>
        </div>
    </div>
</div>

<style>
@keyframes scaleIn {
    from {
        transform: scale(0);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}
</style>
