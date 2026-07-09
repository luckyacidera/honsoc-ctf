<?php
class UserModel extends BaseModel
{
    public function findById(int $id): ?array
    {
        return $this->fetch('SELECT * FROM users WHERE id = ? AND is_active = 1', [$id]);
    }

    public function findByAgentName(string $agentName): ?array
    {
        // The table collation is utf8mb4_unicode_ci, so this remains case-insensitive while still using the UNIQUE agent_name index.
        return $this->fetch('SELECT * FROM users WHERE agent_name = ? AND is_active = 1 LIMIT 1', [$agentName]);
    }

    public function register(string $agentName, string $facebookName): int
    {
        $this->execute(
            "INSERT INTO users (agent_name, facebook_name, role, last_login_at) VALUES (?, ?, 'participant', NOW())",
            [$agentName, $facebookName]
        );
        return (int)$this->db->lastInsertId();
    }

    public function touchLogin(int $userId): void
    {
        $this->execute('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$userId]);
    }

    public function getScore(int $userId): int
    {
        $row = $this->fetch('SELECT score_cache FROM users WHERE id = ? AND is_active = 1', [$userId]);
        return (int)($row['score_cache'] ?? 0);
    }

    public function solvedIds(int $userId): array
    {
        $rows = $this->fetchAll('SELECT challenge_id FROM challenge_solves WHERE user_id = ?', [$userId]);
        return array_map('intval', array_column($rows, 'challenge_id'));
    }

    public function unlockedHintIds(int $userId): array
    {
        $rows = $this->fetchAll('SELECT hint_id FROM hint_unlocks WHERE user_id = ?', [$userId]);
        return array_map('intval', array_column($rows, 'hint_id'));
    }

    public function getRank(int $userId): int
    {
        $user = $this->fetch('SELECT id, role, score_cache, last_solve_at FROM users WHERE id = ? AND is_active = 1', [$userId]);
        if (!$user || $user['role'] !== 'participant' || (int)$user['score_cache'] <= 0) {
            return 0;
        }

        $score = (int)$user['score_cache'];
        $lastSolve = $user['last_solve_at'] ?: '9999-12-31 23:59:59';
        $row = $this->fetch("\n            SELECT COUNT(*) AS better\n            FROM users\n            WHERE role = 'participant'\n              AND is_active = 1\n              AND (\n                    score_cache > ?\n                    OR (score_cache = ? AND COALESCE(last_solve_at, '9999-12-31 23:59:59') < ?)\n                  )\n        ", [$score, $score, $lastSolve]);
        return (int)($row['better'] ?? 0) + 1;
    }

    public function leaderboard(int $limit = 100): array
    {
        $limit = max(1, min(500, $limit));
        return $this->fetchAll("\n            SELECT id, agent_name, facebook_name, last_login_at,\n                   score_cache AS score, solved_count,\n                   COALESCE(last_solve_at, last_login_at, created_at) AS last_solve\n            FROM users\n            WHERE role = 'participant' AND is_active = 1\n            ORDER BY score_cache DESC, COALESCE(last_solve_at, '9999-12-31 23:59:59') ASC, id ASC\n            LIMIT $limit\n        ");
    }

    public function totalParticipants(): int
    {
        $row = $this->fetch("SELECT COUNT(*) AS total FROM users WHERE role = 'participant' AND is_active = 1");
        return (int)($row['total'] ?? 0);
    }

    public function activeNowCount(): int
    {
        $row = $this->fetch("SELECT COUNT(*) AS total FROM users WHERE role = 'participant' AND is_active = 1 AND last_login_at >= DATE_SUB(NOW(), INTERVAL 30 MINUTE)");
        return (int)($row['total'] ?? 0);
    }
}
