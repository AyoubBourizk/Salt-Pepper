<?php
/**
 * Medical Q&A forum: patients ask (shown anonymously), doctors answer.
 *
 *   GET        /forum                   list, optional ?specialty=
 *   GET|POST   /forum/ask               patients only
 *   GET|POST   /forum/question/{id}     question + answers; doctors post answers
 */

class ForumController {
    private PDO $db;

    public function __construct() {
        $this->db = getDBConnection();
    }

    private function specialties(): array {
        return $this->db->query("SELECT DISTINCT specialite FROM medecins WHERE specialite IS NOT NULL ORDER BY specialite")
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function index() {
        $specialty = trim((string) ($_GET['specialty'] ?? ''));
        $sql = "
            SELECT q.id, q.title, q.content, q.specialty, q.created_at, 'Patient' AS prenom,
                   (SELECT COUNT(*) FROM answers a WHERE a.id_question = q.id) AS answer_count
            FROM questions q
        ";
        $params = [];
        if ($specialty !== '') {
            $sql .= " WHERE q.specialty = ?";
            $params[] = $specialty;
        }
        $sql .= " ORDER BY q.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        view('forum/index', [
            'pageTitle' => 'Forum médical',
            'questions' => $stmt->fetchAll(),
            'specialties' => $this->specialties(),
            'specialty' => $specialty,
        ]);
    }

    public function ask() {
        if (!isLoggedIn() || getUserRole() !== 'patient') {
            setFlash('danger', 'Connectez-vous en tant que patient pour poser une question.');
            redirect('/login');
        }

        $specialties = $this->specialties();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requireCsrf('/forum/ask');
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $specialty = in_array($_POST['specialty'] ?? '', $specialties, true) ? $_POST['specialty'] : null;

            if ($title === '' || $content === '' || mb_strlen($title) > 255 || mb_strlen($content) > 5000) {
                $error = 'Titre (255 caractères max) et question (5000 max) requis.';
            } else {
                $stmt = $this->db->prepare("SELECT id FROM patients WHERE id_user = ?");
                $stmt->execute([getUserId()]);
                $patientId = $stmt->fetchColumn();

                if ($patientId) {
                    $this->db->prepare("INSERT INTO questions (id_patient, title, content, specialty) VALUES (?, ?, ?, ?)")
                        ->execute([$patientId, $title, $content, $specialty]);
                    setFlash('success', 'Votre question a été publiée.');
                    redirect('/forum');
                }
                $error = 'Profil patient introuvable.';
            }
        }

        view('forum/ask', ['pageTitle' => 'Poser une question', 'specialties' => $specialties, 'error' => $error]);
    }

    public function show($params = []) {
        $id = (int) ($params['id'] ?? 0);

        $stmt = $this->db->prepare("
            SELECT q.id, q.title, q.content, q.specialty, q.created_at, 'Patient' AS prenom
            FROM questions q
            WHERE q.id = ?
        ");
        $stmt->execute([$id]);
        $question = $stmt->fetch();

        if (!$question) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isLoggedIn() || getUserRole() !== 'medecin') {
                setFlash('danger', 'Seuls les médecins peuvent répondre.');
                redirect("/forum/question/$id");
            }
            requireCsrf("/forum/question/$id");
            $content = trim($_POST['content'] ?? '');

            if ($content === '' || mb_strlen($content) > 5000) {
                setFlash('danger', 'La réponse est vide ou trop longue (5000 caractères max).');
                redirect("/forum/question/$id");
            }

            $stmt = $this->db->prepare("SELECT id FROM medecins WHERE id_user = ?");
            $stmt->execute([getUserId()]);
            $medecinId = $stmt->fetchColumn();
            if ($medecinId) {
                $this->db->prepare("INSERT INTO answers (id_question, id_medecin, content) VALUES (?, ?, ?)")
                    ->execute([$id, $medecinId, $content]);
                setFlash('success', 'Votre réponse a été publiée avec succès.');
            }
            redirect("/forum/question/$id");
        }

        $stmt = $this->db->prepare("
            SELECT a.*, u.nom, u.prenom, m.specialite
            FROM answers a
            JOIN medecins m ON a.id_medecin = m.id
            JOIN users u ON m.id_user = u.id
            WHERE a.id_question = ?
            ORDER BY a.created_at ASC
        ");
        $stmt->execute([$id]);

        view('forum/show', [
            'pageTitle' => $question['title'],
            'question' => $question,
            'answers' => $stmt->fetchAll(),
            'id' => $id,
        ]);
    }
}
