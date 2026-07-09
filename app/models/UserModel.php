<?php
class UserModel extends BaseModel
{
    public function findById(int $id): ?array
    {
        return $this->fetch('SELECT * FROM users WHERE id = ? AND is_active = 1', [$id]);
    }

    public function findByAgentName(string $agentName): ?array
    {
        return $this->fetch('SELECT * FROM users WHERE LOWER(agent_name) = LOWER(?) AND is_active = 1', [$agentName]);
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
        $earned = $this->fetch('SELECT COALESCE(SUM(c.points), 0) AS total FROM challenge_solves s JOIN challenges c ON c.id = s.challenge_id WHERE s.user_id = ?', [$userId]);
        $spent = $this->fetch('SELECT COALESCE(SUM(h.cost), 0) AS total FROM hint_unlocks u JOIN challenge_hints h ON h.id = u.hint_id WHERE u.user_id = ?', [$userId]);
        return (int)($earned['total'] ?? 0) - (int)($spent['total'] ?? 0);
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
        $score = $this->getScore($userId);
        $rows = $this->fetchAll("
            SELECT u.id, COALESCE(points.earned, 0) - COALESCE(hints.spent, 0) AS score
            FROM users u
            LEFT JOIN (
                SELECT s.user_id, SUM(c.points) AS earned
                FROM challenge_solves s
                JOIN challenges c ON c.id = s.challenge_id
                GROUP BY s.user_id
            ) points ON points.user_id = u.id
            LEFT JOIN (
                SELECT hu.user_id, SUM(ch.cost) AS spent
                FROM hint_unlocks hu
                JOIN challenge_hints ch ON ch.id = hu.hint_id
                GROUP BY hu.user_id
            ) hints ON hints.user_id = u.id
            WHERE u.role = 'participant'
        ");
        $better = 0;
        foreach ($rows as $row) {
            if ((int)$row['id'] !== $userId && (int)$row['score'] > $score) {
                $better++;
            }
        }
        return $better + 1;
    }

    public function leaderboard(): array
    {
        return $this->fetchAll("
            SELECT u.id, u.agent_name, u.facebook_name, u.last_login_at,
                COALESCE(points.earned, 0) - COALESCE(hints.spent, 0) AS score,
                COALESCE(points.solved_count, 0) AS solved_count,
                COALESCE(lastsolve.last_solve, u.last_login_at) AS last_solve
            FROM users u
            LEFT JOIN (
                SELECT s.user_id, SUM(c.points) AS earned, COUNT(*) AS solved_count
                FROM challenge_solves s
                JOIN challenges c ON c.id = s.challenge_id
                GROUP BY s.user_id
            ) points ON points.user_id = u.id
            LEFT JOIN (
                SELECT hu.user_id, SUM(h.cost) AS spent
                FROM hint_unlocks hu
                JOIN challenge_hints h ON h.id = hu.hint_id
                GROUP BY hu.user_id
            ) hints ON hints.user_id = u.id
            LEFT JOIN (
                SELECT user_id, MAX(solved_at) AS last_solve
                FROM challenge_solves
                GROUP BY user_id
            ) lastsolve ON lastsolve.user_id = u.id
            WHERE u.role = 'participant' AND u.is_active = 1
            ORDER BY score DESC, last_solve ASC
        ");
    }

    public function totalParticipants(): int
    {
        $row = $this->fetch("SELECT COUNT(*) AS total FROM users WHERE role = 'participant' AND is_active = 1");
        return (int)($row['total'] ?? 0);
    }

    public function activeNowCount(): int
    {
        $row = $this->fetch("SELECT COUNT(*) AS total FROM users WHERE role = 'participant' AND last_login_at >= DATE_SUB(NOW(), INTERVAL 30 MINUTE)");
        return (int)($row['total'] ?? 0);
    }
}
