<?php
class HomeController extends BaseController
{
    public function index(): void
    {
        $current = $this->currentUser();
        $eventStatus = $this->system->eventStatus();
        if (!$current || ($eventStatus === 'stopped' && ($current['role'] ?? '') !== 'admin')) {
            if ($current && ($current['role'] ?? '') !== 'admin') {
                unset($_SESSION[SESSION_USER_KEY]);
                session_regenerate_id(true);
            }
            $flash = $this->getFlash();
            $this->render('public_leaderboard', [
                'leaderboard' => $this->users->leaderboard(50),
                'eventStatus' => $eventStatus,
                'flash' => $flash,
                'hideSplash' => true,
            ], false);
            return;
        }

        $user = $current;
        $challenges = new ChallengeModel();
        $category = $_GET['category'] ?? null;
        $this->render('hub', [
            'user' => $user,
            'categories' => $challenges->categories(),
            'challenges' => $challenges->visibleChallenges($category ?: null),
            'activeCategory' => $category ?: 'all',
            'solvedIds' => ($user['role'] ?? '') === 'participant' ? $this->users->solvedIds((int)$user['id']) : [],
            'eventStatus' => $eventStatus,
        ]);
    }
}
