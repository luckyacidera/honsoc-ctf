<div class="backbar">
    <a href="<?= url('page=challenge&action=show&id=' . (int)$challengeId) ?>"><?= svg_icon('arrow-left', 'tiny') ?> BACK TO CHALLENGE</a>
    <span class="sep"></span><span class="backbar-title"><?= e($title ?? 'Lab') ?></span>
</div>
<div class="content-pad">
    <div class="lab-card scanline-wrap">
        <?php if ($lab === 'sqli'): ?>
            <h1 class="lab-title">Vulnerable Training Login</h1>
            <p class="lab-text">This is a safe practice form for the CTF only. Try a classic login bypass payload in the username field.</p>
            <form class="auth-body" method="post" action="<?= url('page=lab&action=sqli&challenge=' . (int)$challengeId) ?>">
                <div class="field"><label>Username</label><input class="input" name="username" value="<?= e($username ?? '') ?>" placeholder="admin"></div>
                <div class="field"><label>Password</label><input class="input" name="password" value="<?= e($password ?? '') ?>" placeholder="password"></div>
                <button class="btn btn-primary" type="submit"><?= svg_icon('power', 'tiny') ?> LOGIN</button>
            </form>
            <?php if (!empty($attempted) && !$flag): ?><div class="flash error"><?= svg_icon('x', 'tiny') ?>Access denied. Try a beginner SQL injection payload.</div><?php endif; ?>
            <?php if ($flag): ?><div class="lab-success"><?= svg_icon('flag', 'tiny') ?><code><?= e($flag) ?></code></div><a class="btn btn-secondary" href="<?= url('page=challenge&action=show&id=' . (int)$challengeId) ?>"><?= svg_icon('arrow-left', 'tiny') ?> GO BACK HOME</a><?php endif; ?>
        <?php endif; ?>
    </div>
</div>
