<?php require ROOT_PATH . '/app/views/partials/admin_tabs.php'; ?>
<div class="admin-pad">
    <div class="chart-panel">
        <p class="block-label">Score Progression</p>
        <?php if (empty($timeline)): ?>
            <div class="empty-state"><?= svg_icon('activity', 'empty-icon') ?><p>No score timeline yet</p></div>
        <?php else: ?>
            <?php
            $agentTotals=[]; foreach($timeline as $point){$agentTotals[$point['agent_name']] = ($agentTotals[$point['agent_name']] ?? 0) + (int)$point['points'];}
            arsort($agentTotals); $max = max(1, ...array_values($agentTotals));
            ?>
            <?php foreach (array_slice($agentTotals,0,6,true) as $agent=>$pts): ?>
                <div class="bar-row"><div class="bar-label" style="width:88px"><?= e($agent) ?></div><div class="bar-track"><div class="bar-fill" style="width:<?= round($pts/$max*100) ?>%"></div></div><div class="bar-label" style="width:36px;text-align:right"><?= (int)$pts ?></div></div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="rank-list">
        <div class="rank-head"><?= svg_icon('trophy', 'tiny') ?><span>Live Rankings</span></div>
        <?php if (empty($leaderboard)): ?>
            <div class="empty-state" style="padding:20px 0"><?= svg_icon('users', 'empty-icon') ?><p>No registered participants yet</p></div>
        <?php endif; ?>
        <?php foreach ($leaderboard as $i => $p): ?>
            <div class="rank-row">
                <div class="rank-pos">#<?= $i + 1 ?></div>
                <div class="rank-user"><strong><?= e($p['agent_name']) ?></strong><small><?= e($p['facebook_name']) ?></small></div>
                <div class="rank-score"><strong><?= (int)$p['score'] ?></strong><small><?= fmt_time($p['last_solve']) ?></small></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
