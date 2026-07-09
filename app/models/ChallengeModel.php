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
        return $this->fetchAll("\n            SELECT c.*, cat.name AS category_name, cat.slug AS category_slug, cat.icon_key,\n                   d.name AS difficulty_name, d.badge_color, d.glow_color,\n                   c.solves_cache AS solve_count,\n                   COALESCE(hc.hint_count, 0) AS hint_count,\n                   COALESCE(ac.attachment_count, 0) AS attachment_count\n            FROM challenges c\n            JOIN categories cat ON cat.id = c.category_id\n            JOIN difficulties d ON d.id = c.difficulty_id\n            LEFT JOIN (\n                SELECT challenge_id, COUNT(*) AS hint_count\n                FROM challenge_hints\n                GROUP BY challenge_id\n            ) hc ON hc.challenge_id = c.id\n            LEFT JOIN (\n                SELECT challenge_id, COUNT(*) AS attachment_count\n                FROM challenge_attachments\n                GROUP BY challenge_id\n            ) ac ON ac.challenge_id = c.id\n            $where\n            ORDER BY cat.sort_order, d.sort_order, c.points ASC, c.title\n        ", $params);
    }

    public function allChallenges(): array
    {
        return $this->fetchAll("\n            SELECT c.*, cat.name AS category_name, cat.slug AS category_slug, cat.icon_key,\n                   d.name AS difficulty_name, d.badge_color, d.glow_color,\n                   c.solves_cache AS solve_count,\n                   COALESCE(ac.attachment_count, 0) AS attachment_count\n            FROM challenges c\n            JOIN categories cat ON cat.id = c.category_id\n            JOIN difficulties d ON d.id = c.difficulty_id\n            LEFT JOIN (\n                SELECT challenge_id, COUNT(*) AS attachment_count\n                FROM challenge_attachments\n                GROUP BY challenge_id\n            ) ac ON ac.challenge_id = c.id\n            ORDER BY c.id ASC\n        ");
    }

    public function find(int $id): ?array
    {
        $challenge = $this->fetch("\n            SELECT c.*, cat.name AS category_name, cat.slug AS category_slug, cat.icon_key,\n                   d.name AS difficulty_name, d.badge_color, d.glow_color,\n                   c.solves_cache AS solve_count\n            FROM challenges c\n            JOIN categories cat ON cat.id = c.category_id\n            JOIN difficulties d ON d.id = c.difficulty_id\n            WHERE c.id = ?\n            LIMIT 1\n        ", [$id]);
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
        return (bool)$this->fetch('SELECT id FROM challenge_solves WHERE user_id = ? AND challenge_id = ? LIMIT 1', [$userId, $challengeId]);
    }

    public function submitFlag(int $userId, int $challengeId, string $flag): bool
    {
        $this->db->beginTransaction();
        try {
            $challenge = $this->fetch('SELECT id, flag, points FROM challenges WHERE id = ? AND is_visible = 1 LIMIT 1', [$challengeId]);
            if (!$challenge) {
                $this->db->rollBack();
                return false;
            }
            $user = $this->fetch('SELECT role FROM users WHERE id = ? AND is_active = 1 LIMIT 1', [$userId]);
            $isAdmin = ($user['role'] ?? '') === 'admin';

            $submittedFlag = trim($flag);
            $correct = hash_equals((string)$challenge['flag'], $submittedFlag);

            // Admin checks are intentionally not stored, scored, counted as solves, or shown in live feed.
            if (!$isAdmin) {
                $this->run('INSERT INTO submissions (user_id, challenge_id, submitted_flag, is_correct) VALUES (?, ?, ?, ?)', [
                    $userId,
                    $challengeId,
                    $submittedFlag,
                    $correct ? 1 : 0,
                ]);

                if ($correct) {
                    $solveStmt = $this->run('INSERT IGNORE INTO challenge_solves (user_id, challenge_id) VALUES (?, ?)', [$userId, $challengeId]);
                    if ($solveStmt->rowCount() > 0) {
                        $points = (int)$challenge['points'];
                        $this->run('UPDATE users SET score_cache = score_cache + ?, solved_count = solved_count + 1, last_solve_at = NOW() WHERE id = ?', [$points, $userId]);
                        $this->run('UPDATE challenges SET solves_cache = solves_cache + 1 WHERE id = ?', [$challengeId]);
                    }
                }
            }

            $this->db->commit();
            return $correct;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function unlockHint(int $userId, int $hintId): ?array
    {
        $this->db->beginTransaction();
        try {
            $hint = $this->fetch('SELECT h.* FROM challenge_hints h WHERE h.id = ? LIMIT 1', [$hintId]);
            if (!$hint) {
                $this->db->rollBack();
                return null;
            }
            $user = $this->fetch('SELECT role FROM users WHERE id = ? AND is_active = 1 LIMIT 1', [$userId]);
            if (($user['role'] ?? '') === 'admin') {
                $this->db->commit();
                return $hint;
            }
            $unlockStmt = $this->run('INSERT IGNORE INTO hint_unlocks (user_id, hint_id) VALUES (?, ?)', [$userId, $hintId]);
            if ($unlockStmt->rowCount() > 0) {
                $this->run('UPDATE users SET hint_spend = hint_spend + ?, score_cache = score_cache - ? WHERE id = ?', [
                    (int)$hint['cost'],
                    (int)$hint['cost'],
                    $userId,
                ]);
            }
            $this->db->commit();
            return $hint;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function unlockedHintIds(int $userId, int $challengeId): array
    {
        $rows = $this->fetchAll("\n            SELECT h.id\n            FROM hint_unlocks u\n            JOIN challenge_hints h ON h.id = u.hint_id\n            WHERE u.user_id = ? AND h.challenge_id = ?\n        ", [$userId, $challengeId]);
        return array_map('intval', array_column($rows, 'id'));
    }

    public function create(array $data, array $hints, ?array $attachment): int
    {
        $this->db->beginTransaction();
        try {
            $this->run("\n                INSERT INTO challenges (title, category_id, difficulty_id, points, description, flag, is_visible, created_by)\n                VALUES (?, ?, ?, ?, ?, ?, ?, ?)\n            ", [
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
                $this->run('INSERT INTO challenge_hints (challenge_id, hint_order, text, cost) VALUES (?, ?, ?, ?)', [$challengeId, $order++, $text, $cost]);
            }
            if ($attachment) {
                $this->run("\n                    INSERT INTO challenge_attachments (challenge_id, original_filename, stored_filename, path, mime_type, file_size)\n                    VALUES (?, ?, ?, ?, ?, ?)\n                ", [$challengeId, $attachment['original_filename'], $attachment['stored_filename'], $attachment['path'], $attachment['mime_type'], $attachment['file_size']]);
            }
            $this->db->commit();
            return $challengeId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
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
        $row = $this->fetch('SELECT COALESCE(SUM(solves_cache), 0) AS total FROM challenges');
        return (int)($row['total'] ?? 0);
    }

    public function solvesByCategory(): array
    {
        return $this->fetchAll("\n            SELECT cat.name, cat.slug, cat.icon_key, COALESCE(SUM(c.solves_cache), 0) AS solves\n            FROM categories cat\n            LEFT JOIN challenges c ON c.category_id = cat.id\n            GROUP BY cat.id\n            ORDER BY cat.sort_order\n        ");
    }

    public function categoryBreakdownForUser(int $userId): array
    {
        return $this->fetchAll("\n            SELECT cat.name, cat.slug, cat.icon_key,\n                   COALESCE(SUM(CASE WHEN s.id IS NOT NULL THEN c.points ELSE 0 END),0) AS earned,\n                   COALESCE(SUM(c.points),0) AS possible,\n                   COUNT(s.id) AS solved_count\n            FROM categories cat\n            LEFT JOIN challenges c ON c.category_id = cat.id AND c.is_visible = 1\n            LEFT JOIN challenge_solves s ON s.challenge_id = c.id AND s.user_id = ?\n            GROUP BY cat.id\n            ORDER BY cat.sort_order\n        ", [$userId]);
    }

    public function solvedByUser(int $userId): array
    {
        return $this->fetchAll("\n            SELECT c.*, cat.name AS category_name, cat.icon_key, d.name AS difficulty_name, s.solved_at\n            FROM challenge_solves s\n            JOIN challenges c ON c.id = s.challenge_id\n            JOIN categories cat ON cat.id = c.category_id\n            JOIN difficulties d ON d.id = c.difficulty_id\n            WHERE s.user_id = ?\n            ORDER BY s.solved_at DESC\n        ", [$userId]);
    }
}
