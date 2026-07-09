<?php
class ChallengeModel extends BaseModel
{
    public function categories(): array
    {
        return $this->fetchAll('SELECT * FROM categories ORDER BY sort_order, name');
    }

    public function difficulties(): array
    {
        return $this->fetchAll('SELECT * FROM difficulties ORDER BY sort_order, name');
    }

    public function visibleChallenges(?string $categorySlug = null): array
    {
        $params = [];
        $where = 'WHERE c.is_visible = 1';
        if ($categorySlug) {
            $where .= ' AND cat.slug = ?';
            $params[] = $categorySlug;
        }
        return $this->fetchAll("
            SELECT c.*, cat.name AS category_name, cat.slug AS category_slug, cat.icon_key,
                   d.name AS difficulty_name, d.badge_color, d.glow_color,
                   COUNT(DISTINCT s.id) AS solve_count,
                   COUNT(DISTINCT h.id) AS hint_count,
                   COUNT(DISTINCT a.id) AS attachment_count
            FROM challenges c
            JOIN categories cat ON cat.id = c.category_id
            JOIN difficulties d ON d.id = c.difficulty_id
            LEFT JOIN challenge_solves s ON s.challenge_id = c.id
            LEFT JOIN challenge_hints h ON h.challenge_id = c.id
            LEFT JOIN challenge_attachments a ON a.challenge_id = c.id
            $where
            GROUP BY c.id, cat.id, d.id
            ORDER BY cat.sort_order, d.sort_order, c.points ASC, c.title
        ", $params);
    }

    public function allChallenges(): array
    {
        return $this->fetchAll("
            SELECT c.*, cat.name AS category_name, cat.slug AS category_slug, cat.icon_key,
                   d.name AS difficulty_name, d.badge_color, d.glow_color,
                   COUNT(DISTINCT s.id) AS solve_count, COUNT(DISTINCT a.id) AS attachment_count
            FROM challenges c
            JOIN categories cat ON cat.id = c.category_id
            JOIN difficulties d ON d.id = c.difficulty_id
            LEFT JOIN challenge_solves s ON s.challenge_id = c.id
            LEFT JOIN challenge_attachments a ON a.challenge_id = c.id
            GROUP BY c.id, cat.id, d.id
            ORDER BY c.id ASC
        ");
    }

    public function find(int $id): ?array
    {
        $challenge = $this->fetch("
            SELECT c.*, cat.name AS category_name, cat.slug AS category_slug, cat.icon_key,
                   d.name AS difficulty_name, d.badge_color, d.glow_color,
                   COUNT(DISTINCT s.id) AS solve_count
            FROM challenges c
            JOIN categories cat ON cat.id = c.category_id
            JOIN difficulties d ON d.id = c.difficulty_id
            LEFT JOIN challenge_solves s ON s.challenge_id = c.id
            WHERE c.id = ?
            GROUP BY c.id, cat.id, d.id
        ", [$id]);
        if (!$challenge) {
            return null;
        }
        $challenge['hints'] = $this->hints($id);
        $challenge['attachments'] = $this->attachments($id);
        return $challenge;
    }

    public function hints(int $challengeId): array
    {
        return $this->fetchAll('SELECT * FROM challenge_hints WHERE challenge_id = ? ORDER BY hint_order', [$challengeId]);
    }

    public function attachments(int $challengeId): array
    {
        return $this->fetchAll('SELECT * FROM challenge_attachments WHERE challenge_id = ? ORDER BY id', [$challengeId]);
    }

    public function isSolved(int $userId, int $challengeId): bool
    {
        return (bool)$this->fetch('SELECT id FROM challenge_solves WHERE user_id = ? AND challenge_id = ?', [$userId, $challengeId]);
    }

    public function submitFlag(int $userId, int $challengeId, string $flag): bool
    {
        $challenge = $this->fetch('SELECT flag FROM challenges WHERE id = ?', [$challengeId]);
        if (!$challenge) {
            return false;
        }
        $correct = hash_equals((string)$challenge['flag'], trim($flag));
        $this->execute('INSERT INTO submissions (user_id, challenge_id, submitted_flag, is_correct) VALUES (?, ?, ?, ?)', [$userId, $challengeId, trim($flag), $correct ? 1 : 0]);
        if ($correct) {
            $this->execute('INSERT IGNORE INTO challenge_solves (user_id, challenge_id) VALUES (?, ?)', [$userId, $challengeId]);
        }
        return $correct;
    }

    public function unlockHint(int $userId, int $hintId): ?array
    {
        $hint = $this->fetch('SELECT h.* FROM challenge_hints h WHERE h.id = ?', [$hintId]);
        if (!$hint) {
            return null;
        }
        $this->execute('INSERT IGNORE INTO hint_unlocks (user_id, hint_id) VALUES (?, ?)', [$userId, $hintId]);
        return $hint;
    }

    public function unlockedHintIds(int $userId, int $challengeId): array
    {
        $rows = $this->fetchAll("
            SELECT h.id
            FROM hint_unlocks u
            JOIN challenge_hints h ON h.id = u.hint_id
            WHERE u.user_id = ? AND h.challenge_id = ?
        ", [$userId, $challengeId]);
        return array_map('intval', array_column($rows, 'id'));
    }

    public function create(array $data, array $hints, ?array $attachment): int
    {
        $this->db->beginTransaction();
        try {
            $this->execute("
                INSERT INTO challenges (title, category_id, difficulty_id, points, description, flag, is_visible, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ", [
                $data['title'], (int)$data['category_id'], (int)$data['difficulty_id'], (int)$data['points'],
                $data['description'], $data['flag'], !empty($data['is_visible']) ? 1 : 0, $data['created_by'] ?? null
            ]);
            $challengeId = (int)$this->db->lastInsertId();
            $order = 1;
            foreach ($hints as $hint) {
                $text = trim($hint['text'] ?? '');
                if ($text === '') {
                    continue;
                }
                $cost = max(0, (int)($hint['cost'] ?? 0));
                $this->execute('INSERT INTO challenge_hints (challenge_id, hint_order, text, cost) VALUES (?, ?, ?, ?)', [$challengeId, $order++, $text, $cost]);
            }
            if ($attachment) {
                $this->execute("
                    INSERT INTO challenge_attachments (challenge_id, original_filename, stored_filename, path, mime_type, file_size)
                    VALUES (?, ?, ?, ?, ?, ?)
                ", [$challengeId, $attachment['original_filename'], $attachment['stored_filename'], $attachment['path'], $attachment['mime_type'], $attachment['file_size']]);
            }
            $this->db->commit();
            return $challengeId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM challenges WHERE id = ?', [$id]);
    }

    public function totalChallenges(): int
    {
        $row = $this->fetch('SELECT COUNT(*) AS total FROM challenges');
        return (int)($row['total'] ?? 0);
    }

    public function totalSolves(): int
    {
        $row = $this->fetch('SELECT COUNT(*) AS total FROM challenge_solves');
        return (int)($row['total'] ?? 0);
    }

    public function solvesByCategory(): array
    {
        return $this->fetchAll("
            SELECT cat.name, cat.slug, cat.icon_key, COUNT(s.id) AS solves
            FROM categories cat
            LEFT JOIN challenges c ON c.category_id = cat.id
            LEFT JOIN challenge_solves s ON s.challenge_id = c.id
            GROUP BY cat.id
            ORDER BY cat.sort_order
        ");
    }

    public function categoryBreakdownForUser(int $userId): array
    {
        return $this->fetchAll("
            SELECT cat.name, cat.slug, cat.icon_key,
                   COALESCE(SUM(CASE WHEN s.id IS NOT NULL THEN c.points ELSE 0 END),0) AS earned,
                   COALESCE(SUM(c.points),0) AS possible,
                   COUNT(s.id) AS solved_count
            FROM categories cat
            LEFT JOIN challenges c ON c.category_id = cat.id AND c.is_visible = 1
            LEFT JOIN challenge_solves s ON s.challenge_id = c.id AND s.user_id = ?
            GROUP BY cat.id
            ORDER BY cat.sort_order
        ", [$userId]);
    }

    public function solvedByUser(int $userId): array
    {
        return $this->fetchAll("
            SELECT c.*, cat.name AS category_name, cat.icon_key, d.name AS difficulty_name
            FROM challenge_solves s
            JOIN challenges c ON c.id = s.challenge_id
            JOIN categories cat ON cat.id = c.category_id
            JOIN difficulties d ON d.id = c.difficulty_id
            WHERE s.user_id = ?
            ORDER BY s.solved_at DESC
        ", [$userId]);
    }
}
