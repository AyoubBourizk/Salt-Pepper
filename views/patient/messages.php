<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Messagerie</h1>
                <p style="color: var(--text-muted);">Communiquez avec vos médecins en toute sécurité.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/patient" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <?php if (isset($message) && $message): ?>
            <div style="background: <?php echo $success ? '#f0fdf4' : '#fef2f2'; ?>; color: <?php echo $success ? '#166534' : '#991b1b'; ?>; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem;">
            <!-- Sidebar -->
            <div class="card" style="padding: 1rem; height: fit-content;">
                <button class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;" onclick="showTab('compose')">
                    <i class="fas fa-pen" style="margin-right: 0.5rem;"></i> Nouveau message
                </button>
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
                                        <strong>Dr. <?php echo htmlspecialchars($msg['prenom'] . ' ' . $msg['nom']); ?></strong>
                                        <span style="font-size: 0.875rem; color: var(--text-muted);"><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></span>
                                    </div>
                                    <div style="font-weight: 600; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($msg['sujet']); ?></div>
                                    <p style="color: var(--text-dark); font-size: 0.9rem;"><?php echo nl2br(htmlspecialchars($msg['corps'])); ?></p>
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
                                        <strong>À : Dr. <?php echo htmlspecialchars($msg['prenom'] . ' ' . $msg['nom']); ?></strong>
                                        <span style="font-size: 0.875rem; color: var(--text-muted);"><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></span>
                                    </div>
                                    <div style="font-weight: 600; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($msg['sujet']); ?></div>
                                    <p style="color: var(--text-dark); font-size: 0.9rem;"><?php echo nl2br(htmlspecialchars($msg['corps'])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Compose -->
                <div id="tab-compose" style="display: none;">
                    <h3 style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--gray-100);">Nouveau message</h3>
                    <form action="<?= e(basePath()) ?>/dashboard/patient/message" method="post">
                        <?php echo csrfField(); ?>
                        <div class="input-group">
                            <label for="receiver_id" class="input-label">Destinataire</label>
                            <select name="receiver_id" id="receiver_id" class="input-field" required>
                                <option value="">Sélectionner un médecin</option>
                                <?php foreach ($doctors as $doc): ?>
                                    <option value="<?php echo $doc['id']; ?>">Dr. <?php echo htmlspecialchars($doc['prenom'] . ' ' . $doc['nom'] . ' (' . $doc['specialite'] . ')'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="sujet" class="input-label">Sujet</label>
                            <input type="text" name="sujet" id="sujet" class="input-field" required>
                        </div>
                        <div class="input-group">
                            <label for="corps" class="input-label">Message</label>
                            <textarea name="corps" id="corps" class="input-field" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Envoyer le message</button>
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
    document.getElementById('tab-compose').style.display = 'none';
    
    document.getElementById('tab-' + tabName).style.display = 'block';
}
</script>
