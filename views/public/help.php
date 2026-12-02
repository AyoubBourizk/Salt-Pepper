<?php
/**
 * Help Center Page
 */
?>
<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <h1 style="text-align: center; margin-bottom: 1rem;">Centre d'Aide</h1>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 4rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            Besoin d'assistance ? Nous sommes là pour vous aider à utiliser Salt & Pepper Care.
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto;">
            
            <!-- Card 1: Technical Support -->
            <div class="card" style="padding: 2rem; text-align: center;">
                <div style="width: 60px; height: 60px; background: var(--accent-light); color: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                    <i class="fas fa-tools"></i>
                </div>
                <h3 style="margin-bottom: 1rem;">Support Technique</h3>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Un problème technique ? Une erreur sur la plateforme ? Notre équipe technique est disponible 24/7.</p>
                <a href="mailto:support@saltpepper.care" class="btn btn-outline">Contacter le support</a>
            </div>

            <!-- Card 2: Contact Us -->
            <div class="card" style="padding: 2rem; text-align: center;">
                <div style="width: 60px; height: 60px; background: #dbeafe; color: #2563eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 style="margin-bottom: 1rem;">Service Client</h3>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Des questions sur votre compte ou vos factures ? Contactez notre service client.</p>
                <a href="<?= e(basePath()) ?>/contact" class="btn btn-outline">Nous écrire</a>
            </div>

            <!-- Card 3: Guides -->
            <div class="card" style="padding: 2rem; text-align: center;">
                <div style="width: 60px; height: 60px; background: #dcfce7; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem;">
                    <i class="fas fa-book"></i>
                </div>
                <h3 style="margin-bottom: 1rem;">Guides d'utilisation</h3>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Consultez nos tutoriels et guides pour maîtriser toutes les fonctionnalités de la plateforme.</p>
                <a href="<?= e(basePath()) ?>/faq" class="btn btn-outline">Voir la FAQ</a>
            </div>

        </div>

        <div style="margin-top: 4rem; text-align: center; background: var(--gray-50); padding: 3rem; border-radius: var(--radius-md);">
            <h3 style="margin-bottom: 1rem;">Vous ne trouvez pas votre réponse ?</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Notre équipe est disponible par téléphone pour les urgences non médicales liées à la plateforme.</p>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--accent);">+212 600 000 000</div>
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-top: 0.5rem;">Du Lundi au Vendredi, 9h - 18h</p>
        </div>
    </div>
</div>
