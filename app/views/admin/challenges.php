<?php require ROOT_PATH . '/app/views/partials/admin_tabs.php'; ?>
<div class="admin-pad">
    <?php if (!empty($flash)): ?><div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
    <div class="section-meta"><span><?= count($challenges) ?> Challenges</span><a class="btn btn-primary btn-small" href="<?= url('page=admin&action=create') ?>"><?= svg_icon('plus', 'tiny') ?> NEW</a></div>
    <div class="challenge-admin-list">
        <?php foreach ($challenges as $ch): ?>
            <div class="admin-challenge">
                <div class="admin-challenge-head">
                    <div style="min-width:0;flex:1">
                        <div class="meta-badges" style="margin:0 0 6px">
                            <span class="cat-badge"><?= svg_icon($ch['icon_key'], 'tiny') ?> <?= e($ch['category_name']) ?></span>
                            <span class="difficulty" style="<?= difficulty_style($ch) ?>"><?= e(strtoupper($ch['difficulty_name'])) ?></span>
                            <span class="points-badge"><?= (int)$ch['points'] ?> pts</span>
                        </div>
                        <a class="admin-challenge-title" href="<?= url('page=challenge&action=show&id=' . (int)$ch['id']) ?>"><?= e($ch['title']) ?></a>
                        <div class="mini-meta"><span><?= (int)$ch['solve_count'] ?> solves</span><span class="separator-dot"></span><span class="<?= $ch['is_visible'] ? 'visible' : 'hidden-status' ?>"><?= svg_icon($ch['is_visible'] ? 'eye' : 'eye-off', 'tiny') ?> <?= $ch['is_visible'] ? 'VISIBLE' : 'HIDDEN' ?></span></div>
                        <div class="admin-flag-inline"><span>FLAG</span><code><?= e($ch['flag']) ?></code></div>
                    </div>
                    <form method="post" action="<?= url('page=admin&action=delete') ?>" data-confirm="Delete this challenge? This also deletes its hints, submissions, and solves.">
                        <input type="hidden" name="id" value="<?= (int)$ch['id'] ?>">
                        <button class="icon-btn danger" title="Delete" type="submit"><?= svg_icon('trash', 'tiny') ?></button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
