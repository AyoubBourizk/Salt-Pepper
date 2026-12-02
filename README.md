# Salt & Pepper Care — Portail Médical

[![CI](https://github.com/AyoubBourizk/php/actions/workflows/ci.yml/badge.svg)](https://github.com/AyoubBourizk/php/actions/workflows/ci.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

Application web de gestion de cabinet médical en PHP natif (sans framework) : prise de rendez-vous, dossiers patients, téléconsultation, messagerie et administration.

![Tableau de bord patient](docs/screenshots/screenshot_patient_dashboard.png)

## Fonctionnalités

**Patients**
- Recherche de médecins (spécialité, ville, assurance) et prise de rendez-vous en ligne
- Dossier médical : documents, résultats d'analyses, ordonnances, vaccinations, historique
- Liste d'attente, outil d'orientation par symptômes, compte famille
- Messagerie avec les médecins, avis après consultation, forum de questions anonymes
- Rappel par email la veille de chaque rendez-vous confirmé (désactivable dans les paramètres)

**Médecins**
- Tableau de bord, agenda et gestion des disponibilités
- Suivi des patients : documents, ordonnances, vaccinations, résultats d'analyses, rendez-vous de suivi
- Téléconsultation : passage d'un rendez-vous en vidéo (salle Jitsi Meet privée, le patient est prévenu par email)
- Messagerie, liste d'attente, réponses sur le forum

**Administrateurs**
- Validation des comptes médecins, activation/bannissement, administrateurs principaux et secondaires
- Gestion des symptômes, des assurances et modération du forum
- Statistiques, journal d'audit, santé du système, export CSV

## Prérequis

- PHP **8.1+** avec les extensions `pdo_mysql`, `mbstring`, `fileinfo`
- MySQL 8 ou MariaDB 10.5+
- Apache avec `mod_rewrite` (par exemple XAMPP)
- [Composer](https://getcomposer.org/)

## Installation

1. **Cloner le dépôt** dans le dossier web (avec XAMPP : `htdocs`)
   ```bash
   git clone https://github.com/AyoubBourizk/php.git
   cd php
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configurer l'environnement**
   ```bash
   cp .env.example .env
   ```
   Renseignez les accès MySQL et `APP_URL` (l'URL où l'application est servie, par exemple `http://localhost/php`). Tous les liens sont construits à partir de son chemin.

4. **Créer la base de données**
   ```bash
   mysql -u root -p -e "CREATE DATABASE portail_medical CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   mysql -u root -p portail_medical < database/schema.sql
   ```

5. **Créer le premier administrateur** (le mot de passe est demandé dans le terminal)
   ```bash
   php database/create_admin.php
   ```

6. *(Optionnel)* **Données de démonstration** — base de développement uniquement, efface les données existantes
   ```bash
   php database/seed.php
   ```
   Le script affiche le mot de passe commun des comptes de démo (`admin@example.com`, `medecin@example.com`, `patient@example.com`…).

7. Ouvrez `APP_URL` dans le navigateur.

> **Double authentification en local** : tant que `SMTP_HOST` est vide et `APP_ENV=local`, les codes 2FA, liens de réinitialisation et rappels ne sont pas envoyés mais écrits dans `logs/email.log` (dossier inaccessible depuis le web).

### Envoi des emails

Pour envoyer de vrais emails (obligatoire en production, sinon personne ne reçoit son code 2FA), renseignez un serveur SMTP dans `.env`. Exemple avec Gmail (créez un « mot de passe d'application » dans votre compte Google) :

```dotenv
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=vous@gmail.com
SMTP_PASS=mot-de-passe-d-application
MAIL_FROM=vous@gmail.com
```

### Téléconsultation

Sur la page d'un rendez-vous à venir, le médecin clique sur **Passer en vidéo** : une salle Jitsi Meet privée (nom dérivé d'un jeton secret) est créée et le patient est prévenu par email. Médecin et patient la rejoignent depuis le rendez-vous. Le serveur Jitsi se règle avec `JITSI_DOMAIN` (par défaut `meet.jit.si`, gratuit ; sur meet.jit.si, le premier participant doit se connecter avec un compte Google/GitHub pour ouvrir la salle).

### Rappels de rendez-vous

`scripts/send_reminders.php` envoie un email aux patients ayant un rendez-vous confirmé le lendemain. À lancer une fois par jour :

```bash
php scripts/send_reminders.php                    # rendez-vous de demain
php scripts/send_reminders.php --date=2026-12-24  # une autre date
```

- **Windows / XAMPP** : `powershell -ExecutionPolicy Bypass -File scripts\schedule_reminders.ps1` crée une tâche planifiée quotidienne (18 h).
- **Linux** : `0 18 * * * php /chemin/vers/le/projet/scripts/send_reminders.php` dans la crontab.

### Mettre à jour une base existante

Si votre base a été créée avec les anciens scripts (`sql/database.sql`, `update_db.php`) :

```bash
mysql -u root -p portail_medical < database/upgrade_existing.sql
mysql -u root -p portail_medical < database/schema.sql
```

Les documents médicaux sont désormais stockés dans `storage/` (non public) ; les anciens fichiers de `assets/uploads/documents` et `assets/uploads/lab_results` restent lisibles via l'application, mais il est conseillé de les déplacer vers `storage/documents` et `storage/lab_results`.

## Tests

```bash
composer test          # tests unitaires (PHPUnit)
composer lint          # vérification syntaxique de tous les fichiers PHP
```

Tests de bout en bout (Playwright), contre une installation locale :

```bash
npm install
npx playwright install chromium
BASE_URL=http://localhost/php/ E2E_PASSWORD=<mot de passe de démo> npm run test:e2e
```

L'intégration continue (GitHub Actions) exécute le lint et les tests unitaires sur PHP 8.1 à 8.3, puis importe le schéma dans MySQL 8 et lance le jeu de données de démonstration.

## Structure du projet

```
├── index.php, routes.php    # Contrôleur frontal et table des routes
├── api/                     # Points d'accès JSON (notifications, créneaux, stats, chatbot)
├── controllers/             # Logique applicative (Auth, Patient, Medecin, Admin, Forum…)
├── models/                  # Accès aux données (PDO, requêtes préparées)
├── views/                   # Gabarits PHP, un dossier par espace (layout dans views/layouts)
├── includes/                # Bootstrap, routeur, session, helpers, envoi d'emails, rate limiter
├── config/                  # Connexion base de données
├── database/                # schema.sql, mise à jour, création d'admin, seed
├── scripts/                 # Tâches CLI (rappels de rendez-vous + tâche planifiée Windows)
├── storage/                 # Fichiers privés (documents médicaux) — jamais servis directement
├── uploads/                 # Avatars (fichiers publics, exécution PHP désactivée)
├── assets/                  # CSS / JS
├── docs/                    # Captures d'écran, feuille de route
└── tests/                   # PHPUnit (Unit) et Playwright (e2e)
```

## Sécurité

- Mots de passe hachés (bcrypt), politique de complexité commune
- Double authentification par email : codes aléatoires stockés hachés, 5 essais max, expiration 10 min
- Réinitialisation du mot de passe par jeton à usage unique (haché en base, 30 min)
- Limitation du nombre de tentatives (connexion, 2FA, mot de passe oublié, inscription)
- Jeton CSRF sur tous les formulaires, échappement systématique des sorties, requêtes préparées
- Contrôle d'accès : un médecin n'accède qu'aux données de ses propres patients, un patient qu'aux siennes
- Téléversements vérifiés par leur contenu réel, renommés aléatoirement ; documents médicaux servis uniquement après contrôle d'accès
- Session : cookie `HttpOnly`/`SameSite`, régénération de l'identifiant à la connexion, expiration après 1 h d'inactivité
- `.htaccess` : dossiers internes, fichiers de configuration et journaux inaccessibles depuis le web

Pour signaler une vulnérabilité, merci d'ouvrir une issue privée (Security advisory) plutôt qu'une issue publique.

## Licence

Distribué sous licence [MIT](LICENSE).
