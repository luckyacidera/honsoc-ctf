<?php
class HomeController extends BaseController
{
    public function index(): void
    {
        $user = $this->requireAuth();
        $challenges = new ChallengeModel();
        $category = $_GET['category'] ?? null;
        $this->render('hub', [
            'user' => $user,
            'categories' => $challenges->categories(),
            'challenges' => $challenges->visibleChallenges($category ?: null),
            'activeCategory' => $category ?: 'all',
            'solvedIds' => $this->users->solvedIds((int)$user['id']),
        ]);
    }
}
