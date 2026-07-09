<?php
class SystemModel extends BaseModel
{
    public function services(): array
    {
        return $this->fetchAll('SELECT * FROM system_services ORDER BY sort_order, id');
    }

    public function setting(string $key, string $default = ''): string
    {
        $row = $this->fetch('SELECT setting_value FROM system_settings WHERE setting_key = ?', [$key]);
        return $row ? (string)$row['setting_value'] : $default;
    }

    public function setSetting(string $key, string $value): void
    {
        $this->execute('INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$key, $value]);
    }

    public function eventStatus(): string
    {
        $status = strtolower($this->setting('event_status', 'running'));
        return $status === 'stopped' ? 'stopped' : 'running';
    }

    public function eventIsStopped(): bool
    {
        return $this->eventStatus() === 'stopped';
    }

    public function setEventStatus(string $status): void
    {
        $status = strtolower(trim($status)) === 'stopped' ? 'stopped' : 'running';
        $this->setSetting('event_status', $status);
        $this->execute("UPDATE system_services SET status = ?, percent_value = ? WHERE label IN ('Challenge CDN', 'Flag Validator', 'Training Labs')", [
            $status === 'stopped' ? 'PAUSED' : 'ONLINE',
            $status === 'stopped' ? 0 : 100,
        ]);
    }


    public function resetParticipantData(): array
    {
        $participantCountRow = $this->fetch("SELECT COUNT(*) AS total FROM users WHERE role = 'participant'");
        $solveCountRow = $this->fetch("SELECT COUNT(*) AS total FROM challenge_solves cs INNER JOIN users u ON u.id = cs.user_id WHERE u.role = 'participant'");
        $submissionCountRow = $this->fetch("SELECT COUNT(*) AS total FROM submissions s INNER JOIN users u ON u.id = s.user_id WHERE u.role = 'participant'");
        $hintCountRow = $this->fetch("SELECT COUNT(*) AS total FROM hint_unlocks hu INNER JOIN users u ON u.id = hu.user_id WHERE u.role = 'participant'");

        $this->db->beginTransaction();
        try {
            $this->execute("DELETE hu FROM hint_unlocks hu INNER JOIN users u ON u.id = hu.user_id WHERE u.role = 'participant'");
            $this->execute("DELETE cs FROM challenge_solves cs INNER JOIN users u ON u.id = cs.user_id WHERE u.role = 'participant'");
            $this->execute("DELETE s FROM submissions s INNER JOIN users u ON u.id = s.user_id WHERE u.role = 'participant'");
            $this->execute("DELETE FROM users WHERE role = 'participant'");
            $this->execute("UPDATE challenges SET solves_cache = 0");
            $this->execute("UPDATE users SET score_cache = 0, solved_count = 0, hint_spend = 0, last_solve_at = NULL WHERE role = 'admin'");
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }

        return [
            'participants' => (int)($participantCountRow['total'] ?? 0),
            'solves' => (int)($solveCountRow['total'] ?? 0),
            'submissions' => (int)($submissionCountRow['total'] ?? 0),
            'hints' => (int)($hintCountRow['total'] ?? 0),
        ];
    }

}
