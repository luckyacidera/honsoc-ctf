<?php if (!empty($flash) && ($flash['type'] ?? '') === 'success'): ?><div class="anim-win"><?php endif; ?>
<div class="backbar">
    <a href="<?= url('page=hub') ?>"><?= svg_icon('arrow-left', 'tiny') ?> BACK</a><span class="sep"></span><span class="backbar-title"><?= e($challenge['title']) ?></span>
    <?php if ($solved): ?><span class="solved-banner" style="margin-left:auto;padding:0;font-size:10px"><?= svg_icon('check', 'tiny') ?> SOLVED</span><?php endif; ?>
</div>
<div class="detail-content">
    <h1 class="detail-title"><?= e($challenge['title']) ?></h1>
    <div class="meta-badges">
        <span class="cat-badge"><?= svg_icon($challenge['icon_key'], 'tiny') ?><?= e($challenge['category_name']) ?></span>
        <span class="difficulty" style="<?= difficulty_style($challenge) ?>"><?= e(strtoupper($challenge['difficulty_name'])) ?></span>
        <span class="points-badge"><?= svg_icon('flag', 'tiny') ?><?= (int)$challenge['points'] ?> pts</span>
    </div>
    <div class="trace-divider"><span></span></div>
    <?php if (!empty($flash)): ?>
        <div class="flash <?= e($flash['type']) ?> <?= $flash['type']==='error'?'anim-shake':'' ?>"><?= svg_icon($flash['type']==='success' ? 'check' : 'x', 'tiny') ?><?= e($flash['message']) ?></div>
        <br>
    <?php endif; ?>
    <div class="description panel anim-fade">
        <?= render_description($challenge['description']) ?>
    </div>
    <?php if (($user['role'] ?? '') === 'admin'): ?>
        <div class="admin-flag-panel">
            <?= svg_icon('shield', 'tiny') ?>
            <span>ADMIN FLAG VIEW</span>
            <code><?= e($challenge['flag']) ?></code>
        </div>
    <?php endif; ?>
    <?php if (!empty($challenge['attachments'])): ?>
        <div style="margin-bottom:16px">
            <p class="block-label">Attachment</p>
            <?php foreach ($challenge['attachments'] as $att): ?>
                <?php if (str_starts_with((string)($att['mime_type'] ?? ''), 'image/')): ?>
                    <img class="challenge-image" src="<?= e(BASE_URL . '/' . ltrim($att['path'], '/')) ?>" alt="<?= e($att['original_filename']) ?>">
                <?php endif; ?>
                <a class="attachment-btn" href="<?= url('page=challenge&action=download&attachment_id=' . (int)$att['id']) ?>">
                    <?= svg_icon('download', 'tiny') ?><span><?= e($att['original_filename']) ?></span><span class="right">TAP TO DOWNLOAD</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div style="margin-bottom:16px">
        <p class="block-label">Hints</p>
        <div class="hint-list">
            <?php foreach ($challenge['hints'] as $i => $hint): $unlocked = in_array((int)$hint['id'], $unlockedHintIds, true); ?>
                <div class="hint-card <?= $unlocked ? 'unlocked' : '' ?>">
                    <?php if ($unlocked): ?>
                        <div class="hint-unlocked"><?= svg_icon('unlock', 'tiny') ?><p><?= e($hint['text']) ?></p></div>
                    <?php else: ?>
                        <button class="hint-lock" type="button" data-hint-open="<?= (int)$hint['id'] ?>">
                            <span><?= svg_icon('lock', 'tiny') ?> Hint <?= $i + 1 ?></span><span class="hint-cost">-<?= (int)$hint['cost'] ?> pts</span>
                        </button>
                        <div id="hint-modal-<?= (int)$hint['id'] ?>" class="modal-backdrop hidden" style="position:fixed;inset:0;z-index:60;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(1,1,1,.85);backdrop-filter:blur(4px)">
                            <div class="auth-card anim-fade" style="max-width:390px;background:var(--panel2);border-color:rgba(119,5,5,.5);box-shadow:0 0 40px rgba(119,5,5,.2)">
                                <div style="display:flex;align-items:center;gap:8px;padding:12px 16px;border-bottom:1px solid rgba(119,5,5,.2)"><?= svg_icon('unlock', 'tiny') ?><strong style="font:700 14px var(--mono)">Unlock Hint <?= $i + 1 ?>?</strong></div>
                                <div class="auth-body">
                                    <div class="notice"><?= svg_icon('alert', 'tiny') ?><span>This hint costs <strong style="color:var(--orange)">-<?= (int)$hint['cost'] ?> pts</strong>. Points are deducted immediately.</span></div>
                                    <form method="post" action="<?= url('page=challenge&action=unlockHint') ?>" style="display:flex;gap:8px">
                                        <input type="hidden" name="hint_id" value="<?= (int)$hint['id'] ?>">
                                        <input type="hidden" name="challenge_id" value="<?= (int)$challenge['id'] ?>">
                                        <button class="btn btn-primary" type="submit" style="flex:1">UNLOCK</button>
                                        <button class="btn btn-ghost" type="button" data-close-modal style="flex:1">CANCEL</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<div class="submit-bar">
    <?php if ($solved): ?>
        <div class="solved-banner"><?= svg_icon('check', 'tiny') ?><span>CHALLENGE SOLVED</span></div>
    <?php else: ?>
        <form class="flag-row" method="post" action="<?= url('page=challenge&action=submit') ?>">
            <input type="hidden" name="challenge_id" value="<?= (int)$challenge['id'] ?>">
            <input class="input" name="flag" placeholder="HONSOC{...}" autocomplete="off" required>
            <button class="btn btn-primary" type="submit"><?= svg_icon('flag', 'tiny') ?></button>
        </form>
    <?php endif; ?>
</div>
<?php if (!empty($flash) && ($flash['type'] ?? '') === 'success'): ?></div><?php endif; ?>
