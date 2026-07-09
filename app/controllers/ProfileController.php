<?php
class ProfileController extends BaseController
{
    public function index(): void
    {
        $user = $this->requireAuth();
        $challengeModel = new ChallengeModel();
        $flash = $this->getFlash();
        $this->render('profile', [
            'user' => $user,
            'scoreValue' => $this->users->getScore((int)$user['id']),
            'rankValue' => $user['role'] === 'participant' ? $this->users->getRank((int)$user['id']) : 0,
            'solvedChallenges' => $challengeModel->solvedByUser((int)$user['id']),
            'categoryBreakdown' => $challengeModel->categoryBreakdownForUser((int)$user['id']),
            'eventStatus' => $this->system->eventStatus(),
            'flash' => $flash,
        ]);
    }
}
