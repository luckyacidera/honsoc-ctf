<?php
class AuthController extends BaseController
{
    public function login(): void
    {
        if ($this->currentUser()) {
            redirect('page=hub');
        }
        $flash = $this->getFlash();
        $this->render('auth', ['mode' => 'login', 'flash' => $flash], false);
    }

    public function register(): void
    {
        if ($this->currentUser()) {
            redirect('page=hub');
        }
        $flash = $this->getFlash();
        $this->render('auth', ['mode' => 'register', 'flash' => $flash], false);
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
        $_SESSION[SESSION_USER_KEY] = (int)$user['id'];
        $this->users->touchLogin((int)$user['id']);
        redirect('page=hub');
    }

    public function doRegister(): void
    {
        $agentName = trim((string)$this->post('agent_name'));
        $facebookName = trim((string)$this->post('facebook_name'));
        if ($agentName === '' || $facebookName === '') {
            $this->flash('error', 'Agent name and Facebook name are required.');
            redirect('page=auth&action=register');
        }
        if ($this->users->findByAgentName($agentName)) {
            $this->flash('error', 'Agent name already registered. Login instead.');
            redirect('page=auth&action=register');
        }
        $id = $this->users->register($agentName, $facebookName);
        $_SESSION[SESSION_USER_KEY] = $id;
        redirect('page=hub');
    }

    public function logout(): void
    {
        unset($_SESSION[SESSION_USER_KEY]);
        redirect('page=auth&action=login');
    }
}
