<?php
class LabController extends BaseController
{
    private array $flags = [
        'sqli' => 'HONSOC{sqli_filter_bypass}',
    ];

    public function index(): void
    {
        redirect('page=hub');
    }

    public function sqli(): void
    {
        $this->requireEventOpenOrAdmin();
        $username = (string)($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $attempted = $_SERVER['REQUEST_METHOD'] === 'POST';
        $payload = $username . ' ' . $password;
        $success = false;
        if ($attempted) {
            $success = (bool)preg_match('~(?:\'|")\s*or\s*(?:\'1\'\s*=\s*\'1\'|1\s*=\s*1|true)\s*(?:--|#|/\*)?~i', $payload)
                || (bool)preg_match('~admin(?:\'|")\s*(?:--|#)~i', $payload)
                || (bool)preg_match('~(?:\'|")or(?:\'1\'=\'1\'|1=1|true)(?:#|--|/\*)?~i', str_replace(' ', '', $payload));
        }
        $this->render('lab', [
            'lab' => 'sqli',
            'title' => 'SQL Injection Practice Login',
            'flag' => $success ? $this->flags['sqli'] : '',
            'attempted' => $attempted,
            'username' => $username,
            'password' => $password,
            'challengeId' => (int)($_GET['challenge'] ?? 8),
        ]);
    }

    public function source(): void { $this->removed(); }
    public function robots(): void { $this->removed(); }
    public function hidden(): void { $this->removed(); }
    public function cookie(): void { $this->removed(); }
    public function js(): void { $this->removed(); }
    public function css(): void { $this->removed(); }
    public function headers(): void { $this->removed(); }

    private function removed(): void
    {
        http_response_code(404);
        $this->render('error', ['message' => 'This lab was removed because the event now uses mobile-friendly challenges only.']);
    }
}
