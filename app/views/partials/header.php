<header class="app-header">
    <a class="brand" href="<?= url('page=hub') ?>">
        <span class="brand-mark"><?= svg_icon('terminal') ?></span>
        <span class="brand-name">HONSOC<span>CTF</span></span>
    </a>
    <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
        <div class="admin-badge"><?= svg_icon('shield', 'tiny') ?> ADMIN MODE</div>
    <?php else: ?>
        <div class="rank-badge anim-glow"><?= $score === 0 ? 'UNRANKED' : 'RANK #' . (int)$rank ?></div>
    <?php endif; ?>
    <div class="logout-wrap">
        <button type="button" class="logout-btn" aria-label="Logout"><?= svg_icon('log-out') ?></button>
        <div class="logout-pop">
            <p>Disconnect session?</p>
            <div class="logout-actions">
                <a class="btn btn-danger btn-small" href="<?= url('page=auth&action=logout') ?>">YES</a>
                <button class="btn btn-ghost btn-small" type="button">NO</button>
            </div>
        </div>
    </div>
</header>
