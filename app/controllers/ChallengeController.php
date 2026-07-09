<?php
class ChallengeController extends BaseController
{
    private ChallengeModel $challenges;

    public function __construct()
    {
        parent::__construct();
        $this->challenges = new ChallengeModel();
    }

    public function show(): void
    {
        $user = $this->requireEventOpenOrAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $challenge = $this->challenges->find($id);
        if (!$challenge || (!$challenge['is_visible'] && $user['role'] !== 'admin')) {
            http_response_code(404);
            $this->render('error', ['message' => 'Challenge not found.']);
            return;
        }
        $flash = $this->getFlash();
        $this->render('challenge_detail', [
            'user' => $user,
            'challenge' => $challenge,
            'solved' => ($user['role'] ?? '') === 'participant' && $this->challenges->isSolved((int)$user['id'], $id),
            'unlockedHintIds' => ($user['role'] ?? '') === 'admin' ? array_map('intval', array_column($challenge['hints'], 'id')) : $this->challenges->unlockedHintIds((int)$user['id'], $id),
            'flash' => $flash,
        ]);
    }

    public function submit(): void
    {
        $user = $this->requireEventOpenOrAdmin();
        $id = (int)($_POST['challenge_id'] ?? 0);
        $flag = trim((string)($_POST['flag'] ?? ''));
        if ($flag === '') {
            $this->flash('error', 'Flag input is required.');
            redirect('page=challenge&action=show&id=' . $id);
        }
        $correct = $this->challenges->submitFlag((int)$user['id'], $id, $flag);
        if (($user['role'] ?? '') === 'admin') {
            $this->flash($correct ? 'success' : 'error', $correct ? 'Correct flag. Admin checks are not counted in solves, rankings, or live feed.' : 'Incorrect flag. Try again.');
        } else {
            $this->flash($correct ? 'success' : 'error', $correct ? 'Challenge solved.' : 'Incorrect flag. Try again.');
        }
        redirect('page=challenge&action=show&id=' . $id);
    }

    public function unlockHint(): void
    {
        $user = $this->requireEventOpenOrAdmin();
        $hintId = (int)($_POST['hint_id'] ?? 0);
        $challengeId = (int)($_POST['challenge_id'] ?? 0);
        $hint = $this->challenges->unlockHint((int)$user['id'], $hintId);
        $this->flash($hint ? 'success' : 'error', $hint ? 'Hint unlocked.' : 'Hint not found.');
        redirect('page=challenge&action=show&id=' . $challengeId);
    }

    public function download(): void
    {
        $user = $this->requireEventOpenOrAdmin();
        $attachmentId = (int)($_GET['attachment_id'] ?? 0);
        $row = Database::connect()->prepare('SELECT * FROM challenge_attachments WHERE id = ?');
        $row->execute([$attachmentId]);
        $attachment = $row->fetch(PDO::FETCH_ASSOC);
        if (!$attachment) {
            http_response_code(404);
            echo 'Attachment not found.';
            return;
        }
        $path = ROOT_PATH . '/' . ltrim($attachment['path'], '/');
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Attachment file missing on server.';
            return;
        }
        header('Content-Type: ' . ($attachment['mime_type'] ?: 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . basename($attachment['original_filename']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }
}
