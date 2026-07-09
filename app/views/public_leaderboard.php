<div class="public-page scanline-wrap">
    <?php require ROOT_PATH . '/app/views/partials/circuit_bg.php'; ?>
    <div class="public-hero anim-fade">
        <div class="chip"><span class="chip-dot anim-glow"></span><span>HONSOC // CTF</span></div>
        <h1 class="auth-title">&gt; PUBLIC LEADERBOARD</h1>
        <p class="auth-subtitle">live rankings</p>
        <?php if (!empty($flash)): ?>
            <div class="flash <?= e($flash['type']) ?>"><?= svg_icon($flash['type']==='success' ? 'check' : 'alert', 'tiny') ?><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <div class="public-actions">
            <a class="btn btn-primary" href="<?= url('page=auth&action=login') ?>"><?= svg_icon('power', 'tiny') ?> LOGIN</a>
            <?php if (($eventStatus ?? 'running') !== 'stopped'): ?>
                <a class="btn btn-secondary" href="<?= url('page=auth&action=register') ?>"><?= svg_icon('plus', 'tiny') ?> REGISTER</a>
            <?php else: ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="public-board rank-list anim-fade2">
        <div class="rank-head"><?= svg_icon('trophy', 'tiny') ?><span>Live Rankings</span></div>
        <?php if (empty($leaderboard)): ?>
            <div class="empty-state" style="padding:20px 0"><?= svg_icon('users', 'empty-icon') ?><p>No ranked participants yet</p></div>
        <?php endif; ?>
        <?php foreach ($leaderboard as $i => $p): ?>
            <div class="rank-row">
                <div class="rank-pos">#<?= $i + 1 ?></div>
                <div class="rank-user"><strong><?= e(mask_agent_name($p['agent_name'])) ?></strong><small><?= (int)$p['solved_count'] ?> solved</small></div>
                <div class="rank-score"><strong><?= (int)$p['score'] ?></strong><small><?= fmt_time($p['last_solve']) ?></small></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
