# Roadmap

Ideas and next steps for the project (planning notes).

## Completion Roadmap

- Define scope and roles: patient, médecin, admin, support; list end-to-end flows.
- Finalize core features: booking, teleconsultation, messaging, documents, prescriptions, billing.
- Secure authentication/authorization: session hardening, 2FA, role-based access, audit trails.
- Harden data handling: validated inputs, CSRF everywhere, rate limits, file upload guardrails.
- Standardize architecture: routing, controllers, models, views, background jobs, config.
- Build test suite: unit, integration, E2E, load; add static analysis and style checks.
- Production operations: CI/CD, secrets, backups, monitoring, error tracking, logs.
- Compliance: GDPR readiness, medical data policies; HIPAA-like controls if applicable.

## Core Features

### Booking and calendar

- Patient booking with availability, constraints and conflict detection.
- Medecin availability management (recurring and specific dates).
- Calendar views, reminders, reschedule/cancel flows.

### Teleconsultation

- Secure video calls, chat, file exchange; appointment tokens; waiting room.
- Device checks and fallback; encrypted signaling/media.

### Messaging

- Patient ↔ medecin messaging, threading, attachments, read receipts, spam control.

### Prescriptions & Documents

- Create, sign, deliver prescriptions; PDF export; e-sign if needed.
- Patient document vault; medecin uploads with metadata, versioning.

### Payments & Invoicing

- Online payments, refunds, invoices and receipts; tax/VAT handling.

### Notifications

- Email/SMS/push for appointment reminders, messages, prescriptions.

### Admin

- User management, role assignment, status toggling, deletion with CSRF and POST.
- Reports, charts, exports, audit logs, system settings.

## Security & Compliance

### Authentication & authorization

- Strong session configuration, 2FA/TOTP, optional WebAuthn.
- Role-based access checks throughout controllers.

### Request protection

- CSRF on all mutating forms and controller POST handlers.
- Input validation and sanitization; server-side checks on every field.

### Transport & storage

- HTTPS everywhere; HSTS; TLS ciphers; secure cookies.
- Encrypt sensitive fields at rest (e.g., with libsodium/OpenSSL).

### Policies & audits

- Data retention and deletion policies; consent management and privacy notices.
- Full audit trails for critical actions (auth, data access, changes).

### Headers & rate limiting

- Content Security Policy, X-Frame-Options, X-Content-Type-Options.
- Per-user/IP rate limits; brute-force login protection.

## Architecture & Code Quality

### Structure

- PSR-4 autoloading with Composer; namespaced controllers/models/services.
- Central router dispatching to controllers for GET/POST flows.

### Data layer

- ORM (Doctrine/Eloquent) or robust PDO repos; consistent transactions.
- Migrations and seeders; database constraints/indexes.

### Background processing

- Queued jobs for email/SMS, report generation, heavy tasks; worker supervision.

### Configuration

- .env-driven settings; environment-specific configs; secrets out of code.

### Quality

- Static analysis (PHPStan/Psalm), style (PHP-CS-Fixer), dead code checks.

## Testing

- Unit tests for models, helpers, controllers.
- Integration tests for booking, messaging, documents, prescriptions.
- E2E UI tests (Playwright/Cypress) for happy paths and edge cases.
- Security tests: CSRF, auth bypass, file upload validation, rate limits.
- Load/performance tests (k6/JMeter) for booking spikes and teleconsultation signaling.

## Data & Integrations

### Standards

- Optionally adopt FHIR for medical records; HL7 where applicable.

### Search

- Doctor/patient search via Elasticsearch/OpenSearch with filters.

### Payments

- Stripe integration for consultations; webhooks; reconciliation.

### Notifications

- Email (Postmark/SES/SendGrid), SMS (Twilio), push (FCM/APNs).

## Observability

- Error tracking with Sentry.
- Logging: structured JSON logs; searchable (ELK/EFK).
- Metrics: Prometheus/Grafana dashboards (bookings, errors, latency).
- Health checks and uptime monitoring.

## Performance & Reliability

- Caching: Redis for sessions, query caches, rate limit counters.
- SQL performance: indexes, query plans, pagination; avoid N+1.
- Asset pipeline: minification, caching headers, CDN; image optimization.
- Resilience: retries with backoff; circuit breakers for external APIs.

## UI/UX

- Consistent design system, responsive layout, accessibility (WCAG 2.1 AA).
- Clear flows for booking, messaging, teleconsultation, prescriptions.
- Localization (i18n), timezones, date/time input handling.

## Operations

- CI/CD pipelines (GitHub Actions/GitLab CI) with build, test, security scans.
- Dockerized environments; staging and production parity.
- Backups and restore procedures; disaster recovery plan.
- Secrets management (Vault/SOPS); least-privilege credentials.

## Technology Ideas

### Backend

- Stay PHP and adopt a full-stack framework for speed: Laravel or Symfony.
- If keeping vanilla PHP, add composer, PSR-4, dependency injection (PHP-DI), a router (FastRoute).
- Microservices: consider Node.js for WebSocket signaling, Python for ML/analytics.

### Real-time & Video

- WebRTC using Jitsi (self-hosted), Twilio Programmable Video, Agora, or Janus/mediasoup for SFU.
- WebSockets: Ratchet (PHP) or Socket.IO (Node) for presence and chat.

### Data & Infra

- Database: PostgreSQL for advanced features; MySQL if you prefer.
- Caching/queue: Redis, RabbitMQ or SQS; job workers supervised by Supervisor or systemd.
- Search: Elasticsearch/OpenSearch for rich filters and relevance.
- Storage: S3-compatible (MinIO in dev) for documents; CDN for asset delivery.

### Security & Compliance

- Identity: Keycloak/Auth0 for OAuth2/OIDC and advanced policies.
- E-signature: DocuSign/Adobe Sign for prescription signing if required.

### Tooling

- Testing: PHPUnit/Pest, Playwright for E2E.
- Static analysis: PHPStan/Psalm, style: PHP-CS-Fixer.
- Observability: Sentry, Prometheus/Grafana, ELK.
- CI/CD: GitHub Actions, Docker Compose; later Kubernetes with Ingress + Cert-Manager.

### Notifications

- Email: Postmark or Amazon SES; SMS: Twilio; Push: FCM/APNs.
