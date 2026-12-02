<?php /* Forum : Question et réponses des médecins. Rendered by ForumController. */ ?>
<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="margin-bottom: 2rem;">
            <a href="<?= e(url('/forum')) ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Retour au forum</a>
        </div>

        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="alert alert-<?php echo e($_SESSION['flash_message']['type']); ?>" style="margin-bottom: 2rem; padding: 1rem; border-radius: var(--radius-sm); background: <?php echo $_SESSION['flash_message']['type'] === 'success' ? '#dcfce7' : '#fee2e2'; ?>; color: <?php echo $_SESSION['flash_message']['type'] === 'success' ? '#166534' : '#991b1b'; ?>;">
                <?php 
                echo e($_SESSION['flash_message']['message']);
                unset($_SESSION['flash_message']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Question -->
        <div class="card" style="padding: 2rem; margin-bottom: 2rem; border-left: 4px solid var(--accent);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                <h1 style="font-size: 1.5rem; margin: 0;"><?php echo htmlspecialchars($question['title']); ?></h1>
                <span style="background: #eff6ff; color: #1d4ed8; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 600; height: fit-content;">
                    <?php echo htmlspecialchars($question['specialty'] ?: 'Général'); ?>
                </span>
            </div>
            <div style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.5rem;">
                Posée par <?php echo htmlspecialchars($question['prenom']); ?> le <?php echo date('d/m/Y', strtotime($question['created_at'])); ?>
            </div>
            <div style="font-size: 1.1rem; line-height: 1.6;">
                <?php echo nl2br(htmlspecialchars($question['content'])); ?>
            </div>
        </div>

        <!-- Answers -->
        <h2 style="margin-bottom: 1.5rem;"><?php echo count($answers); ?> Réponse(s)</h2>
        
        <div style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 3rem;">
            <?php foreach ($answers as $ans): ?>
                <div class="card" style="padding: 2rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-100);">
                        <div style="width: 40px; height: 40px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--gray-400);">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600;">Dr. <?php echo htmlspecialchars($ans['prenom'] . ' ' . $ans['nom']); ?></div>
                            <div style="font-size: 0.875rem; color: var(--text-muted);"><?php echo htmlspecialchars($ans['specialite']); ?></div>
                        </div>
                        <div style="margin-left: auto; font-size: 0.875rem; color: var(--text-muted);">
                            <?php echo date('d/m/Y H:i', strtotime($ans['created_at'])); ?>
                        </div>
                    </div>
                    <div style="line-height: 1.6;">
                        <?php echo nl2br(htmlspecialchars($ans['content'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Answer Form (Doctors only) -->
        <?php if (isLoggedIn() && $_SESSION['role'] === 'medecin'): ?>
            <div class="card" style="padding: 2rem; background: var(--gray-50);">
                <h3 style="margin-bottom: 1rem;">Répondre à cette question</h3>
                <form action="<?= e(url('/forum/question/' . (int) $id)) ?>" method="post">
                    <?= csrfField() ?>
                    <div class="input-group">
                        <textarea name="content" class="input-field" rows="5" placeholder="Votre réponse professionnelle..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Publier la réponse</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
