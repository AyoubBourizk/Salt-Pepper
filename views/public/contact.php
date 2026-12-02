<?php
/**
 * Contact Page
 */
?>
<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <h1 style="text-align: center; margin-bottom: 1rem;">Nous Contacter</h1>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 4rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            Une question ? Une suggestion ? N'hésitez pas à nous écrire.
        </p>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; max-width: 1000px; margin: 0 auto;">
            
            <!-- Contact Info -->
            <div>
                <h3 style="margin-bottom: 1.5rem;">Informations</h3>
                
                <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                    <div style="width: 40px; height: 40px; background: var(--accent-light); color: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 0.25rem;">Adresse</div>
                        <div style="color: var(--text-muted);">
                            123 Avenue Mohamed V<br>
                            Casablanca, Maroc
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                    <div style="width: 40px; height: 40px; background: var(--accent-light); color: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 0.25rem;">Téléphone</div>
                        <div style="color: var(--text-muted);">
                            +212 600 000 000
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                    <div style="width: 40px; height: 40px; background: var(--accent-light); color: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; margin-bottom: 0.25rem;">Email</div>
                        <div style="color: var(--text-muted);">
                            contact@saltpepper.care
                        </div>
                    </div>
                </div>

                <div style="background: var(--gray-50); padding: 1.5rem; border-radius: var(--radius-md);">
                    <h4 style="margin-bottom: 0.5rem;">Horaires d'ouverture</h4>
                    <ul style="list-style: none; padding: 0; color: var(--text-muted);">
                        <li style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span>Lundi - Vendredi</span>
                            <span>9:00 - 18:00</span>
                        </li>
                        <li style="display: flex; justify-content: space-between;">
                            <span>Samedi</span>
                            <span>9:00 - 13:00</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="card" style="padding: 2rem;">
                <h3 style="margin-bottom: 1.5rem;">Envoyez-nous un message</h3>
                <form action="<?= e(basePath()) ?>/contact" method="post">
                    <?= csrfField() ?>
                    <div class="input-group">
                        <label for="name" class="input-label">Nom complet</label>
                        <input type="text" id="name" name="name" class="input-field" required>
                    </div>
                    <div class="input-group">
                        <label for="email" class="input-label">Email</label>
                        <input type="email" id="email" name="email" class="input-field" required>
                    </div>
                    <div class="input-group">
                        <label for="subject" class="input-label">Sujet</label>
                        <input type="text" id="subject" name="subject" class="input-field" required>
                    </div>
                    <div class="input-group">
                        <label for="message" class="input-label">Message</label>
                        <textarea id="message" name="message" class="input-field" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Envoyer</button>
                </form>
            </div>
        </div>
    </div>
</div>
