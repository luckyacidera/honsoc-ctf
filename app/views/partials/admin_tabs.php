<?php $tab = $tab ?? 'dashboard'; ?>
<div class="admin-tabs">
    <a class="<?= $tab==='dashboard'?'active':'' ?>" href="<?= url('page=admin&action=dashboard') ?>"><?= svg_icon('dashboard', 'tiny') ?> Dashboard</a>
    <a class="<?= $tab==='leaderboard'?'active':'' ?>" href="<?= url('page=admin&action=leaderboard') ?>"><?= svg_icon('trophy', 'tiny') ?> Leaderboard</a>
    <a class="<?= $tab==='challenges'?'active':'' ?>" href="<?= url('page=admin&action=challenges') ?>"><?= svg_icon('flag', 'tiny') ?> Challenges</a>
    <a class="<?= $tab==='create'?'active':'' ?>" href="<?= url('page=admin&action=create') ?>"><?= svg_icon('plus', 'tiny') ?> Create</a>
    <a class="<?= $tab==='qr'?'active':'' ?>" href="<?= url('page=admin&action=qr') ?>"><?= svg_icon('qr', 'tiny') ?> QR Code</a>
</div>
