<div class="container" style="padding: 4rem 0;">
    <!-- Welcome Header -->
    <div class="reveal" style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">
            Bonjour, <span style="color: var(--accent);"><?php echo htmlspecialchars($user['prenom'] ?? 'Patient'); ?></span>
        </h1>
        <p style="color: var(--text-muted); font-size: 1.1rem;">
            Ravi de vous revoir. Que souhaitez-vous faire aujourd'hui ?
        </p>
    </div>

    <!-- Quick Actions Grid -->
    <div class="reveal delay-1" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 4rem;">
        
        <?php if ($role !== 'admin' && $role !== 'medecin'): ?>
        <!-- Book Appointment (Patient/Guest) -->
        <a href="<?= e(basePath()) ?>/rendezvous/new" class="card card-hover" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;">
            <div style="width: 50px; height: 50px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--accent); margin-bottom: 1rem;">
                <i class="fas fa-calendar-plus"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Prendre un rendez-vous</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; flex-grow: 1;">
                Recherchez un spécialiste et réservez un créneau en quelques clics.
            </p>
            <div style="color: var(--accent); font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                Réserver maintenant <i class="fas fa-arrow-right"></i>
            </div>
        </a>
        <?php elseif ($role === 'admin'): ?>
        <!-- User Management (Admin Only) -->
        <a href="<?= e(basePath()) ?>/dashboard/admin/users" class="card card-hover" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;">
            <div style="width: 50px; height: 50px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--accent); margin-bottom: 1rem;">
                <i class="fas fa-users-cog"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Gestion Utilisateurs</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; flex-grow: 1;">
                Gérez les comptes patients, médecins et administrateurs.
            </p>
            <div style="color: var(--accent); font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                Gérer les accès <i class="fas fa-arrow-right"></i>
            </div>
        </a>
        <?php endif; ?>

        <!-- Dashboard (All roles) -->
        <a href="<?php echo e(url('/dashboard/' . $role)); ?>" class="card card-hover" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;">
            <div style="width: 50px; height: 50px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--accent); margin-bottom: 1rem;">
                <i class="fas fa-th-large"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Tableau de bord</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; flex-grow: 1;">
                <?php echo $role === 'admin' ? 'Consultez les statistiques globales et les rapports système.' : 'Consultez vos statistiques, vos dossiers et gérez votre compte.'; ?>
            </p>
            <div style="color: var(--accent); font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                Accéder au dashboard <i class="fas fa-arrow-right"></i>
            </div>
        </a>

        <?php if ($role !== 'admin'): ?>
        <!-- Messages (Patient/Medecin) -->
        <a href="<?= e(basePath()) ?>/dashboard/<?php echo $role; ?>/messages" class="card card-hover" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;">
            <div style="width: 50px; height: 50px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--accent); margin-bottom: 1rem;">
                <i class="fas fa-envelope"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Messagerie</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; flex-grow: 1;">
                Échangez en toute sécurité avec vos praticiens.
            </p>
            <div style="color: var(--accent); font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                Voir mes messages <i class="fas fa-arrow-right"></i>
            </div>
        </a>
        <?php else: ?>
        <!-- System Health (Admin Only) -->
        <a href="<?= e(basePath()) ?>/dashboard/admin/health" class="card card-hover" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;">
            <div style="width: 50px; height: 50px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--accent); margin-bottom: 1rem;">
                <i class="fas fa-server"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Santé Système</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; flex-grow: 1;">
                Surveillez l'état du serveur et de la base de données.
            </p>
            <div style="color: var(--accent); font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                Vérifier l'état <i class="fas fa-arrow-right"></i>
            </div>
        </a>
        <?php endif; ?>

        <!-- Documents / Settings -->
        <a href="<?php echo e(url($role === 'admin' ? '/dashboard/admin/settings' : '/dashboard/' . $role . '/documents')); ?>" class="card card-hover" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;">
            <div style="width: 50px; height: 50px; background: var(--gray-100); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--accent); margin-bottom: 1rem;">
                <i class="fas <?php echo $role === 'admin' ? 'fa-cog' : 'fa-file-medical-alt'; ?>"></i>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;"><?php echo $role === 'admin' ? 'Configuration' : 'Mes Documents'; ?></h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; flex-grow: 1;">
                <?php echo $role === 'admin' ? 'Paramétrez les options globales du portail.' : 'Accédez à vos ordonnances et comptes-rendus médicaux.'; ?>
            </p>
            <div style="color: var(--accent); font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                <?php echo $role === 'admin' ? 'Configurer' : 'Consulter'; ?> <i class="fas fa-arrow-right"></i>
            </div>
        </a>
    </div>
    
    <!-- Info Section/Tip -->
    <div class="reveal delay-2 card" style="background: linear-gradient(135deg, var(--gray-800), var(--black)); color: white; display: flex; align-items: center; justify-content: space-between; gap: 2rem; flex-wrap: wrap;">
        <div>
            <h3 style="color: white; margin-bottom: 0.5rem;">Besoin d'aide ?</h3>
            <p style="color: var(--gray-400); margin: 0;">Notre centre d'aide est disponible pour répondre à toutes vos questions.</p>
        </div>
        <a href="<?= e(basePath()) ?>/contact" class="btn" style="background: white; color: var(--black); border: none;">Nous contacter</a>
    </div>
</div>
