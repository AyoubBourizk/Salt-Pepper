<?php
if (!isset($medecin)) {
    redirect('/dashboard/medecin');
    exit();
}
?>
<div class="container" style="padding: 4rem 0;">
    <!-- Welcome Section -->
    <div class="reveal" style="display: flex; justify-content: space-between; align-items: end; margin-bottom: 3rem;">
        <div>
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Dr. <?php echo htmlspecialchars($medecin['nom']); ?></h1>
            <p style="color: var(--text-muted); font-size: 1.125rem;">Voici votre planning d'aujourd'hui.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="<?= e(basePath()) ?>/dashboard/medecin/patients" class="btn btn-primary"><i class="fas fa-users" style="margin-right: 0.5rem;"></i> Mes Patients</a>
            <a href="<?= e(basePath()) ?>/dashboard/medecin/messages" class="btn btn-outline"><i class="fas fa-envelope" style="margin-right: 0.5rem;"></i> Messagerie</a>
            <a href="<?= e(basePath()) ?>/dashboard/medecin/disponibilites" class="btn btn-outline">Gérer mes disponibilités</a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="reveal delay-1" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 4rem;">
        <div class="card" style="padding: 1.5rem;">
            <div style="font-size: 3rem; font-weight: 700; line-height: 1; margin-bottom: 0.5rem;"><?php echo count($todayAppointments); ?></div>
            <div style="color: var(--text-muted); font-weight: 500;">Rendez-vous aujourd'hui</div>
        </div>
        <!-- Placeholder stats as controller doesn't provide them yet -->
        <div class="card" style="padding: 1.5rem;">
            <?php if (isset($nextAppointment) && $nextAppointment): ?>
                <div style="font-size: 1.5rem; font-weight: 700; line-height: 1.2; margin-bottom: 0.5rem;">
                    <?php echo date('d/m H:i', strtotime($nextAppointment['date_rdv'] . ' ' . $nextAppointment['heure_rdv'])); ?>
                </div>
                <div style="color: var(--text-muted); font-weight: 500;">
                    <?php echo htmlspecialchars($nextAppointment['patient_nom'] . ' ' . $nextAppointment['patient_prenom']); ?>
                </div>
            <?php else: ?>
                <div style="font-size: 3rem; font-weight: 700; line-height: 1; margin-bottom: 0.5rem;">--</div>
                <div style="color: var(--text-muted); font-weight: 500;">Prochain RDV</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pending Requests Section -->
    <?php if (!empty($pendingAppointments)): ?>
    <div class="reveal delay-1" style="margin-bottom: 3rem;">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem; color: #f59e0b; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-exclamation-circle"></i> Demandes en attente
        </h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
            <?php foreach ($pendingAppointments as $rdv): ?>
                <div class="card" style="padding: 1.5rem; border-left: 4px solid #f59e0b;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <div style="font-weight: 700; font-size: 1.125rem; margin-bottom: 0.25rem;">
                                <?php echo htmlspecialchars($rdv['patient_nom'] . ' ' . $rdv['patient_prenom']); ?>
                            </div>
                            <div style="color: var(--text-muted); font-size: 0.875rem;">
                                <?php echo htmlspecialchars($rdv['patient_email']); ?>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 700; color: var(--primary);">
                                <?php echo date('d/m', strtotime($rdv['date_rdv'])); ?>
                            </div>
                            <div style="font-size: 0.875rem; color: var(--text-muted);">
                                <?php echo date('H:i', strtotime($rdv['heure_rdv'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($rdv['motif'])): ?>
                        <div style="background: var(--gray-50); padding: 0.75rem; border-radius: var(--radius-sm); margin-bottom: 1.25rem; font-size: 0.875rem;">
                            <strong>Motif :</strong> <?php echo htmlspecialchars($rdv['motif']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; gap: 1rem;">
                        <form action="<?= e(basePath()) ?>/dashboard/medecin/rendezvous/confirm" method="POST" style="flex: 1;">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="id" value="<?php echo $rdv['id']; ?>">
                            <button type="submit" class="btn btn-primary" style="width: 100%; background: #10b981; border-color: #10b981;">
                                <i class="fas fa-check"></i> Confirmer
                            </button>
                        </form>
                        <form action="<?= e(basePath()) ?>/dashboard/medecin/rendezvous/cancel" method="POST" style="flex: 1;" onsubmit="return confirmCancel(this);">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="id" value="<?php echo $rdv['id']; ?>">
                            <input type="hidden" name="justification" class="cancel-reason">
                            <button type="submit" class="btn btn-outline" style="width: 100%; color: #ef4444; border-color: #ef4444;">
                                <i class="fas fa-times"></i> Refuser
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
        <!-- Today's Schedule -->
        <div>
            <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Planning du jour</h2>
            <?php if (empty($todayAppointments)): ?>
                <div class="card reveal delay-2" style="text-align: center; padding: 3rem;">
                    <div style="font-size: 2rem; color: var(--gray-300); margin-bottom: 1rem;"><i class="fas fa-coffee"></i></div>
                    <p style="color: var(--text-muted);">Aucun rendez-vous pour aujourd'hui.</p>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php foreach ($todayAppointments as $rdv): ?>
                        <div class="card reveal delay-2" style="padding: 1.5rem; display: flex; gap: 1.5rem; align-items: center;">
                            <div style="font-size: 1.25rem; font-weight: 700; color: var(--accent); min-width: 80px;">
                                <?php echo date('H:i', strtotime($rdv['heure_rdv'])); ?>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 1.125rem; margin-bottom: 0.25rem;">
                                    <?php echo htmlspecialchars($rdv['patient_nom'] . ' ' . $rdv['patient_prenom']); ?>
                                </div>
                                <div style="color: var(--text-muted); font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($rdv['motif'] ?: 'Consultation standard'); ?>
                                </div>
                            </div>
                            <div>
                                <?php if (!empty($rdv['teleconsultation_enabled']) && !empty($rdv['teleconsultation_token'])): ?>
                                    <a href="<?= e(url('/teleconsultation?id=' . (int) $rdv['id'] . '&token=' . urlencode((string) $rdv['teleconsultation_token']))) ?>" rel="noopener" class="btn btn-primary btn-sm" target="_blank" style="margin-bottom: 0.5rem; display: block;">
                                        <i class="fas fa-video"></i> Rejoindre
                                    </a>
                                <?php endif; ?>
                                    <form action="<?= e(basePath()) ?>/dashboard/medecin/rendezvous/cancel" method="POST" style="display: inline-block;" onsubmit="return confirmCancel(this);">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="id" value="<?php echo $rdv['id']; ?>">
                                        <input type="hidden" name="justification" class="cancel-reason">
                                        <button type="submit" class="btn btn-outline btn-sm" style="color: #ef4444; border-color: #ef4444; margin-bottom: 0.5rem;" title="Annuler">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
                                    <a href="<?= e(url('/rendezvous/' . (int) $rdv['id'])) ?>" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Détails</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Availability View -->
        <div>
            <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Disponibilités</h2>
            <div class="card reveal delay-3">
                <?php if (empty($disponibilites)): ?>
                    <p style="color: var(--text-muted); font-size: 0.875rem;">Aucune disponibilité configurée.</p>
                <?php else: ?>
                    <ul style="list-style: none;">
                        <?php foreach (array_slice($disponibilites, 0, 5) as $dispo): ?>
                            <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100); last-child: border-bottom: none;">
                                <div style="font-weight: 600; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <?php echo htmlspecialchars($dispo['jour_semaine'] ?: $dispo['date_specifique']); ?>
                                </div>
                                <div style="color: var(--text-muted); font-size: 0.875rem;">
                                    <?php echo date('H:i', strtotime($dispo['heure_debut'])) . ' - ' . date('H:i', strtotime($dispo['heure_fin'])); ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="margin-top: 1.5rem; text-align: center;">
                        <a href="<?= e(basePath()) ?>/dashboard/medecin/disponibilites" style="color: var(--accent); font-weight: 600; font-size: 0.875rem;">Voir tout</a>
                        </div>

    <!-- Analytics Section -->
    <div class="reveal delay-4" style="margin-top: 4rem;">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Statistiques</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="card" style="padding: 1.5rem;">
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem;">Rendez-vous par mois</h3>
                <canvas id="appointmentsChart"></canvas>
            </div>
            <div class="card" style="padding: 1.5rem;">
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem;">Distribution des statuts</h3>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('<?= e(basePath()) ?>/api/medecin_stats.php')
        .then(response => response.json())
        .then(data => {
            // Appointments Chart
            const ctxApp = document.getElementById('appointmentsChart').getContext('2d');
            new Chart(ctxApp, {
                type: 'line',
                data: {
                    labels: data.appointments_per_month.map(item => item.month),
                    datasets: [{
                        label: 'Rendez-vous',
                        data: data.appointments_per_month.map(item => item.count),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } }
                }
            });

            // Status Chart
            const ctxStatus = document.getElementById('statusChart').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: data.status_distribution.map(item => item.statut),
                    datasets: [{
                        data: data.status_distribution.map(item => item.count),
                        backgroundColor: ['#2563eb', '#10b981', '#ef4444', '#f59e0b']
                    }]
                },
                options: {
                    responsive: true
                }
            });
        });
});
</script>
<!-- Custom Cancel Modal -->
<div id="cancelModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; opacity: 0; transition: opacity 0.3s;">
    <div style="background: white; padding: 2rem; border-radius: var(--radius-md); width: 90%; max-width: 500px; transform: translateY(-20px); transition: transform 0.3s; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Confirmer l'annulation</h3>
        <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Veuillez indiquer la raison de cette annulation. Cette information sera transmise au patient.</p>
        
        <textarea id="cancelReasonInput" style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-200); border-radius: var(--radius-sm); min-height: 100px; margin-bottom: 1.5rem; resize: vertical;" placeholder="Ex: Urgence médicale, imprévu..."></textarea>
        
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
