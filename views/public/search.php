<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <h1 style="margin-bottom: 2rem;">Recherche</h1>
        
        <div class="card" style="margin-bottom: 3rem;">
            <form action="<?= e(url('/search')) ?>" method="get" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <input type="text" name="q" value="<?php echo htmlspecialchars($query); ?>" class="input-field" placeholder="Nom, spécialité..." style="flex: 2; min-width: 200px;">
                
                <?php if ($role === 'patient'): ?>
                    <select name="city" class="input-field" style="flex: 1; min-width: 150px;">
                        <option value="">Toutes les villes</option>
                        <option value="Casablanca" <?php echo $city === 'Casablanca' ? 'selected' : ''; ?>>Casablanca</option>
                        <option value="Rabat" <?php echo $city === 'Rabat' ? 'selected' : ''; ?>>Rabat</option>
                        <option value="Marrakech" <?php echo $city === 'Marrakech' ? 'selected' : ''; ?>>Marrakech</option>
                        <option value="Tanger" <?php echo $city === 'Tanger' ? 'selected' : ''; ?>>Tanger</option>
                    </select>
                    
                    <select name="insurance" class="input-field" style="flex: 1; min-width: 150px;">
                        <option value="">Toutes assurances</option>
                        <?php foreach ($insurances as $ins): ?>
                            <option value="<?php echo htmlspecialchars($ins['code']); ?>" <?php echo $insurance === $ins['code'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ins['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
                
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Rechercher</button>
            </form>
        </div>

        <?php if ($query || $city): ?>
            <h2 style="margin-bottom: 1.5rem;">Résultats</h2>
            
            <?php if (empty($results)): ?>
                <p style="color: var(--text-muted);">Aucun résultat trouvé.</p>
            <?php else: ?>
                <div style="display: grid; gap: 1rem;">
                    <?php foreach ($results as $row): ?>
                        <div class="card" style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: 600; font-size: 1.1rem;">
                                    <?php echo htmlspecialchars($row['prenom'] . ' ' . $row['nom']); ?>
                                </div>
                                <div style="color: var(--text-muted);">
                                    <?php 
                                    if ($role === 'patient') {
                                        echo htmlspecialchars($row['specialite']) . ' • ' . htmlspecialchars($row['city'] ?? 'Casablanca');
                                    } else {
                                        echo htmlspecialchars($row['email']);
                                    }
                                    ?>
                                </div>
                            </div>
                            
                            <?php if ($role === 'medecin'): ?>
                                <a href="<?= e(url('/dashboard/medecin/patient/' . (int) $row['id'] . '/documents')) ?>" class="btn btn-outline btn-sm">Voir Dossier</a>
                            <?php elseif ($role === 'patient'): ?>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="<?= e(url('/doctor/' . (int) $row['id'])) ?>" class="btn btn-outline btn-sm">Voir Profil</a>
                                    <!-- Use route for booking or keep legacy if not fully migrated -->
                                    <a href="<?= e(url('/rendezvous/book?medecin=' . (int) $row['id'])) ?>" class="btn btn-primary btn-sm">Prendre RDV</a>
                                </div>
                            <?php elseif ($role === 'admin'): ?>
                                <a href="<?= e(url('/dashboard/admin/users?search=' . urlencode($row['email']))) ?>" class="btn btn-outline btn-sm">Gérer</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
