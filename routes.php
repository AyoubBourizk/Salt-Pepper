<?php
/**
 * Application routes. Paths are relative to the application base path
 * (see basePath() in includes/helpers.php).
 */

$router = new Router();

// Home & static pages
$router->get('/', 'HomeController@index');
$router->get('/home', 'HomeController@landing');
$router->get('/about', function () { view('home/about'); });

// Auth
$router->get('/login', 'AuthController@loginPage');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');
$router->post('/logout', 'AuthController@logout');
$router->get('/verify-2fa', 'AuthController@verify2FAPage');
$router->post('/verify-2fa', 'AuthController@verify2FA');
$router->get('/forgot-password', 'AuthController@forgotPasswordPage');
$router->post('/forgot-password', 'AuthController@forgotPassword');
$router->get('/reset-password', 'AuthController@resetPasswordPage');
$router->post('/reset-password', 'AuthController@resetPassword');

// Registration
$router->get('/register', function () { view('auth/register'); });
$router->get('/register/patient', function () { view('auth/register_patient'); });
$router->post('/register/patient', 'AuthController@registerPatient');
$router->get('/register/medecin', function () { view('auth/register_medecin'); });
$router->post('/register/medecin', 'AuthController@registerMedecin');
$router->get('/onboarding', 'PatientController@onboarding');

// "Settings" shortcut used by the layout
$router->get('/settings', function () {
    $targets = ['patient' => '/dashboard/patient/settings', 'medecin' => '/dashboard/medecin/settings', 'admin' => '/dashboard/admin/settings'];
    redirect($targets[getUserRole()] ?? '/login');
});

// Patient dashboard
$router->get('/dashboard/patient', 'PatientController@dashboard');
$router->post('/dashboard/patient/update-profile', 'PatientController@updateProfile');
$router->post('/dashboard/patient/change-password', 'PatientController@changePassword');
$router->post('/dashboard/patient/avatar', 'PatientController@uploadAvatar');
$router->post('/dashboard/patient/medical-info', 'PatientController@saveMedicalInfo');
$router->get('/dashboard/patient/profile', 'PatientController@profile');
$router->get('/dashboard/patient/settings', 'PatientController@settings');
$router->get('/dashboard/patient/notifications', 'PatientController@notifications');
$router->post('/dashboard/patient/consents', 'PatientController@saveConsents');
$router->post('/dashboard/patient/appointment/cancel', 'PatientController@handleCancelRendezVous');
$router->post('/dashboard/patient/appointment', 'PatientController@createRendezVous');
$router->post('/dashboard/patient/message', 'PatientController@sendMessage');
$router->get('/dashboard/patient/messages', 'PatientController@messages');
$router->post('/dashboard/patient/review', 'PatientController@addReview');
$router->get('/dashboard/patient/waitlist', 'PatientController@waitlist');
$router->post('/dashboard/patient/waitlist/join', 'PatientController@joinWaitlist');
$router->get('/dashboard/patient/symptoms', 'PatientController@symptomChecker');
$router->post('/dashboard/patient/symptoms', 'PatientController@symptomChecker');
$router->get('/dashboard/patient/vaccinations', 'PatientController@vaccinations');
$router->get('/dashboard/patient/documents', 'PatientController@documents');
$router->get('/dashboard/patient/prescriptions', 'PatientController@prescriptions');
$router->get('/dashboard/patient/family', 'PatientController@familyMembers');
$router->post('/dashboard/patient/family', 'PatientController@familyMembers');
$router->get('/dashboard/patient/history', 'PatientController@history');
$router->get('/dashboard/patient/timeline', 'PatientController@timeline');

// Appointments
$router->get('/rendezvous/new', 'PatientController@newRendezVous');
$router->get('/rendezvous/book', 'PatientController@bookRendezVous');
$router->get('/rendezvous/confirmation', 'PatientController@confirmationRendezVous');
$router->get('/rendezvous/details', 'RendezVousController@details');
$router->get('/rendezvous/{id}', 'RendezVousController@details');
$router->get('/teleconsultation', 'RendezVousController@joinRoom');

// Private files (access checked in DocumentController)
$router->get('/documents/{id}/download', 'DocumentController@download');
$router->get('/lab-results/{id}/download', 'DocumentController@labResults');

