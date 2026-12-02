<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="margin-bottom: 2rem;">
            <a href="<?= e(url($_SESSION['role'] === 'medecin' ? '/dashboard/medecin' : '/dashboard/patient')) ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>

        <div class="card" style="padding: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
                <div>
                    <h1 style="margin-bottom: 0.5rem;">Détails du Rendez-vous</h1>
                    <div style="color: var(--text-muted);">
                        <?php if ($_SESSION['role'] === 'patient'): ?>
                            Avec Dr. <?php echo htmlspecialchars($rdv['medecin_prenom'] . ' ' . $rdv['medecin_nom']); ?>
                        <?php else: ?>
                            Avec <?php echo htmlspecialchars($rdv['patient_prenom'] . ' ' . $rdv['patient_nom']); ?>
                        <?php endif; ?>
                    </div>
                </div>
                <span style="padding: 0.5rem 1rem; border-radius: 100px; font-weight: 600; background: var(--gray-100);">
                    <?php echo htmlspecialchars($rdv['statut']); ?>
                </span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <h3 style="margin-bottom: 1rem;">Informations</h3>
                    <p><strong>Date:</strong> <?php echo date('d/m/Y', strtotime($rdv['date_rdv'])); ?></p>
                    <p><strong>Heure:</strong> <?php echo date('H:i', strtotime($rdv['heure_rdv'])); ?></p>
                    <p><strong>Motif:</strong> <?php echo htmlspecialchars($rdv['motif'] ?: 'Non spécifié'); ?></p>
                    <?php if (!empty($rdv['notes'])): ?>
                        <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($rdv['notes'])); ?></p>
                    <?php endif; ?>
                </div>
                
                <?php $isUpcoming = in_array($rdv['statut'], ['en_attente', 'confirme'], true); ?>
                <?php if (!empty($rdv['teleconsultation_enabled']) && !empty($rdv['teleconsultation_token']) && $isUpcoming): ?>
                    <div>
                        <h3 style="margin-bottom: 1rem;">Téléconsultation</h3>
                        <p>Ce rendez-vous se déroule en vidéo.</p>
                        <a href="<?= e(url('/teleconsultation?id=' . (int) $rdv['id'] . '&token=' . urlencode((string) $rdv['teleconsultation_token']))) ?>" class="btn btn-primary" target="_blank" rel="noopener">
                            <i class="fas fa-video"></i> Rejoindre la salle
                        </a>
                    </div>
                <?php elseif ($_SESSION['role'] === 'medecin' && $isUpcoming): ?>
                    <div>
                        <h3 style="margin-bottom: 1rem;">Téléconsultation</h3>
                        <p style="color: var(--text-muted);">Consultation au cabinet.</p>
                        <form action="<?= e(url('/dashboard/medecin/rendezvous/' . (int) $rdv['id'] . '/teleconsultation')) ?>" method="post" onsubmit="return confirm('Passer ce rendez-vous en vidéo ? Le patient sera prévenu par email.');">
                            <?= csrfField() ?>
                            <button type="submit" class="btn btn-outline"><i class="fas fa-video"></i> Passer en vidéo</button>
                        </form>
                    </div>
                <?php endif; ?>

                <div>
                    <h3 style="margin-bottom: 1rem;">Résultats d'analyse</h3>
                    <?php if (!empty($rdv['lab_results_file'])): ?>
                        <a href="<?= e(url('/lab-results/' . (int) $rdv['id'] . '/download')) ?>" class="btn btn-outline" target="_blank" rel="noopener"><i class="fas fa-file-pdf"></i> Voir les résultats</a>
                    <?php else: ?>
                        <p style="color: var(--text-muted);">Aucun résultat joint.</p>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] === 'medecin'): ?>
                        <a href="<?= e(url('/dashboard/medecin/rendezvous/' . (int) $rdv['id'] . '/lab-results')) ?>" class="btn btn-primary" style="margin-top: 0.5rem;"><i class="fas fa-upload"></i> Téléverser des résultats</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Review Form -->
            <?php if ($_SESSION['role'] === 'patient' && $rdv['statut'] === 'termine'): ?>
                <div style="border-top: 1px solid var(--gray-200); padding-top: 2rem; margin-top: 2rem;">
                    <h2 style="margin-bottom: 1.5rem;">Votre avis</h2>
                    
                    <?php if ($hasReviewed): ?>
                        <div style="background: #f0fdf4; color: #166534; padding: 1rem; border-radius: var(--radius-sm);">
                            <i class="fas fa-check-circle"></i> Merci ! Vous avez déjà laissé un avis pour ce médecin.
                        </div>
                    <?php else: ?>
                        <form action="<?= e(url('/dashboard/patient/review')) ?>" method="post">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="rdv_id" value="<?= (int) $rdv['id'] ?>">
                            
                            <div class="input-group">
                                <label class="input-label">Note</label>
                                <div style="display: flex; gap: 1rem; font-size: 1.5rem; color: #d1d5db; cursor: pointer;" id="starRating">
                                    <i class="fas fa-star" data-value="1"></i>
                                    <i class="fas fa-star" data-value="2"></i>
                                    <i class="fas fa-star" data-value="3"></i>
                                    <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" required>
                            </div>
                            
                            <div class="input-group">
                                <label class="input-label">Commentaire</label>
                                <textarea name="comment" class="input-field" rows="4" placeholder="Partagez votre expérience..." required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Envoyer mon avis</button>
                        </form>
                        
                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const stars = document.querySelectorAll('#starRating i');
                            const input = document.getElementById('ratingInput');
                            
                            stars.forEach(star => {
                                star.addEventListener('click', function() {
                                    const value = this.getAttribute('data-value');
                                    input.value = value;
                                    updateStars(value);
                                });
                                
                                star.addEventListener('mouseover', function() {
                                    updateStars(this.getAttribute('data-value'));
                                });
                                
                                star.addEventListener('mouseout', function() {
                                    updateStars(input.value || 0);
                                });
                            });
                            
                            function updateStars(value) {
                                stars.forEach(star => {
                                    if (star.getAttribute('data-value') <= value) {
                                        star.style.color = '#f59e0b';
                                    } else {
                                        star.style.color = '#d1d5db';
                                    }
                                });
                            }
                        });
                        </script>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
