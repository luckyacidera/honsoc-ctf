<?php require ROOT_PATH . '/app/views/partials/admin_tabs.php'; ?>
<div class="admin-pad">
    <?php if (!empty($flash)): ?>
        <div class="flash <?= e($flash['type']) ?>"><?= svg_icon($flash['type']==='success' ? 'check' : 'alert', 'tiny') ?><?= e($flash['message']) ?></div>
    <?php endif; ?>
    <div class="kpi-grid">
        <div class="kpi"><div class="kpi-head"><span>Participants</span><?= svg_icon('users', 'tiny') ?></div><div class="kpi-value"><?= (int)$totalParticipants ?></div></div>
        <div class="kpi"><div class="kpi-head"><span>Total Solves</span><?= svg_icon('check', 'tiny') ?></div><div class="kpi-value"><?= (int)$totalSolves ?></div></div>
        <div class="kpi"><div class="kpi-head"><span>Challenges</span><?= svg_icon('flag', 'tiny') ?></div><div class="kpi-value"><?= (int)$totalChallenges ?></div></div>
        <div class="kpi"><div class="kpi-head"><span>Active Now</span><?= svg_icon('activity', 'tiny') ?></div><div class="kpi-value" style="color:var(--green);text-shadow:0 0 10px rgba(34,197,94,.6)"><?= (int)$activeNow ?></div></div>
    </div>
    <div class="chart-panel">
        <p class="block-label">System Status</p>
        <div class="system-list">
            <?php foreach ($services as $svc): ?>
                <div class="system-row"><span class="status-dot"></span><span class="system-name"><?= e($svc['label']) ?></span><span class="mini-meter"><span style="width:<?= max(0,min(100,(int)$svc['percent_value'])) ?>%"></span></span><span class="system-status"><?= e($svc['status']) ?></span></div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="chart-panel">
        <p class="block-label">Solves by Category</p>
        <?php $max = max(1, ...array_map(fn($r)=>(int)$r['solves'], $categoryStats)); ?>
        <?php foreach ($categoryStats as $row): $pct = round(((int)$row['solves'] / $max) * 100); ?>
            <div class="bar-row"><div class="bar-label"><?= svg_icon($row['icon_key'], 'tiny') ?> <?= e(substr($row['name'],0,6)) ?></div><div class="bar-track"><div class="bar-fill" style="width:<?= $pct ?>%"></div></div><div class="bar-label" style="width:24px;text-align:right"><?= (int)$row['solves'] ?></div></div>
        <?php endforeach; ?>
    </div>
    <div class="chart-panel">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px"><span class="status-dot anim-glow"></span><p class="block-label" style="margin:0">Live Feed</p></div>
        <div class="feed">
            <?php if (empty($recentSubmissions)): ?>
                <div class="empty-state" style="padding:18px 0"><?= svg_icon('activity', 'empty-icon') ?><p>No submissions yet</p></div>
            <?php endif; ?>
            <?php foreach ($recentSubmissions as $sub): ?>
                <div class="feed-item <?= $sub['is_correct'] ? 'ok' : 'bad' ?>"><?= svg_icon($sub['is_correct'] ? 'check' : 'x', 'tiny') ?><span class="feed-agent"><?= e(mask_agent_name($sub['agent_name'])) ?></span><span class="feed-title"><?= e($sub['challenge_title']) ?></span><span class="feed-time"><?= fmt_time($sub['created_at']) ?></span></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
