<?php
class AuthController extends BaseController
{
    public function login(): void
    {
        $current = $this->currentUser();
        if ($current) {
            if ($this->eventIsStopped() && ($current['role'] ?? '') !== 'admin') {
                unset($_SESSION[SESSION_USER_KEY]);
                session_regenerate_id(true);
            } else {
                redirect(($current['role'] ?? '') === 'admin' ? 'page=admin&action=dashboard' : 'page=hub');
            }
        }
        $flash = $this->getFlash();
        $this->render('auth', [
            'mode' => 'login',
            'flash' => $flash,
            'eventStopped' => $this->eventIsStopped(),
        ], false);
    }

    public function register(): void
    {
        if ($this->eventIsStopped()) {
            $this->render('auth', [
                'mode' => 'register',
                'flash' => $this->getFlash(),
                'eventStopped' => true,
                ], false);
            return;
        }
        if ($this->currentUser()) {
            redirect('page=hub');
        }
        $flash = $this->getFlash();
        $this->render('auth', [
            'mode' => 'register',
            'flash' => $flash,
            'eventStopped' => false,
        ], false);
    }

    public function doLogin(): void
    {
        $agentName = trim((string)$this->post('agent_name'));
        if ($agentName === '') {
            $this->flash('error', 'Agent name required.');
            redirect('page=auth&action=login');
        }
        $user = $this->users->findByAgentName($agentName);
        if (!$user) {
            $this->flash('error', 'Agent not found. Register first.');
            redirect('page=auth&action=login');
        }
        if ($this->eventIsStopped() && ($user['role'] ?? '') !== 'admin') {
            $this->flash('error', 'Only admin accounts can log in.');
            redirect('page=auth&action=login');
        }
        session_regenerate_id(true);
        $_SESSION[SESSION_USER_KEY] = (int)$user['id'];
        $this->users->touchLogin((int)$user['id']);
        redirect(($user['role'] ?? '') === 'admin' ? 'page=admin&action=dashboard' : 'page=hub');
    }

    public function doRegister(): void
    {
        if ($this->eventIsStopped()) {
            redirect('page=auth&action=register');
        }
        $agentName = trim((string)$this->post('agent_name'));
        $facebookName = trim((string)$this->post('facebook_name'));
        if ($agentName === '' || $facebookName === '') {
            $this->flash('error', 'Agent name and Facebook account are required.');
            redirect('page=auth&action=register');
        }
        if ($this->users->findByAgentName($agentName)) {
            $this->flash('error', 'Agent name already registered. Login instead.');
            redirect('page=auth&action=register');
        }
        try {
            $id = $this->users->register($agentName, $facebookName);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $this->flash('error', 'Agent name already registered. Login instead.');
                redirect('page=auth&action=register');
            }
            throw $e;
        }
        session_regenerate_id(true);
        $_SESSION[SESSION_USER_KEY] = $id;
        redirect('page=hub');
    }

    public function logout(): void
    {
        unset($_SESSION[SESSION_USER_KEY]);
        session_regenerate_id(true);
        redirect('page=hub');
    }
}
