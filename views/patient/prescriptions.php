<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Mes Ordonnances</h1>
                <p style="color: var(--text-muted);">Retrouvez l'historique de vos prescriptions médicales.</p>
            </div>
            <a href="<?= e(url('/dashboard/patient')) ?>" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <?php if (empty($prescriptions)): ?>
            <div class="card" style="text-align: center; padding: 4rem 2rem;">
                <div style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;">
                    <i class="fas fa-file-prescription"></i>
                </div>
                <h3>Aucune ordonnance</h3>
                <p style="color: var(--text-muted);">Vous n'avez pas encore d'ordonnances enregistrées.</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <?php foreach ($prescriptions as $p): ?>
                    <div class="card hover-card" style="display: grid; grid-template-columns: auto 1fr auto; gap: 1.5rem; align-items: center;">
                        <div style="width: 60px; height: 60px; background: var(--success-50); color: var(--success-600); border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                            <span style="font-size: 1.25rem; font-weight: 700; line-height: 1;"><?php echo date('d', strtotime($p['date_prescription'])); ?></span>
                            <span style="font-size: 0.75rem; text-transform: uppercase;"><?php echo date('M', strtotime($p['date_prescription'])); ?></span>
                        </div>
                        
                        <div>
                            <h3 style="font-size: 1.125rem; margin-bottom: 0.25rem;">Dr. <?php echo htmlspecialchars($p['medecin_prenom'] . ' ' . $p['medecin_nom']); ?></h3>
                            <div style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($p['specialite']); ?></div>
                            <div style="font-size: 0.875rem; color: var(--text-dark); background: var(--gray-50); padding: 0.75rem; border-radius: var(--radius-sm); border-left: 3px solid var(--success-500);">
                                <?php echo nl2br(htmlspecialchars($p['texte'])); ?>
                            </div>
                        </div>

                        <div style="display: flex; gap: 0.5rem; flex-direction: column;">
                            <button onclick="window.print()" class="btn btn-outline btn-sm">
                                <i class="fas fa-print" style="margin-right: 0.5rem;"></i> Imprimer
                            </button>
                            <button onclick="generatePDF(<?php echo htmlspecialchars(json_encode($p)); ?>)" class="btn btn-primary btn-sm">
                                <i class="fas fa-file-pdf" style="margin-right: 0.5rem;"></i> PDF
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- PDF Template -->
<?php include __DIR__ . '/prescription_pdf_template.php'; ?>

<!-- html2pdf.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function generatePDF(data) {
    // Populate template
    document.getElementById('pdf-id').textContent = data.id.toString().padStart(6, '0');
    document.getElementById('pdf-date').textContent = new Date(data.date_prescription).toLocaleDateString('fr-FR');
    document.getElementById('pdf-doctor-name').textContent = 'Dr. ' + data.medecin_prenom + ' ' + data.medecin_nom;
    document.getElementById('pdf-doctor-specialty').textContent = data.specialite;
    document.getElementById('pdf-doctor-address').textContent = data.adresse_cabinet || 'Adresse non renseignée';
    document.getElementById('pdf-patient-name').textContent = <?php echo json_encode(trim(($patient['prenom'] ?? '') . ' ' . ($patient['nom'] ?? '')), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    document.getElementById('pdf-content').textContent = data.texte;

    const element = document.getElementById('pdf-template').firstElementChild;
    const opt = {
        margin: 0,
        filename: 'ordonnance_' + data.id + '.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    // Show template temporarily (clone it)
    const clone = element.cloneNode(true);
    clone.style.display = 'block';
    
    // Generate
    html2pdf().set(opt).from(clone).save();
}
</script>