// Doctor dashboard
$router->get('/dashboard/medecin', 'MedecinController@dashboard');
$router->get('/dashboard/medecin/profile', 'MedecinController@profile');
$router->post('/dashboard/medecin/update-profile', 'MedecinController@updateProfile');
$router->post('/dashboard/medecin/avatar', 'MedecinController@uploadAvatar');
$router->post('/dashboard/medecin/change-password', 'MedecinController@changePassword');
$router->get('/dashboard/medecin/settings', 'MedecinController@settings');
$router->post('/dashboard/medecin/settings/notifications', 'MedecinController@updateNotifications');
$router->post('/dashboard/medecin/settings/appearance', 'MedecinController@updateAppearance');
$router->get('/dashboard/medecin/calendar', 'MedecinController@calendar');
$router->get('/dashboard/medecin/appointments/json', 'MedecinController@getAppointmentsJSON');
$router->get('/dashboard/medecin/disponibilites', 'MedecinController@disponibilites');
$router->post('/dashboard/medecin/disponibilites/add', 'MedecinController@addDisponibilite');
$router->post('/dashboard/medecin/disponibilites/delete', 'MedecinController@handleDeleteDisponibilite');
$router->get('/dashboard/medecin/patients', 'MedecinController@patients');
$router->get('/dashboard/medecin/patient/{id}/prescription', 'MedecinController@showPrescriptionForm');
$router->post('/dashboard/medecin/prescription', 'MedecinController@createPrescription');
$router->get('/dashboard/medecin/patient/{id}/documents', 'MedecinController@patientDocuments');
$router->get('/dashboard/medecin/patient/{id}/document/upload', 'MedecinController@showDocumentUploadForm');
$router->post('/dashboard/medecin/documents/upload', 'MedecinController@uploadDocument');
$router->get('/dashboard/medecin/patient/{id}/vaccinations', 'MedecinController@patientVaccinations');
$router->post('/dashboard/medecin/patient/{id}/vaccinations', 'MedecinController@patientVaccinations');
$router->get('/dashboard/medecin/patient/{id}/followup', 'MedecinController@showScheduleFollowup');
$router->post('/dashboard/medecin/followup', 'MedecinController@scheduleFollowup');
$router->get('/dashboard/medecin/rendezvous/{id}/lab-results', 'MedecinController@labResults');
$router->post('/dashboard/medecin/rendezvous/{id}/lab-results', 'MedecinController@labResults');
$router->post('/dashboard/medecin/rendezvous/{id}/teleconsultation', 'MedecinController@enableTeleconsultation');
$router->post('/dashboard/medecin/rendezvous/confirm', 'MedecinController@handleConfirmRendezVous');
$router->post('/dashboard/medecin/rendezvous/cancel', 'MedecinController@handleCancelRendezVous');
$router->get('/dashboard/medecin/notifications', 'MedecinController@notifications');
$router->get('/dashboard/medecin/history', 'MedecinController@history');
$router->get('/dashboard/medecin/documents', 'MedecinController@documents');
$router->get('/dashboard/medecin/messages', 'MedecinController@messages');
$router->post('/dashboard/medecin/messages/reply', 'MedecinController@replyMessage');
$router->get('/dashboard/medecin/waitlist', 'MedecinController@waitlist');
$router->post('/dashboard/medecin/waitlist', 'MedecinController@waitlist');

// Admin dashboard
$router->get('/dashboard/admin', 'AdminController@dashboard');
$router->get('/dashboard/admin/users', 'AdminController@users');
$router->post('/dashboard/admin/users/toggle', 'AdminController@toggleUserStatus');
$router->post('/dashboard/admin/users/delete', 'AdminController@deleteUser');
$router->post('/dashboard/admin/create', 'AdminController@createAdmin');
$router->get('/dashboard/admin/settings', 'AdminController@settings');
$router->post('/dashboard/admin/settings/update', 'AdminController@updateSettings');
$router->get('/dashboard/admin/export/{format}', 'AdminController@exportReport');
$router->get('/dashboard/admin/symptoms', 'AdminController@symptoms');
$router->post('/dashboard/admin/symptoms', 'AdminController@symptoms');
$router->get('/dashboard/admin/insurances', 'AdminController@insurances');
$router->post('/dashboard/admin/insurances', 'AdminController@insurances');
$router->get('/dashboard/admin/forum_moderation', 'AdminController@forum_moderation');
$router->post('/dashboard/admin/forum_moderation', 'AdminController@forum_moderation');
$router->get('/dashboard/admin/health', 'AdminController@system_health');
$router->get('/dashboard/admin/profile', 'AdminController@profile');
$router->post('/dashboard/admin/profile', 'AdminController@profile');

// Public pages
$router->get('/search', 'PublicController@search');
$router->get('/faq', 'PublicController@faq');
$router->get('/help', 'PublicController@help');
$router->get('/doctor/{id}', 'PublicController@doctorProfile');
$router->get('/contact', 'PublicController@contact');
$router->post('/contact', 'PublicController@contact');
$router->get('/emergency', 'PublicController@emergency');
$router->get('/privacy', 'PublicController@privacy');

// Forum
$router->get('/forum', 'ForumController@index');
$router->get('/forum/ask', 'ForumController@ask');
$router->post('/forum/ask', 'ForumController@ask');
$router->get('/forum/question/{id}', 'ForumController@show');
$router->post('/forum/question/{id}', 'ForumController@show');
