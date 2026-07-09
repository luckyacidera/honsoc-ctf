<?php
class SubmissionModel extends BaseModel
{
    public function recent(int $limit = 20): array
    {
        $limit = max(1, min(100, $limit));
        return $this->fetchAll("
            SELECT sub.*, u.agent_name, c.title AS challenge_title
            FROM submissions sub
            JOIN users u ON u.id = sub.user_id
            JOIN challenges c ON c.id = sub.challenge_id
            ORDER BY sub.created_at DESC
            LIMIT $limit
        ");
    }

    public function scoreTimeline(): array
    {
        return $this->fetchAll("
            SELECT TIME_FORMAT(s.solved_at, '%H:%i') AS time_label, u.agent_name, SUM(c.points) AS points
            FROM challenge_solves s
            JOIN users u ON u.id = s.user_id
            JOIN challenges c ON c.id = s.challenge_id
            GROUP BY TIME_FORMAT(s.solved_at, '%H:%i'), u.agent_name
            ORDER BY MIN(s.solved_at) ASC
        ");
    }
}
