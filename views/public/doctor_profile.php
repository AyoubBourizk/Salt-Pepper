<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <!-- Profile Header -->
        <div class="card" style="padding: 2rem; display: flex; gap: 2rem; align-items: flex-start; margin-bottom: 2rem;">
            <div style="width: 150px; height: 150px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--gray-400); flex-shrink: 0;">
                <?php if (!empty($medecin['avatar_url'])): ?>
                    <img src="<?= e(asset($medecin['avatar_url'])) ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                <?php else: ?>
                    <i class="fas fa-user-md"></i>
                <?php endif; ?>
            </div>
            <div style="flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <h1 style="margin-bottom: 0.5rem;">Dr. <?php echo htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']); ?></h1>
                        <p style="color: var(--accent); font-weight: 600; font-size: 1.1rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($medecin['specialite']); ?></p>
                        <p style="color: var(--text-muted); margin-bottom: 1rem;"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($medecin['adresse_cabinet']); ?>, <?php echo htmlspecialchars($medecin['city'] ?? 'Casablanca'); ?></p>
                        
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                            <div style="color: #f59e0b;">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="<?php echo $i <= $avgRating ? 'fas' : 'far'; ?> fa-star"></i>
                                <?php endfor; ?>
                            </div>
                            <span style="font-weight: 600;"><?php echo $avgRating; ?></span>
                            <span style="color: var(--text-muted);"> (<?php echo count($reviews); ?> avis)</span>
                        </div>
                    </div>
                    <?php if (isLoggedIn() && $_SESSION['role'] === 'patient'): ?>
                        <a href="<?= e(url('/rendezvous/book?medecin=' . (int) $medecin['id'])) ?>" class="btn btn-primary animate-pulse">Prendre RDV</a>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($medecin['bio'])): ?>
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-100);">
                        <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;">À propos</h3>
                        <p style="color: var(--text-muted); line-height: 1.6;"><?php echo nl2br(htmlspecialchars($medecin['bio'])); ?></p>
                    </div>
                <?php endif; ?>
                
                <div style="margin-top: 1rem; display: flex; gap: 1rem;">
                    <?php if ($medecin['accepts_home_visits']): ?>
                        <span style="background: #ecfdf5; color: #047857; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.875rem; font-weight: 500;">
                            <i class="fas fa-home"></i> Visites à domicile
                        </span>
                    <?php endif; ?>
                    <span style="background: #eff6ff; color: #1d4ed8; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-video"></i> Téléconsultation
                    </span>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Reviews Section -->
            <div>
                <h2 style="margin-bottom: 1.5rem;">Avis des patients</h2>
                <?php if (empty($reviews)): ?>
                    <div class="card" style="padding: 2rem; text-align: center; color: var(--text-muted);">
                        Aucun avis pour le moment.
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php foreach ($reviews as $review): ?>
                            <div class="card" style="padding: 1.5rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($review['prenom']); ?></div>
                                    <div style="color: var(--text-muted); font-size: 0.875rem;"><?php echo date('d/m/Y', strtotime($review['created_at'])); ?></div>
                                </div>
                                <div style="color: #f59e0b; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="<?php echo $i <= $review['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <p style="color: var(--text-main); margin: 0;"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Map / Location -->
            <div>
                <h2 style="margin-bottom: 1.5rem;">Localisation</h2>
                <div class="card" style="padding: 0; overflow: hidden; height: 300px; background: var(--gray-100); display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                    <div style="text-align: center;">
                        <i class="fas fa-map-marked-alt" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <p><?php echo htmlspecialchars($medecin['adresse_cabinet']); ?></p>
                        <p><?php echo htmlspecialchars($medecin['city'] ?? 'Casablanca'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
