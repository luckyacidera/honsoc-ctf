<?php
class SubmissionModel extends BaseModel
{
    public function recent(int $limit = 20): array
    {
        $limit = max(1, min(100, $limit));
        return $this->fetchAll("\n            SELECT sub.*, u.agent_name, c.title AS challenge_title\n            FROM submissions sub\n            JOIN users u ON u.id = sub.user_id AND u.role = 'participant' AND u.is_active = 1\n            JOIN challenges c ON c.id = sub.challenge_id\n            ORDER BY sub.created_at DESC\n            LIMIT $limit\n        ");
    }

    public function scoreTimeline(int $limit = 6): array
    {
        $limit = max(1, min(25, $limit));
        return $this->fetchAll("\n            SELECT COALESCE(DATE_FORMAT(last_solve_at, '%H:%i'), '--:--') AS time_label,\n                   agent_name,\n                   score_cache AS points\n            FROM users\n            WHERE role = 'participant' AND is_active = 1 AND score_cache > 0\n            ORDER BY score_cache DESC, COALESCE(last_solve_at, '9999-12-31 23:59:59') ASC\n            LIMIT $limit\n        ");
    }
}
