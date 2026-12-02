<div class="container" style="padding: 4rem 0;">
    <div style="max-width: 900px; margin: 0 auto;">
        <!-- Header -->
        <div class="reveal" style="text-align: center; margin-bottom: 3rem;">
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Prendre Rendez-vous</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Choisissez votre spécialité et réservez avec un praticien</p>
        </div>

        <!-- Specialty Selection -->
        <div class="card reveal delay-1" style="margin-bottom: 2rem; padding: 2rem; overflow: visible; position: relative; z-index: 20;">
            <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-stethoscope" style="color: var(--accent);"></i>
                Sélectionner une spécialité
            </h3>
            
            <form method="GET" action="<?= e(basePath()) ?>/rendezvous/new" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <div style="flex: 1; position: relative; min-width: 250px;">
                    <!-- Custom Searchable Dropdown -->
                    <input type="text" 
                           id="specialtyInput" 
                           name="specialite" 
                           class="input-field" 
                           placeholder="Rechercher une spécialité (ex: Cardiologie)..." 
                           value="<?php echo htmlspecialchars($selectedSpecialite ?? ''); ?>" 
                           style="width: 100%;"
                           autocomplete="off">
                    
                    <!-- Dropdown List Container -->
                    <div id="specialtyList" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid var(--gray-300); border-top: none; border-radius: 0 0 var(--radius-md) var(--radius-md); max-height: 300px; overflow-y: auto; z-index: 1000; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
                        <?php foreach ($specialites as $spec): ?>
                            <div class="specialty-item" 
                                 onclick="selectSpecialty('<?php echo htmlspecialchars($spec); ?>')"
                                 style="padding: 0.875rem 1.25rem; cursor: pointer; transition: all 0.2s; border-bottom: 1px solid var(--gray-100); color: var(--text-main);">
                                <?php echo htmlspecialchars($spec); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Rechercher
                </button>
            </form>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('specialtyInput');
            const list = document.getElementById('specialtyList');
            const items = list.querySelectorAll('.specialty-item');

            // Show list on focus
            input.addEventListener('focus', function() {
                list.style.display = 'block';
                input.style.borderRadius = 'var(--radius-md) var(--radius-md) 0 0';
                input.style.borderColor = 'var(--accent)';
            });

            // Filter items
            input.addEventListener('input', function() {
                const filter = this.value.toLowerCase();
                let hasVisible = false;
                
                items.forEach(item => {
                    const text = item.textContent.trim().toLowerCase();
                    if (text.includes(filter)) {
                        item.style.display = 'block';
                        hasVisible = true;
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                list.style.display = hasVisible ? 'block' : 'none';
                if (!hasVisible) {
                     input.style.borderRadius = 'var(--radius-md)'; // Restore if empty
                }
            });

            // Hide on click outside
            document.addEventListener('click', function(e) {
                if (!input.contains(e.target) && !list.contains(e.target)) {
                    list.style.display = 'none';
                    input.style.borderRadius = 'var(--radius-md)';
                    input.style.borderColor = 'var(--gray-300)';
                }
            });
            
            // Hover effect for items
            items.forEach(item => {
                item.addEventListener('mouseover', function() {
                    this.style.background = 'var(--gray-100)';
                    this.style.color = 'var(--accent)';
                });
                item.addEventListener('mouseout', function() {
                    this.style.background = 'transparent';
                    this.style.color = 'var(--text-main)';
                });
            });
        });

        function selectSpecialty(value) {
            const input = document.getElementById('specialtyInput');
            input.value = value;
            document.getElementById('specialtyList').style.display = 'none';
            input.style.borderRadius = 'var(--radius-md)';
        }
        </script>

        <?php if ($selectedSpecialite && !empty($medecins)): ?>
            <!-- Doctors List -->
            <div class="reveal delay-2">
                <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-user-md" style="color: var(--accent);"></i>
                    Praticiens en <?php echo htmlspecialchars($selectedSpecialite); ?>
                    <span style="background: var(--gray-100); color: var(--text-muted); padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.875rem; margin-left: auto;">
                        <?php echo count($medecins); ?> disponible(s)
                    </span>
                </h3>
                
                <div style="display: grid; gap: 1.5rem;">
                    <?php foreach ($medecins as $medecin): ?>
                        <div class="card" style="padding: 0; overflow: hidden; transition: transform 0.2s;">
                            <div style="display: flex; align-items: stretch; flex-wrap: wrap;">
                                <!-- Avatar Section -->
                                <div style="width: 140px; background: linear-gradient(135deg, var(--accent), var(--gray-400)); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <div style="width: 90px; height: 90px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; font-size: 2.25rem; font-weight: 700; color: var(--accent);">
                                        <?php echo strtoupper(substr($medecin['prenom'], 0, 1) . substr($medecin['nom'], 0, 1)); ?>
                                    </div>
                                </div>
                                
                                <!-- Info Section -->
                                <div style="flex: 1; padding: 1.75rem; min-width: 300px;">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
                                        <div>
                                            <h4 style="font-size: 1.35rem; margin-bottom: 0.5rem;">
                                                Dr. <?php echo htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']); ?>
                                            </h4>
                                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">
                                                <i class="fas fa-briefcase-medical" style="color: var(--accent);"></i>
                                                <span><?php echo htmlspecialchars($medecin['specialite']); ?></span>
                                            </div>
                                        </div>
                                        <?php if (!empty($medecin['tarif_consultation'])): ?>
                                            <div style="text-align: right; background: var(--gray-100); padding: 0.75rem 1rem; border-radius: var(--radius-md);">
                                                <div style="font-size: 1.75rem; font-weight: 700; color: var(--accent); line-height: 1;">
                                                    <?php echo number_format($medecin['tarif_consultation'], 0); ?> DH
                                                </div>
                                                <div style="font-size: 0.75rem; color: var(--text-muted);">par consultation</div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (!empty($medecin['description'])): ?>
                                        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.25rem; line-height: 1.6;">
                                            <?php echo htmlspecialchars(substr($medecin['description'], 0, 180)) . (strlen($medecin['description']) > 180 ? '...' : ''); ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.75rem; margin-bottom: 1.25rem;">
                                        <?php if (!empty($medecin['adresse_cabinet'])): ?>
                                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.875rem;">
                                                <i class="fas fa-map-marker-alt" style="color: var(--accent); flex-shrink: 0;"></i>
                                                <span><?php echo htmlspecialchars($medecin['adresse_cabinet']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($medecin['telephone'])): ?>
                                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.875rem;">
                                                <i class="fas fa-phone" style="color: var(--accent); flex-shrink: 0;"></i>
                                                <a href="tel:<?php echo htmlspecialchars($medecin['telephone']); ?>" style="color: inherit; text-decoration: none;">
                                                    <?php echo htmlspecialchars($medecin['telephone']); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div style="display: flex; gap: 0.75rem; padding-top: 1.25rem; border-top: 1px solid var(--gray-100);">
                                        <a href="<?= e(basePath()) ?>/rendezvous/book?medecin=<?php echo $medecin['id']; ?>" class="btn btn-primary" style="flex: 1; text-decoration: none;">
                                            <i class="fas fa-calendar-check"></i> Réserver
                                        </a>
                                        <a href="<?= e(basePath()) ?>/doctor/<?php echo $medecin['id']; ?>" class="btn btn-outline">
                                            <i class="fas fa-info-circle"></i> Profil
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php elseif ($selectedSpecialite && empty($medecins)): ?>
            <!-- No Doctors Found -->
            <div class="card reveal delay-2" style="text-align: center; padding: 4rem 2rem; border-style: dashed;">
                <div style="font-size: 4rem; color: var(--gray-200); margin-bottom: 1.5rem;">
                    <i class="fas fa-user-md-slash"></i>
                </div>
                <h3 style="margin-bottom: 0.75rem;">Aucun praticien trouvé</h3>
                <p style="color: var(--text-muted); max-width: 400px; margin: 0 auto;">
                    Désolé, aucun médecin n'est disponible pour la spécialité "<?php echo htmlspecialchars($selectedSpecialite); ?>".
                </p>
            </div>
        <?php else: ?>
            <!-- Initial State -->
            <div class="card reveal delay-2" style="text-align: center; padding: 5rem 2rem; background: linear-gradient(135deg, var(--gray-100), var(--white));">
                <div style="font-size: 5rem; color: var(--accent); margin-bottom: 1.5rem; opacity: 0.8;">
                    <i class="fas fa-hand-pointer"></i>
                </div>
                <h3 style="margin-bottom: 1rem; font-size: 1.5rem;">Commencez votre recherche</h3>
                <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto; font-size: 1.05rem; line-height: 1.6;">
                    Sélectionnez une spécialité médicale ci-dessus pour découvrir nos praticiens qualifiés et prendre rendez-vous facilement.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>
