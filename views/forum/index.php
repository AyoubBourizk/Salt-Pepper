<?php /* Forum : Liste des questions. Rendered by ForumController. */ ?>
<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Forum Médical</h1>
                <p style="color: var(--text-muted);">
                    <?php echo (isLoggedIn() && $_SESSION['role'] === 'medecin') 
                        ? 'Répondez aux questions des patients et partagez votre expertise.' 
                        : 'Posez vos questions, des médecins vous répondent.'; ?>
                </p>
            </div>
            <?php if (isLoggedIn() && $_SESSION['role'] === 'patient'): ?>
                <a href="<?= e(url('/forum/ask')) ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Poser une question</a>
            <?php endif; ?>
        </div>

        <div style="display: grid; grid-template-columns: <?php echo (isLoggedIn() && $_SESSION['role'] === 'medecin') ? '1fr' : '1fr 3fr'; ?>; gap: 2rem;">
            <?php if (!isLoggedIn() || $_SESSION['role'] !== 'medecin'): ?>
            <!-- Sidebar Filters -->
            <div>
                <div class="card" style="padding: 1.5rem;">
                    <h3 style="font-size: 1.1rem; margin-bottom: 1rem;">Filtrer par spécialité</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 0.5rem;">
                            <a href="<?= e(url('/forum')) ?>" style="color: <?php echo empty($specialty) ? 'var(--accent)' : 'var(--text-main)'; ?>; font-weight: <?php echo empty($specialty) ? '600' : '400'; ?>;">
                                Tout voir
                            </a>
                        </li>
                        <?php foreach ($specialties as $spec): ?>
                            <li style="margin-bottom: 0.5rem;">
                                <a href="<?= e(url('/forum?specialty=' . urlencode($spec))) ?>" style="color: <?php echo $specialty === $spec ? 'var(--accent)' : 'var(--text-main)'; ?>; font-weight: <?php echo $specialty === $spec ? '600' : '400'; ?>;">
                                    <?php echo htmlspecialchars($spec); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>

            <!-- Questions List -->
            <div>
                <?php if (empty($questions)): ?>
                    <div class="card" style="padding: 3rem; text-align: center;">
                        <p style="color: var(--text-muted);">Aucune question trouvée.</p>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php foreach ($questions as $q): ?>
                            <div class="card" style="padding: 1.5rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <span style="background: #eff6ff; color: #1d4ed8; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 600;">
                                        <?php echo htmlspecialchars($q['specialty'] ?: 'Général'); ?>
                                    </span>
                                    <span style="color: var(--text-muted); font-size: 0.875rem;">
                                        <?php echo date('d/m/Y', strtotime($q['created_at'])); ?>
                                    </span>
                                </div>
                                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">
                                    <a href="<?= e(url('/forum/question/' . (int) $q['id'])) ?>" style="color: var(--text-main); text-decoration: none;">
                                        <?php echo htmlspecialchars($q['title']); ?>
                                    </a>
                                </h3>
                                <p style="color: var(--text-muted); margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?php echo htmlspecialchars($q['content']); ?>
                                </p>
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.875rem;">
                                    <div style="color: var(--text-muted);">
                                        Par <?php echo htmlspecialchars($q['prenom']); ?>
                                    </div>
                                    <div style="color: var(--accent); font-weight: 500;">
                                        <i class="far fa-comment-alt"></i> <?php echo $q['answer_count']; ?> réponse(s)
                                    </div>
                                    <?php if (isLoggedIn() && $_SESSION['role'] === 'medecin'): ?>
                                        <a href="<?= e(url('/forum/question/' . (int) $q['id'])) ?>" class="btn btn-sm btn-primary" style="margin-left: 1rem;">
                                            <i class="fas fa-reply"></i> Répondre
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
