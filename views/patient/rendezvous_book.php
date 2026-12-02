<div class="container" style="padding: 4rem 0;">
    <div style="max-width: 800px; margin: 0 auto;">
        <!-- Back Button -->
        <div style="margin-bottom: 2rem;">
            <a href="<?= e(basePath()) ?>/rendezvous/new?specialite=<?php echo urlencode($medecin['specialite']); ?>" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Retour aux médecins
            </a>
        </div>

        <!-- Doctor Info Card -->
        <div class="card reveal" style="margin-bottom: 2rem; padding: 0; overflow: hidden;">
            <div style="display: flex; align-items: stretch; flex-wrap: wrap;">
                <!-- Avatar -->
                <div style="width: 160px; background: linear-gradient(135deg, var(--accent), var(--gray-400)); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <div style="width: 100px; height: 100px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; color: var(--accent);">
                        <?php echo strtoupper(substr($medecin['prenom'], 0, 1) . substr($medecin['nom'], 0, 1)); ?>
                    </div>
                </div>
                
                <!-- Info -->
                <div style="flex: 1; padding: 2rem; min-width: 300px;">
                    <h2 style="margin-bottom: 0.5rem; font-size: 1.75rem;">
                        Dr. <?php echo htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']); ?>
                    </h2>
                    <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); margin-bottom: 1rem;">
                        <i class="fas fa-briefcase-medical" style="color: var(--accent);"></i>
                        <span style="font-size: 1.05rem;"><?php echo htmlspecialchars($medecin['specialite']); ?></span>
                    </div>
                    
                    <?php if (!empty($medecin['description'])): ?>
                        <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 1rem;">
                            <?php echo htmlspecialchars($medecin['description']); ?>
                        </p>
                    <?php endif; ?>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem;">
                        <?php if (!empty($medecin['adresse_cabinet'])): ?>
                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.9rem;">
                                <i class="fas fa-map-marker-alt" style="color: var(--accent);"></i>
                                <?php echo htmlspecialchars($medecin['adresse_cabinet']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($medecin['telephone'])): ?>
                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.9rem;">
                                <i class="fas fa-phone" style="color: var(--accent);"></i>
                                <?php echo htmlspecialchars($medecin['telephone']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($medecin['tarif_consultation'])): ?>
                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.9rem;">
                                <i class="fas fa-money-bill-wave" style="color: var(--accent);"></i>
                                <?php echo number_format($medecin['tarif_consultation'], 0); ?> DH / consultation
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="card reveal delay-1" style="padding: 2rem;">
            <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-calendar-plus" style="color: var(--accent);"></i>
                Confirmer votre rendez-vous
            </h3>
            
            <form action="<?= e(basePath()) ?>/dashboard/patient/appointment" method="POST" onsubmit="showLoader(this.querySelector('button[type=submit]'))">
                <?php echo csrfField(); ?>
                <input type="hidden" name="id_medecin" value="<?php echo $medecin['id']; ?>">
                
                <?php if (!empty($familyMembers)): ?>
                <div class="input-group" style="margin-bottom: 1.25rem;">
                    <label for="id_patient" class="input-label">
                        <i class="fas fa-user-friends"></i> Pour qui est ce rendez-vous ?
                    </label>
                    <select name="id_patient" id="id_patient" class="input-field" style="font-size: 1rem; padding: 0.875rem;">
                        <option value="<?php echo $patient['id']; ?>">Pour moi-même (<?php echo htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']); ?>)</option>
                        <?php foreach ($familyMembers as $member): ?>
                            <option value="<?php echo $member['id']; ?>">
                                <?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?> (<?php echo ucfirst($member['relationship']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.5rem;">
                    <div class="input-group">
                        <label for="date_rdv" class="input-label">
                            <i class="far fa-calendar"></i> Date souhaitée *
                        </label>
                        <input type="date" name="date_rdv" id="date_rdv" class="input-field" required min="<?php echo date('Y-m-d'); ?>" style="font-size: 1rem; padding: 0.875rem;">
                    </div>
                    
                    <div class="input-group">
                        <label for="heure_rdv" class="input-label">
                            <i class="far fa-clock"></i> Heure souhaitée *
                        </label>
                        <input type="time" name="heure_rdv" id="heure_rdv" class="input-field" required style="font-size: 1rem; padding: 0.875rem;">
                    </div>
                </div>
                
                <div class="input-group" style="margin-bottom: 2rem;">
                    <label for="motif" class="input-label">
                        <i class="fas fa-notes-medical"></i> Motif de consultation
                    </label>
                    <textarea name="motif" id="motif" class="input-field" rows="5" placeholder="Décrivez brièvement le motif de votre consultation..." style="font-size: 1rem; padding: 0.875rem;"></textarea>
                    <small style="color: var(--text-muted); font-size: 0.875rem; margin-top: 0.5rem; display: block;">
                        <i class="fas fa-info-circle"></i> Cette information aide le médecin à mieux préparer votre consultation
                    </small>
                </div>
                
                <div style="background: var(--gray-100); padding: 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">
                        <i class="fas fa-info-circle" style="color: var(--accent);"></i>
                        <strong>Information importante</strong>
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin: 0; line-height: 1.5;">
                        Votre demande de rendez-vous sera envoyée au médecin. Vous recevrez une confirmation par email une fois validée.
                    </p>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <a href="<?= e(basePath()) ?>/rendezvous/new?specialite=<?php echo urlencode($medecin['specialite']); ?>" class="btn btn-outline" style="flex: 1;">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-primary" style="flex: 2;">
                        <i class="fas fa-check"></i> Confirmer le rendez-vous
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
