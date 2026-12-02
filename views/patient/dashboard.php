<?php
if (!isset($patient)) {
    redirect('/dashboard/patient');
    exit();
}

// Calcul de l'âge
$age = 'N/A';
if (!empty($patient['date_naissance'])) {
    $dob = new DateTime($patient['date_naissance']);
    $now = new DateTime();
    $age = $now->diff($dob)->y . ' ans';
}
?>
<div class="container" style="padding: 3rem 0;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Header -->
        <div class="reveal" style="margin-bottom: 2.5rem; text-align: center;">
            <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Mon Espace Santé</h1>
            <p style="color: var(--text-muted);">Bienvenue, <?php echo htmlspecialchars($patient['prenom']); ?>.</p>
            <div style="font-size: 0.875rem; color: var(--text-muted); margin-top: 0.5rem;"><?php echo date('d F Y'); ?></div>
        </div>

        <!-- Two Column Layout -->
        <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2.5rem; margin: 0 auto;">
            
            <!-- Left Sidebar: Medical Info & Services -->
            <div>
                <!-- Medical Info Card -->
                <div class="card reveal" style="padding: 1.5rem; background: linear-gradient(135deg, var(--accent) 0%, var(--gray-800) 100%); color: white; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1rem; margin-bottom: 1.5rem; opacity: 0.9;">Profil Médical</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                        <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: var(--radius-md);">
                            <div style="font-size: 0.75rem; opacity: 0.7; margin-bottom: 0.25rem;">Âge</div>
                            <div style="font-size: 1.25rem; font-weight: 700;"><?php echo $age; ?></div>
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: var(--radius-md);">
                            <div style="font-size: 0.75rem; opacity: 0.7; margin-bottom: 0.25rem;">Groupe</div>
                            <div style="font-size: 1.25rem; font-weight: 700;"><?php echo htmlspecialchars($medical_info['groupe_sanguin'] ?? '--'); ?></div>
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: var(--radius-md);">
                            <div style="font-size: 0.75rem; opacity: 0.7; margin-bottom: 0.25rem;">Médecin</div>
                            <div style="font-size: 0.875rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($medical_info['medecin_traitant'] ?? '--'); ?></div>
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: var(--radius-md); grid-column: span 2;">
                            <div style="font-size: 0.75rem; opacity: 0.7; margin-bottom: 0.25rem;">Allergies</div>
                            <div style="font-size: 0.875rem; font-weight: 500;"><?php echo htmlspecialchars($medical_info['allergies'] ?? 'Aucune connue'); ?></div>
                        </div>
                    </div>
                    
                    <!-- New Features Links -->
                    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.2);">
                        <h4 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 1rem; opacity: 0.9; text-transform: uppercase;">Services</h4>
                        <a href="<?= e(basePath()) ?>/dashboard/patient/timeline" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; color: white; text-decoration: none; border-radius: var(--radius-sm); transition: background 0.2s;">
                            <i class="fas fa-stream"></i> Chronologie
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/patient/waitlist" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; color: white; text-decoration: none; border-radius: var(--radius-sm); transition: background 0.2s;">
                            <i class="fas fa-clock"></i> Liste d'attente
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/patient/symptoms" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; color: white; text-decoration: none; border-radius: var(--radius-sm); transition: background 0.2s;">
                            <i class="fas fa-stethoscope"></i> Vérifier symptômes
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/patient/vaccinations" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; color: white; text-decoration: none; border-radius: var(--radius-sm); transition: background 0.2s;">
                            <i class="fas fa-syringe"></i> Vaccinations
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/patient/family" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; color: white; text-decoration: none; border-radius: var(--radius-sm); transition: background 0.2s;">
                            <i class="fas fa-users"></i> Famille
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column: Main Content -->
            <div style="display: flex; flex-direction: column; gap: 2rem;">
                
                <!-- Quick Actions Banner -->
                <!-- Quick Actions Banner -->
                <div class="card reveal delay-1" style="background: linear-gradient(135deg, var(--gray-100) 0%, var(--white) 100%); border-color: var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 2rem;">
                    <div>
                        <h3 style="margin-bottom: 0.5rem;">Prendre un rendez-vous</h3>
                        <p style="color: var(--text-muted); margin-bottom: 0;">Consultez les disponibilités de nos médecins.</p>
                    </div>
                    <a href="<?= e(basePath()) ?>/rendezvous/new" class="btn btn-primary animate-pulse">
                        <i class="fas fa-plus" style="margin-right: 0.5rem;"></i> Nouveau RDV
                    </a>
                </div>

                <!-- Upcoming Appointments -->
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h2 style="font-size: 1.25rem; margin: 0;">Prochains Rendez-vous</h2>
                        <span style="background: var(--accent); color: var(--white); padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 600;"><?php echo count($upcomingAppointments); ?> à venir</span>
                    </div>

                    <?php if (empty($upcomingAppointments)): ?>
                        <div class="card reveal delay-2" style="text-align: center; padding: 4rem 2rem; border-style: dashed;">
                            <div style="font-size: 3rem; color: var(--gray-200); margin-bottom: 1rem;"><i class="far fa-calendar-check"></i></div>
                            <h4 style="margin-bottom: 0.5rem;">Aucun rendez-vous prévu</h4>
                            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Vous n'avez pas de consultation à venir pour le moment.</p>
                            <a href="<?= e(basePath()) ?>/rendezvous/new" class="btn btn-outline btn-sm">Prendre rendez-vous</a>
                        </div>
                    <?php else: ?>
                        <div style="display: grid; gap: 1rem;">
                            <?php foreach ($upcomingAppointments as $rdv): ?>
                                <div class="card reveal delay-2" style="display: flex; align-items: center; padding: 1.5rem; transition: transform 0.2s;">
                                    <div style="background: var(--gray-100); width: 60px; height: 60px; border-radius: var(--radius-md); display: flex; flex-direction: column; align-items: center; justify-content: center; margin-right: 1.5rem; flex-shrink: 0;">
                                        <span style="font-weight: 700; font-size: 1.25rem; color: var(--accent); line-height: 1;"><?php echo date('d', strtotime($rdv['date_rdv'])); ?></span>
                                        <span style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted);"><?php echo date('M', strtotime($rdv['date_rdv'])); ?></span>
                                    </div>
                                    <div style="flex: 1;">
                                        <h4 style="margin-bottom: 0.25rem;">Dr. <?php echo htmlspecialchars($rdv['medecin_nom']); ?></h4>
                                        <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($rdv['specialite']); ?></p>
                                        <div style="font-size: 0.875rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="far fa-clock" style="color: var(--text-muted);"></i> <?php echo date('H:i', strtotime($rdv['heure_rdv'])); ?>
                                        </div>
                                    </div>
                                    <div style="text-align: right; display: flex; flex-direction: column; gap: 0.5rem; align-items: flex-end;">
                                        <?php if (!empty($rdv['teleconsultation_enabled']) && !empty($rdv['teleconsultation_token'])): ?>
                                            <a href="<?= e(url('/teleconsultation?id=' . (int) $rdv['id'] . '&token=' . urlencode((string) $rdv['teleconsultation_token']))) ?>" rel="noopener" class="btn btn-primary btn-sm" target="_blank">
                                                <i class="fas fa-video"></i> Rejoindre
                                            </a>
                                        <?php endif; ?>
                                        <div style="display: flex; gap: 0.5rem;">
                                            <form action="<?= e(basePath()) ?>/dashboard/patient/appointment/cancel" method="POST" onsubmit="return confirmCancel(this);">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="id" value="<?php echo $rdv['id']; ?>">
                                                <input type="hidden" name="justification" class="cancel-reason">
                                                <button type="submit" class="btn btn-outline" style="font-size: 0.875rem; padding: 0.5rem 1rem; color: #ef4444; border-color: #ef4444;" title="Annuler">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                            <a href="<?= e(url('/rendezvous/' . (int) $rdv['id'])) ?>" class="btn btn-outline" style="font-size: 0.875rem; padding: 0.5rem 1rem;">Détails</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Documents / History Grid -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <!-- Recent Documents -->
                    <div>
                        <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Documents récents</h2>
                        <div class="card reveal delay-3" style="padding: 0;">
                            <div style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--gray-100); display: flex; align-items: center; gap: 1rem;">
                                <i class="fas fa-file-medical" style="color: var(--gray-400);"></i>
                                <div style="flex: 1;">
                                    <div style="font-size: 0.875rem; font-weight: 500;">Ordonnance - Dr. Smith</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">Il y a 2 mois</div>
                                </div>
                                <i class="fas fa-download" style="color: var(--gray-300); cursor: pointer;"></i>
                            </div>
                            <div style="padding: 1rem 1.5rem; display: flex; align-items: center; gap: 1rem;">
                                <i class="fas fa-file-alt" style="color: var(--gray-400);"></i>
                                <div style="flex: 1;">
                                    <div style="font-size: 0.875rem; font-weight: 500;">Compte rendu consultation</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">Il y a 6 mois</div>
                                </div>
                                <i class="fas fa-download" style="color: var(--gray-300); cursor: pointer;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- History Preview -->
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                            <h2 style="font-size: 1.25rem; margin: 0;">Historique</h2>
                            <a href="#" style="font-size: 0.875rem; color: var(--accent); font-weight: 500;">Tout voir</a>
                        </div>
                        <?php if (empty($pastAppointments)): ?>
                            <p style="color: var(--text-muted); font-size: 0.875rem;">Aucun historique.</p>
                        <?php else: ?>
                            <div class="card reveal delay-3" style="padding: 0;">
                                <?php foreach (array_slice($pastAppointments, 0, 3) as $rdv): ?>
                                    <div style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--gray-100); display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <div style="font-size: 0.875rem; font-weight: 500;">Dr. <?php echo htmlspecialchars($rdv['medecin_nom']); ?></div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo date('d/m/Y', strtotime($rdv['date_rdv'])); ?></div>
                                        </div>
                                        <span style="font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.5rem; border-radius: 4px; background: var(--gray-100); color: var(--text-muted);">
                                            <?php echo htmlspecialchars($rdv['statut']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

    </div>
</div>
<!-- Custom Cancel Modal -->
<div id="cancelModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; opacity: 0; transition: opacity 0.3s;">
    <div style="background: white; padding: 2rem; border-radius: var(--radius-md); width: 90%; max-width: 500px; transform: translateY(-20px); transition: transform 0.3s; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Confirmer l'annulation</h3>
        <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Veuillez indiquer la raison de cette annulation. Le médecin en sera informé.</p>
        
        <textarea id="cancelReasonInput" style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-200); border-radius: var(--radius-sm); min-height: 100px; margin-bottom: 1.5rem; resize: vertical;" placeholder="Ex: Empêchement personnel, changement de programme..."></textarea>
        
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <button onclick="closeCancelModal()" class="btn btn-outline" style="border: none;">Annuler</button>
            <button onclick="submitCancelModal()" class="btn btn-primary" style="background: #ef4444; border-color: #ef4444;">Confirmer l'annulation</button>
        </div>
    </div>
</div>

<script>
let currentCancelForm = null;
const modal = document.getElementById('cancelModal');
const modalContent = modal.querySelector('div');
const reasonInput = document.getElementById('cancelReasonInput');

function confirmCancel(form) {
    currentCancelForm = form;
    reasonInput.value = ''; // Reset
    modal.style.display = 'flex';
    // Small delay for transition
    setTimeout(() => {
        modal.style.opacity = '1';
        modalContent.style.transform = 'translateY(0)';
    }, 10);
    return false; // Prevent immediate submission
}

function closeCancelModal() {
    modal.style.opacity = '0';
    modalContent.style.transform = 'translateY(-20px)';
    setTimeout(() => {
        modal.style.display = 'none';
        currentCancelForm = null;
    }, 300);
}

function submitCancelModal() {
    if (!currentCancelForm) return;
    
    const reason = reasonInput.value.trim();
    if (reason === "") {
        alert("Le motif est obligatoire.");
        return;
    }
    
    currentCancelForm.querySelector('.cancel-reason').value = reason;
    currentCancelForm.submit();
    closeCancelModal();
}

// Close on click outside
modal.addEventListener('click', (e) => {
    if (e.target === modal) closeCancelModal();
});
</script>
