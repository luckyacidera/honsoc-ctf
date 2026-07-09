<div class="content-pad">
    <?php if (!empty($flash)): ?><div class="flash <?= e($flash['type']) ?>"><?= svg_icon($flash['type']==='success' ? 'check' : 'alert', 'tiny') ?><?= e($flash['message']) ?></div><?php endif; ?>
    <div class="profile-card">
        <div class="profile-glow"></div>
        <div class="profile-head">
            <div><p class="eyebrow">Agent Identity</p><h2 class="profile-name"><?= e($user['agent_name']) ?></h2></div>
            <div class="profile-icon"><?= svg_icon('profile') ?></div>
        </div>
        <div class="trace-divider"><span></span></div>

        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <form class="admin-profile-control" method="post" action="<?= url('page=admin&action=toggleEvent') ?>">
                <input type="hidden" name="return" value="profile">
                <input type="hidden" name="status" value="<?= ($eventStatus ?? 'running') === 'stopped' ? 'running' : 'stopped' ?>">
                <button class="btn <?= ($eventStatus ?? 'running') === 'stopped' ? 'btn-primary' : 'btn-danger' ?> btn-block" type="submit">
                    <?= svg_icon(($eventStatus ?? 'running') === 'stopped' ? 'power' : 'x', 'tiny') ?>
                    <?= ($eventStatus ?? 'running') === 'stopped' ? 'RESUME CTF' : 'STOP CTF' ?>
                </button>
            </form>
            <form class="admin-profile-control" method="post" action="<?= url('page=admin&action=resetUserData') ?>" onsubmit="return confirm('Delete all participant accounts, submissions, solves, and hint unlocks? This cannot be undone.');">
                <input type="hidden" name="confirm_reset" value="YES_RESET_USER_DATA">
                <button class="btn btn-danger btn-block" type="submit">
                    <?= svg_icon('trash', 'tiny') ?>
                    DELETE USER DATA / FRESH START
                </button>
            </form>
        <?php endif; ?>
        <div class="stat-grid">
            <div class="stat"><div class="stat-num"><?= (int)$scoreValue ?></div><div class="stat-label">Score</div></div>
            <div class="stat"><div class="stat-num"><?= $scoreValue === 0 ? 'N/A' : '#' . (int)$rankValue ?></div><div class="stat-label">Rank</div></div>
            <div class="stat"><div class="stat-num"><?= count($solvedChallenges) ?></div><div class="stat-label">Solved</div></div>
        </div>
    </div>
    <div class="chart-panel">
        <p class="block-label">Category Breakdown</p>
        <?php if (count($solvedChallenges) === 0): ?>
            <div class="empty-state"><?= svg_icon('grid', 'empty-icon') ?><p>No challenges solved yet</p><small>Start hacking to see your stats</small></div>
        <?php else: ?>
            <?php foreach ($categoryBreakdown as $cat): $percent = (int)$cat['possible'] > 0 ? round(((int)$cat['earned'] / (int)$cat['possible']) * 100) : 0; ?>
                <div class="bar-row"><div class="bar-label"><?= svg_icon($cat['icon_key'], 'tiny') ?> <?= e($cat['name']) ?></div><div class="bar-track"><div class="bar-fill" style="width:<?= $percent ?>%"></div></div><div class="bar-label" style="width:34px;text-align:right"><?= $percent ?>%</div></div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php if (!empty($solvedChallenges)): ?>
        <div class="chart-panel">
            <p class="block-label">Solved Challenges</p>
            <div class="solved-list">
                <?php foreach ($solvedChallenges as $ch): ?>
                    <div class="solved-item">
                        <div class="solved-item-title"><?= svg_icon('check', 'tiny success-icon') ?><span><?= e($ch['title']) ?></span></div>
                        <span class="cat-badge"><?= svg_icon($ch['icon_key'], 'tiny') ?> <?= e($ch['category_name']) ?></span>
                        <span class="solved-points">+<?= (int)$ch['points'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
