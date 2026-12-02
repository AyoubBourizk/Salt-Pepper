<?php
/**
 * Serves private medical files (documents, lab results) after an access check.
 * Files live in storage/ which is never reachable directly over HTTP.
 */

require_once __DIR__ . '/../includes/autoload.php';

class DocumentController {
    private PDO $db;

    public function __construct() {
        if (!isLoggedIn()) {
            setFlash('danger', 'Veuillez vous connecter pour accéder au portail.');
            redirect('/login');
        }
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * GET /documents/{id}/download
     */
    public function download($params) {
        $id = (int) (is_array($params) ? ($params['id'] ?? 0) : $params);

        $stmt = $this->db->prepare("SELECT id, patient_id, file_url FROM dossiers WHERE id = ?");
        $stmt->execute([$id]);
        $doc = $stmt->fetch();

        if (!$doc || empty($doc['file_url']) || !$this->canAccessPatient((int) $doc['patient_id'])) {
            $this->deny();
        }

        $this->send($doc['file_url'], ['storage/documents', 'assets/uploads/documents']);
    }

    /**
     * GET /lab-results/{id}/download  (id = appointment id)
     */
    public function labResults($params) {
        $id = (int) (is_array($params) ? ($params['id'] ?? 0) : $params);

        $stmt = $this->db->prepare("SELECT id, id_patient, lab_results_file FROM rendezvous WHERE id = ?");
        $stmt->execute([$id]);
        $rdv = $stmt->fetch();

        if (!$rdv || empty($rdv['lab_results_file']) || !$this->canAccessPatient((int) $rdv['id_patient'])) {
            $this->deny();
        }

        $this->send($rdv['lab_results_file'], ['storage/lab_results', 'assets/uploads/lab_results', 'assets/uploads']);
    }

    /**
     * Patients see their own files (and their family members'), doctors see their patients' files.
     */
    private function canAccessPatient(int $patientId): bool {
        $userId = getUserId();

        switch (getUserRole()) {
            case 'patient':
                $stmt = $this->db->prepare("
                    SELECT 1 FROM patients p
                    LEFT JOIN patients owner ON owner.id_user = ?
                    WHERE p.id = ? AND (p.id_user = ? OR p.primary_account_id = owner.id)
                    LIMIT 1
                ");
                $stmt->execute([$userId, $patientId, $userId]);
                return (bool) $stmt->fetchColumn();

            case 'medecin':
                $medecin = (new Medecin($this->db))->getMedecinByUserId($userId);
                return $medecin && (new Medecin($this->db))->hasPatient($medecin['id'], $patientId);

            default:
                return false;
        }
    }

    /**
     * Stream a stored file. Only the base name is used, so a stored value can never
     * point outside the allowed folders.
     */
    private function send(string $stored, array $folders): void {
        $name = basename(str_replace('\\', '/', $stored));
        $root = realpath(__DIR__ . '/..');

        foreach ($folders as $folder) {
            $path = realpath($root . '/' . $folder . '/' . $name);
            if ($path && is_file($path) && strpos($path, $root) === 0) {
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
                if (!in_array($mime, array_keys(DOCUMENT_MIME_TYPES), true)) {
                    $mime = 'application/octet-stream';
                }

                header('Content-Type: ' . $mime);
                header('Content-Length: ' . filesize($path));
                header('Content-Disposition: inline; filename="' . $name . '"');
                header('X-Content-Type-Options: nosniff');
                header('Cache-Control: private, no-store');
                readfile($path);
                exit;
            }
        }

        http_response_code(404);
        exit('Fichier introuvable.');
    }

    private function deny(): void {
        http_response_code(403);
        view('errors/403');
        exit;
    }
}
