<div class="category-tabs">
    <a class="tab-pill <?= $activeCategory === 'all' ? 'active' : '' ?>" href="<?= url('page=hub') ?>">All</a>
    <?php foreach ($categories as $cat): ?>
        <a class="tab-pill <?= $activeCategory === $cat['slug'] ? 'active' : '' ?>" href="<?= url('page=hub&category=' . urlencode($cat['slug'])) ?>">
            <?= svg_icon($cat['icon_key'], 'tiny') ?><?= e($cat['name']) ?>
        </a>
    <?php endforeach; ?>
</div>
<div class="content-pad">
    <?php if (empty($challenges)): ?>
        <div class="empty-state"><?= svg_icon('terminal', 'empty-icon') ?><p>No challenges in this category</p></div>
    <?php else: ?>
        <div class="section-meta">
            <span><?= count($challenges) ?> challenges</span>
            <span class="hot"><?= count(array_intersect($solvedIds, array_column($challenges, 'id'))) ?> solved</span>
        </div>
        <div class="challenge-grid">
            <?php foreach ($challenges as $ch): $solved = in_array((int)$ch['id'], $solvedIds, true); ?>
                <a class="challenge-card <?= $solved ? 'solved' : '' ?>" href="<?= url('page=challenge&action=show&id=' . (int)$ch['id']) ?>">
                    <div class="card-top">
                        <div class="cat-mini"><?= svg_icon($ch['icon_key'], 'tiny') ?><span><?= e($ch['category_name']) ?></span></div>
                        <div class="points <?= $solved ? 'solved' : '' ?>"><?= $solved ? svg_icon('check', 'tiny') : '' ?><?= (int)$ch['points'] ?></div>
                    </div>
                    <p class="challenge-title"><?= e($ch['title']) ?></p>
                    <span class="difficulty" style="<?= difficulty_style($ch) ?>"><?= e(strtoupper($ch['difficulty_name'])) ?></span>
                    <div class="accent-line" style="background:linear-gradient(to right,transparent,<?= e($ch['badge_color']) ?>,transparent)"></div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
