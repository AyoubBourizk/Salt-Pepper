<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Messagerie</h1>
                <p style="color: var(--text-muted);">Échanges avec vos patients.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <?php if (isset($message) && $message): ?>
            <div style="background: <?php echo $success ? '#f0fdf4' : '#fef2f2'; ?>; color: <?php echo $success ? '#166534' : '#991b1b'; ?>; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem;">
            <!-- Sidebar -->
            <div class="card" style="padding: 1rem; height: fit-content;">
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <button class="btn btn-ghost" style="justify-content: flex-start; text-align: left;" onclick="showTab('inbox')">
                        <i class="fas fa-inbox" style="width: 20px; margin-right: 0.5rem;"></i> Boîte de réception
                    </button>
                    <button class="btn btn-ghost" style="justify-content: flex-start; text-align: left;" onclick="showTab('sent')">
                        <i class="fas fa-paper-plane" style="width: 20px; margin-right: 0.5rem;"></i> Envoyés
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="card" style="min-height: 500px;">
                
                <!-- Inbox -->
                <div id="tab-inbox">
                    <h3 style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-100);">Boîte de réception</h3>
                    <?php if (empty($messages['received'])): ?>
                        <p style="color: var(--text-muted); text-align: center; margin-top: 2rem;">Aucun message reçu.</p>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <?php foreach ($messages['received'] as $msg): ?>
                                <div style="padding: 1rem; background: var(--gray-50); border-radius: var(--radius-sm); border-left: 3px solid var(--accent);">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                        <strong><?php echo htmlspecialchars($msg['prenom'] . ' ' . $msg['nom']); ?></strong>
                                        <span style="font-size: 0.875rem; color: var(--text-muted);"><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></span>
                                    </div>
                                    <div style="font-weight: 600; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($msg['sujet']); ?></div>
                                    <p style="color: var(--text-dark); font-size: 0.9rem; margin-bottom: 1rem;"><?php echo nl2br(htmlspecialchars($msg['corps'])); ?></p>
                                    
                                    <button type="button" class="btn btn-sm btn-outline js-reply" data-user-id="<?= (int) $msg['sender_user_id'] ?>" data-subject="<?= e('Re: ' . $msg['sujet']) ?>">
                                        <i class="fas fa-reply" style="margin-right: 0.5rem;"></i> Répondre
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sent -->
                <div id="tab-sent" style="display: none;">
                    <h3 style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-100);">Messages envoyés</h3>
                    <?php if (empty($messages['sent'])): ?>
                        <p style="color: var(--text-muted); text-align: center; margin-top: 2rem;">Aucun message envoyé.</p>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <?php foreach ($messages['sent'] as $msg): ?>
                                <div style="padding: 1rem; background: var(--gray-50); border-radius: var(--radius-sm);">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                        <strong>À : <?php echo htmlspecialchars($msg['prenom'] . ' ' . $msg['nom']); ?></strong>
                                        <span style="font-size: 0.875rem; color: var(--text-muted);"><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></span>
                                    </div>
                                    <div style="font-weight: 600; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($msg['sujet']); ?></div>
                                    <p style="color: var(--text-dark); font-size: 0.9rem;"><?php echo nl2br(htmlspecialchars($msg['corps'])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Reply Form (Hidden by default) -->
                <div id="tab-reply" style="display: none;">
                    <h3 style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-100);">Répondre</h3>
                    <form action="<?= e(url('/dashboard/medecin/messages/reply')) ?>" method="post">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="receiver_id" id="reply_receiver_id">
                        <div class="input-group">
                            <label for="reply_sujet" class="input-label">Sujet</label>
                            <input type="text" name="sujet" id="reply_sujet" class="input-field" required>
                        </div>
                        <div class="input-group">
                            <label for="reply_corps" class="input-label">Message</label>
                            <textarea name="corps" id="reply_corps" class="input-field" rows="6" required></textarea>
                        </div>
                        <div style="display: flex; gap: 1rem;">
                            <button type="button" class="btn btn-ghost" onclick="showTab('inbox')">Annuler</button>
                            <button type="submit" class="btn btn-primary">Envoyer</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    document.getElementById('tab-inbox').style.display = 'none';
    document.getElementById('tab-sent').style.display = 'none';
    document.getElementById('tab-reply').style.display = 'none';
    
    document.getElementById('tab-' + tabName).style.display = 'block';
}

function replyTo(userId, subject) {
    document.getElementById('reply_receiver_id').value = userId;
    document.getElementById('reply_sujet').value = subject;
    showTab('reply');
}
document.querySelectorAll('.js-reply').forEach(function (btn) {
    btn.addEventListener('click', function () {
        replyTo(this.dataset.userId, this.dataset.subject);
    });
});
</script>
