<div class="auth-page scanline-wrap">
    <?php require ROOT_PATH . '/app/views/partials/circuit_bg.php'; ?>
    <div class="auth-header anim-fade">
        <div class="chip"><span class="chip-dot anim-glow"></span><span>HONSOC // CTF</span></div>
        <h1 class="auth-title"><?= $mode === 'register' ? '&gt; AGENT REGISTRATION' : '&gt; SYSTEM ACCESS' ?></h1>
        <p class="auth-subtitle"><?= $mode === 'register' ? 'establish your identity' : 'authenticate to proceed' ?></p>
    </div>
    <div class="auth-card anim-fade2 <?= !empty($flash) && ($flash['type'] ?? '') === 'error' ? 'anim-shake' : '' ?>">
        <div class="auth-tabs">
            <a class="<?= $mode === 'register' ? 'active' : '' ?> <?= !empty($eventStopped) ? 'disabled' : '' ?>" href="<?= !empty($eventStopped) ? '#' : url('page=auth&action=register') ?>">[ REGISTER ]</a>
            <a class="<?= $mode === 'login' ? 'active' : '' ?>" href="<?= url('page=auth&action=login') ?>">[ LOGIN ]</a>
        </div>
        <?php if (!empty($eventStopped) && $mode === 'register'): ?>
            <div class="auth-body">
                <?php if (!empty($flash)): ?>
                    <div class="flash <?= e($flash['type']) ?>"><?= svg_icon($flash['type']==='success' ? 'check' : 'alert', 'tiny') ?><?= e($flash['message']) ?></div>
                <?php endif; ?>
                <a class="btn btn-primary btn-block" href="<?= url('page=auth&action=login') ?>"><?= svg_icon('power', 'tiny') ?> ADMIN LOGIN</a>
                <a class="btn btn-secondary btn-block" href="<?= url('page=hub') ?>"><?= svg_icon('trophy', 'tiny') ?> VIEW LEADERBOARD</a>
            </div>
        <?php else: ?>
            <form class="auth-body" method="post" action="<?= url('page=auth&action=' . ($mode === 'register' ? 'doRegister' : 'doLogin')) ?>">
                <div class="field">
                    <label for="agent_name">Agent Name (callsign)</label>
                    <input class="input" id="agent_name" name="agent_name" placeholder="agent_name" autocomplete="username" required>
                </div>
                <?php if ($mode === 'register'): ?>
                    <div class="field">
                        <label for="facebook_name">Facebook Account</label>
                        <input class="input" id="facebook_name" name="facebook_name" placeholder="Juan dela Cruz" required>
                    </div>
                <?php endif; ?>
                <?php if (!empty($flash)): ?>
                    <div class="flash <?= e($flash['type']) ?>"><?= svg_icon($flash['type']==='success' ? 'check' : 'alert', 'tiny') ?><?= e($flash['message']) ?></div>
                <?php endif; ?>
                <button class="btn btn-primary btn-block" type="submit"><?= svg_icon('power', 'tiny') ?><?= $mode === 'register' ? 'INITIALIZE AGENT' : 'ACCESS SYSTEM' ?></button>
                <a class="btn btn-secondary btn-block" href="<?= url('page=hub') ?>"><?= svg_icon('trophy', 'tiny') ?> VIEW LEADERBOARD</a>
            </form>
        <?php endif; ?>
    </div>
</div>
