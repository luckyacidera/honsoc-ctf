<?php require ROOT_PATH . '/app/views/partials/admin_tabs.php'; ?>
<div class="admin-pad">
    <form class="chart-panel" method="post" action="<?= url('page=admin&action=updateQr') ?>" style="display:flex;flex-direction:column;gap:12px">
        <p class="block-label">QR Code Generator</p>
        <div class="field"><label>Label</label><input class="input" name="qr_label" value="<?= e($qrLabel) ?>" placeholder="Scan to join CircuitCTF"></div>
        <div class="field"><label>Registration URL</label><input class="input" name="qr_url" value="<?= e($qrUrl) ?>" placeholder="https://..."></div>
        <button class="btn btn-secondary" type="submit">SAVE QR SETTINGS</button>
    </form>
    <div class="qr-card">
        <?php if ($qrLabel): ?><p class="qr-label"><?= e($qrLabel) ?></p><?php endif; ?>
        <div class="qr-white"><img alt="CircuitCTF QR code" width="200" height="200" src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($qrUrl) ?>"></div>
        <p class="qr-url"><?= e($qrUrl) ?></p>
        <div style="display:flex;gap:8px;width:100%"><button class="btn btn-secondary" id="copy-qr" type="button" data-copy="<?= e($qrUrl) ?>" style="flex:1"><?= svg_icon('copy', 'tiny') ?> COPY LINK</button><a class="btn btn-ghost" href="https://api.qrserver.com/v1/create-qr-code/?size=800x800&data=<?= urlencode($qrUrl) ?>" target="_blank" style="flex:1"><?= svg_icon('download', 'tiny') ?> DOWNLOAD</a></div>
    </div>
    <div class="notice"><?= svg_icon('alert', 'tiny') ?><span>Project this QR code at the event. Freshmen can scan it to access the registration page. The QR code uses the database URL setting, so changing the URL in this page updates the code.</span></div>
</div>
