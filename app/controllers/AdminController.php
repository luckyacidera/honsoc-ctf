<?php
class AdminController extends BaseController
{
    private ChallengeModel $challenges;
    private SubmissionModel $submissions;

    public function __construct()
    {
        parent::__construct();
        $this->challenges = new ChallengeModel();
        $this->submissions = new SubmissionModel();
        $this->system = new SystemModel();
    }

    public function index(): void
    {
        $this->dashboard();
    }

    public function dashboard(): void
    {
        $this->requireAdmin();
        $flash = $this->getFlash();
        $this->render('admin/dashboard', [
            'tab' => 'dashboard',
            'flash' => $flash,
            'totalParticipants' => $this->users->totalParticipants(),
            'totalSolves' => $this->challenges->totalSolves(),
            'totalChallenges' => $this->challenges->totalChallenges(),
            'activeNow' => $this->users->activeNowCount(),
            'services' => $this->system->services(),
            'categoryStats' => $this->challenges->solvesByCategory(),
            'recentSubmissions' => $this->submissions->recent(20),
        ]);
    }



    public function toggleEvent(): void
    {
        $this->requireAdmin();
        $status = strtolower((string)($_POST['status'] ?? 'running')) === 'stopped' ? 'stopped' : 'running';
        $this->system->setEventStatus($status);
        $return = (string)($_POST['return'] ?? 'profile');
        redirect($return === 'profile' ? 'page=profile' : 'page=admin&action=dashboard');
    }



    public function resetUserData(): void
    {
        $this->requireAdmin();
        if (strtolower((string)($_SERVER['REQUEST_METHOD'] ?? 'GET')) !== 'post') {
            redirect('page=profile');
        }

        $confirm = (string)($_POST['confirm_reset'] ?? '');
        if ($confirm !== 'YES_RESET_USER_DATA') {
            $this->flash('error', 'Fresh start was cancelled.');
            redirect('page=profile');
        }

        $deleted = $this->system->resetParticipantData();
        $this->flash('success', 'Fresh start complete. Deleted ' . $deleted['participants'] . ' participant account(s), ' . $deleted['solves'] . ' solve(s), ' . $deleted['submissions'] . ' submission(s), and ' . $deleted['hints'] . ' hint unlock(s).');
        redirect('page=profile');
    }

    public function leaderboard(): void
    {
        $this->requireAdmin();
        $this->render('admin/leaderboard', [
            'tab' => 'leaderboard',
            'leaderboard' => $this->users->leaderboard(100),
            'timeline' => $this->submissions->scoreTimeline(6),
        ]);
    }

    public function challenges(): void
    {
        $this->requireAdmin();
        $flash = $this->getFlash();
        $this->render('admin/challenges', [
            'tab' => 'challenges',
            'challenges' => $this->challenges->allChallenges(),
            'flash' => $flash,
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $flash = $this->getFlash();
        $this->render('admin/create', [
            'tab' => 'create',
            'categories' => $this->challenges->categories(),
            'difficulties' => $this->challenges->difficulties(),
            'flash' => $flash,
        ]);
    }

    public function store(): void
    {
        $user = $this->requireAdmin();
        $title = trim((string)($_POST['title'] ?? ''));
        $flag = trim((string)($_POST['flag'] ?? ''));
        if ($title === '' || $flag === '') {
            $this->flash('error', 'Title and flag are required.');
            redirect('page=admin&action=create');
        }

        $attachment = null;
        if (!empty($_FILES['asset']['name']) && $_FILES['asset']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir(UPLOAD_PATH)) {
                mkdir(UPLOAD_PATH, 0775, true);
            }
            $original = basename($_FILES['asset']['name']);
            $stored = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $original);
            $destination = UPLOAD_PATH . '/' . $stored;
            if (move_uploaded_file($_FILES['asset']['tmp_name'], $destination)) {
                $attachment = [
                    'original_filename' => $original,
                    'stored_filename' => $stored,
                    'path' => 'public/uploads/challenges/' . $stored,
                    'mime_type' => $_FILES['asset']['type'] ?? 'application/octet-stream',
                    'file_size' => (int)($_FILES['asset']['size'] ?? 0),
                ];
            }
        }

        $hints = [];
        $hintTexts = $_POST['hint_text'] ?? [];
        $hintCosts = $_POST['hint_cost'] ?? [];
        foreach ($hintTexts as $i => $text) {
            $hints[] = ['text' => $text, 'cost' => $hintCosts[$i] ?? 0];
        }

        $id = $this->challenges->create([
            'title' => $title,
            'category_id' => $_POST['category_id'] ?? 0,
            'difficulty_id' => $_POST['difficulty_id'] ?? 0,
            'points' => $_POST['points'] ?? 0,
            'description' => $_POST['description'] ?? '',
            'flag' => $flag,
            'is_visible' => isset($_POST['is_visible']),
            'created_by' => $user['id'],
        ], $hints, $attachment);

        $this->flash('success', 'Challenge deployed.');
        redirect('page=challenge&action=show&id=' . $id);
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->challenges->delete($id);
            $this->flash('success', 'Challenge removed.');
        }
        redirect('page=admin&action=challenges');
    }

    public function qr(): void
    {
        $this->requireAdmin();
        $this->render('admin/qr', [
            'tab' => 'qr',
            'qrUrl' => $this->system->setting('qr_url', url('page=auth&action=register')),
            'qrLabel' => $this->system->setting('qr_label', 'Scan to join HONSOC CTF!'),
        ]);
    }

    public function updateQr(): void
    {
        $this->requireAdmin();
        $this->system->setSetting('qr_url', trim((string)($_POST['qr_url'] ?? '')));
        $this->system->setSetting('qr_label', trim((string)($_POST['qr_label'] ?? '')));
        redirect('page=admin&action=qr');
    }
}
