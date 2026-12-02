<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Salt & Pepper Care') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= e(basePath()) ?>/assets/css/main.css?v=2.2">
</head>
<body>
    <!-- Top Bar with Hamburger and Logo -->
    <div style="background: var(--white); border-bottom: 1px solid var(--gray-200); padding: 1rem 0; position: sticky; top: 0; z-index: 1000; backdrop-filter: blur(10px); background: rgba(255,255,255,0.95);">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <!-- Hamburger Menu Icon -->
            <button id="sidebarToggle" style="background: none; border: none; cursor: pointer; padding: 0.5rem; display: flex; flex-direction: column; gap: 4px; z-index: 3000;">
                <span style="width: 24px; height: 3px; background: var(--accent); border-radius: 2px; transition: all 0.3s;"></span>
                <span style="width: 24px; height: 3px; background: var(--accent); border-radius: 2px; transition: all 0.3s;"></span>
                <span style="width: 24px; height: 3px; background: var(--accent); border-radius: 2px; transition: all 0.3s;"></span>
            </button>
            
            <!-- Logo (now on the right) -->
            <?php 
            $logoUrl = url('/home');
            if (isLoggedIn() && $_SESSION['role'] === 'admin') {
                $logoUrl = url('/dashboard/admin');
            }
            ?>
            <a href="<?php echo e($logoUrl); ?>" style="font-family: var(--font-display); font-weight: 700; font-size: 1.5rem; color: var(--accent); display: flex; align-items: center; gap: 0.5rem;">
                <span style="width: 12px; height: 12px; background: var(--accent); border-radius: 50%;"></span>
                Salt & Pepper
            </a>
        </div>
    </div>

    <!-- Sidebar Menu -->
    <div id="sidebarMenu" style="position: fixed; top: 0; left: -320px; width: 320px; height: 100vh; background: var(--white); box-shadow: 2px 0 20px rgba(0,0,0,0.1); z-index: 2500; transition: left 0.3s ease; overflow-y: auto;">
        <div style="padding: 2rem 1.5rem;">
            <?php if (isLoggedIn()): ?>
                <!-- User Profile Section -->
                <div style="padding-bottom: 1.5rem; border-bottom: 1px solid var(--gray-200); margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--accent), var(--gray-400)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 1.25rem;">
                            <?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?>
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 1rem;"><?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?></div>
                            <div style="font-size: 0.875rem; color: var(--text-muted);"><?php echo ucfirst($_SESSION['role']); ?></div>
                        </div>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="<?= e(basePath()) ?>/dashboard/<?php echo $_SESSION['role']; ?>/profile" class="btn btn-outline" style="flex: 1; padding: 0.5rem; font-size: 0.875rem;">
                            <i class="fas fa-user"></i> Profil
                        </a>
                        <a href="<?= e(basePath()) ?>/settings" class="btn btn-outline" style="flex: 1; padding: 0.5rem; font-size: 0.875rem;">
                            <i class="fas fa-cog"></i> Paramètres
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Navigation Links -->
            <nav style="margin-bottom: 1.5rem;">
                <div style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Navigation</div>
                <?php 
                $homeLink = url('/home');
                if (isLoggedIn() && $_SESSION['role'] === 'admin') {
                    $homeLink = url('/dashboard/admin');
                }
                ?>
                <a href="<?php echo e($homeLink); ?>" class="sidebar-link">
                    <i class="fas fa-home"></i> Accueil
                </a>
                <?php if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'medecin' && $_SESSION['role'] !== 'admin')): ?>
                <a href="<?= e(basePath()) ?>/search" class="sidebar-link">
                    <i class="fas fa-search"></i> Recherche
                </a>
                <?php endif; ?>
                <?php if (!isLoggedIn() || $_SESSION['role'] !== 'admin'): ?>
                <a href="<?= e(basePath()) ?>/forum" class="sidebar-link">
                    <i class="fas fa-comments"></i> Forum
                </a>
                <a href="<?= e(basePath()) ?>/about" class="sidebar-link">
                    <i class="fas fa-info-circle"></i> À propos
                </a>
                <?php endif; ?>
            </nav>

            <?php if (isLoggedIn()): ?>
                <!-- Role-Specific Links -->
                <?php if ($_SESSION['role'] === 'patient'): ?>
                    <div style="margin-bottom: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--gray-200);">
                        <div style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Patient</div>
                        <a href="<?= e(basePath()) ?>/dashboard/patient" class="sidebar-link">
                            <i class="fas fa-th-large"></i> Mon Tableau de bord
                        </a>
                        <a href="<?= e(basePath()) ?>/rendezvous/new" class="sidebar-link">
                            <i class="fas fa-calendar-plus"></i> Prendre RDV
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/patient/family" class="sidebar-link">
                            <i class="fas fa-users"></i> Compte Famille
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/patient/messages" class="sidebar-link">
                            <i class="fas fa-envelope"></i> Messages
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/patient/prescriptions" class="sidebar-link">
                            <i class="fas fa-file-prescription"></i> Ordonnances
                        </a>
                    </div>
                <?php elseif ($_SESSION['role'] === 'medecin'): ?>
                    <div style="margin-bottom: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--gray-200);">
                        <div style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Médecin</div>
                        <a href="<?= e(basePath()) ?>/dashboard/medecin" class="sidebar-link">
                            <i class="fas fa-th-large"></i> Tableau de bord
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/medecin/patients" class="sidebar-link">
                            <i class="fas fa-user-injured"></i> Mes Patients
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/medecin/disponibilites" class="sidebar-link">
                            <i class="fas fa-clock"></i> Disponibilités
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/medecin/messages" class="sidebar-link">
                            <i class="fas fa-envelope"></i> Messagerie
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/medecin/calendar" class="sidebar-link">
                            <i class="fas fa-calendar-alt"></i> Calendrier
                        </a>
                    </div>
                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                    <div style="margin-bottom: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--gray-200);">
                        <div style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Administration</div>
                        <a href="<?= e(basePath()) ?>/dashboard/admin" class="sidebar-link">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/admin/users" class="sidebar-link">
                            <i class="fas fa-users-cog"></i> Utilisateurs
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/admin/symptoms" class="sidebar-link">
                            <i class="fas fa-notes-medical"></i> Symptômes
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/admin/insurances" class="sidebar-link">
                            <i class="fas fa-file-invoice-dollar"></i> Assurances
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/admin/forum_moderation" class="sidebar-link">
                            <i class="fas fa-comments"></i> Modération
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/admin/health" class="sidebar-link">
                            <i class="fas fa-server"></i> Santé Système
                        </a>
                        <a href="<?= e(basePath()) ?>/dashboard/admin/settings" class="sidebar-link">
                            <i class="fas fa-cog"></i> Configuration
                        </a>
                        <div style="margin-top: 1rem;">
                            <div style="font-size: 0.7rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem; padding-left: 0.75rem;">Logs & Sécurité</div>
                            <a href="<?= e(basePath()) ?>/dashboard/admin/settings?tab=logs" class="sidebar-link" style="font-size: 0.85rem;">
                                <i class="fas fa-terminal"></i> Logs
                            </a>
                             <a href="<?= e(basePath()) ?>/dashboard/admin/settings?tab=security" class="sidebar-link" style="font-size: 0.85rem;">
                                <i class="fas fa-shield-alt"></i> Sécurité
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Additional Links -->
            <!-- Resources (Hidden for Admin) -->
            <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
            <div style="padding-top: 1rem; border-top: 1px solid var(--gray-200); margin-bottom: 1rem;">
                <div style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Ressources</div>
                <a href="<?= e(basePath()) ?>/faq" class="sidebar-link">
                    <i class="fas fa-question-circle"></i> FAQ
                </a>
                <a href="<?= e(basePath()) ?>/help" class="sidebar-link">
                    <i class="fas fa-life-ring"></i> Centre d'aide
                </a>
                <?php if (isLoggedIn()): ?>
                    <a href="<?= e(basePath()) ?>/dashboard/<?php echo $_SESSION['role']; ?>/documents" class="sidebar-link">
                        <i class="fas fa-file-alt"></i> Mes Documents
                    </a>
                    <a href="<?= e(basePath()) ?>/dashboard/<?php echo $_SESSION['role']; ?>/history" class="sidebar-link">
                        <i class="fas fa-history"></i> Historique
                    </a>
                <?php endif; ?>
            </div>

            <!-- Contact & Support (Hidden for Admin) -->
            <div style="padding-top: 1rem; border-top: 1px solid var(--gray-200);">
                <div style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Contact</div>
                <a href="<?= e(basePath()) ?>/contact" class="sidebar-link">
                    <i class="fas fa-envelope"></i> Nous contacter
                </a>
                <a href="tel:+212600000000" class="sidebar-link">
                    <i class="fas fa-phone"></i> Urgences: +212 600 000 000
                </a>
                <?php if (isLoggedIn()): ?>
                    <a href="<?= e(basePath()) ?>/dashboard/<?php echo $_SESSION['role']; ?>/notifications" class="sidebar-link" id="notifLink">
                        <i class="fas fa-bell"></i> Notifications
                        <span id="sidebarNotifBadge" style="background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 6px; border-radius: 10px; margin-left: auto; display: none;">0</span>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Quick Actions (if logged in, hidden for admin) -->
            <?php if (isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] !== 'admin'): ?>
            <div style="padding-top: 1rem; border-top: 1px solid var(--gray-200);">
                <div style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Actions rapides</div>
                <?php if ($_SESSION['role'] === 'patient'): ?>
                    <a href="<?= e(basePath()) ?>/emergency" class="sidebar-link" style="color: #dc2626;">
                        <i class="fas fa-exclamation-triangle"></i> Urgence Médicale
                    </a>
                <?php endif; ?>
                <a href="<?= e(basePath()) ?>/settings" class="sidebar-link">
                    <i class="fas fa-cog"></i> Préférences
                </a>
                <a href="<?= e(basePath()) ?>/privacy" class="sidebar-link">
                    <i class="fas fa-shield-alt"></i> Confidentialité
                </a>
            </div>
            <?php endif; ?>

            <!-- Logout/Login -->
            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-200);">
                <?php if (isLoggedIn()): ?>
                    <a href="<?= e(basePath()) ?>/logout" class="btn btn-outline" style="width: 100%; justify-content: center;">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                <?php else: ?>
                    <a href="<?= e(basePath()) ?>/login" class="btn btn-outline" style="width: 100%; justify-content: center; margin-bottom: 0.5rem;">
                        <i class="fas fa-sign-in-alt"></i> Connexion
                    </a>
                    <a href="<?= e(basePath()) ?>/register" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-user-plus"></i> S'inscrire
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Overlay -->
    <div id="sidebarOverlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background: rgba(0,0,0,0.5); z-index: 2000; display: none; opacity: 0; transition: opacity 0.3s;"></div>

    <!-- Toast Container -->
    <div id="toast-container"></div>


    <main class="fade-in">
        <?php echo $content; ?>
    </main>

    <footer style="background: var(--white); border-top: 1px solid var(--gray-200); padding: 5rem 0; margin-top: 5rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 3rem;">
                <div>
                    <h4 style="margin-bottom: 1.5rem;">Salt & Pepper</h4>
                    <p style="color: var(--text-muted);">L'excellence médicale, redéfinie.</p>
                </div>
                <div>
                    <h4 style="margin-bottom: 1.5rem;">Liens</h4>
                    <ul style="list-style: none;">
                        <?php if (!isLoggedIn() || $_SESSION['role'] !== 'admin'): ?>
                        <li style="margin-bottom: 0.75rem;"><a href="<?= e(basePath()) ?>/about" style="color: var(--text-muted);">À propos</a></li>
                        <?php endif; ?>
                        <li style="margin-bottom: 0.75rem;"><a href="<?= e(basePath()) ?>/contact" style="color: var(--text-muted);">Contact</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="<?= e(basePath()) ?>/privacy" style="color: var(--text-muted);">Confidentialité</a></li>
                    </ul>
                </div>
            </div>
            <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid var(--gray-200); text-align: center; color: var(--text-muted);">
                &copy; <?php echo date('Y'); ?> Salt & Pepper Care.
            </div>
        </div>
    </footer>
    <script src="<?= e(basePath()) ?>/assets/js/app.js?v=2.2"></script>
    <script>
    // Flash Message Bridge
    <?php if ($flash = getFlashMessage()): ?>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Toast !== 'undefined') {
                Toast.show(<?php echo json_encode((string) $flash['message'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, <?php echo json_encode($flash['type'] === 'danger' ? 'error' : (string) $flash['type'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
            }
        });
    <?php endif; ?>

    document.addEventListener('DOMContentLoaded', function () {
        const bell = document.getElementById('notifBell');
        const dropdown = document.getElementById('notifDropdown');
        const badge = document.getElementById('notifBadge');
        const list = document.getElementById('notifList');

        if (!bell || !dropdown || !badge || !list) {
            return;
        }

        bell.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });
        document.addEventListener('click', function () {
            dropdown.style.display = 'none';
        });
        dropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        function checkNotifications() {
            fetch('<?= e(basePath()) ?>/api/notifications.php', { credentials: 'same-origin' })
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    list.innerHTML = '';
                    if (!data.count) {
                        badge.style.display = 'none';
                        const empty = document.createElement('div');
                        empty.style.cssText = 'padding: 1rem; color: var(--text-muted); text-align: center;';
                        empty.textContent = 'Aucune notification';
                        list.appendChild(empty);
                        return;
                    }
                    badge.textContent = data.count;
                    badge.style.display = 'block';
                    data.notifications.forEach(function (notif) {
                        const item = document.createElement('a');
                        item.href = notif.link;
                        item.style.cssText = 'display: block; padding: 0.75rem 1rem; border-bottom: 1px solid var(--gray-100); color: var(--text-main); text-decoration: none; font-size: 0.9rem;';
                        const title = document.createElement('div');
                        title.style.cssText = 'font-weight: 500; margin-bottom: 0.25rem;';
                        title.textContent = notif.type === 'message' ? 'Nouveau message' : 'Rappel';
                        const text = document.createElement('div');
                        text.style.color = 'var(--text-muted)';
                        text.textContent = notif.text;
                        item.append(title, text);
                        item.addEventListener('mouseover', function () { item.style.background = 'var(--gray-50)'; });
                        item.addEventListener('mouseout', function () { item.style.background = 'white'; });
                        list.appendChild(item);
                    });
                })
                .catch(function (err) { console.log('Notification poll error', err); });
        }

        checkNotifications();
        setInterval(checkNotifications, 60000);
    });
    </script>
</body>
</html>
