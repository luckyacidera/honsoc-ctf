<?php $isAdmin = ($currentUser['role'] ?? '') === 'admin'; $tab = $tab ?? ''; ?>
<nav class="bottom-nav">
    <a class="bottom-item <?= $routePage === 'hub' ? 'active' : '' ?>" href="<?= url('page=hub') ?>"><?= svg_icon('home') ?><span>Home</span></a>
    <?php if ($isAdmin): ?>
        <a class="bottom-item <?= $routePage === 'admin' && $routeAction === 'leaderboard' ? 'active' : '' ?>" href="<?= url('page=admin&action=leaderboard') ?>"><?= svg_icon('trophy') ?><span>Board</span></a>
        <a class="bottom-item <?= $routePage === 'admin' && $routeAction === 'qr' ? 'active' : '' ?>" href="<?= url('page=admin&action=qr') ?>"><?= svg_icon('qr') ?><span>QR</span></a>
        <a class="bottom-item <?= $routePage === 'admin' && in_array($routeAction, ['dashboard','index','challenges','create'], true) ? 'active' : '' ?>" href="<?= url('page=admin&action=dashboard') ?>"><?= svg_icon('dashboard') ?><span>Admin</span></a>
    <?php endif; ?>
    <a class="bottom-item <?= $routePage === 'profile' ? 'active' : '' ?>" href="<?= url('page=profile') ?>"><?= svg_icon('profile') ?><span>Profile</span></a>
</nav>
