<?php require ROOT_PATH . '/app/views/partials/admin_tabs.php'; ?>
<div class="admin-pad" style="padding-bottom:96px">
    <a href="<?= url('page=admin&action=challenges') ?>" style="display:flex;align-items:center;gap:6px;color:var(--muted);font:12px var(--mono)"><?= svg_icon('arrow-left', 'tiny') ?> Back to Challenges</a>
    <h2 class="detail-title" style="font-size:18px;margin:0">Create Challenge</h2>
    <?php if (!empty($flash)): ?><div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
    <form method="post" action="<?= url('page=admin&action=store') ?>" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:16px">
        <div class="field"><label>Title</label><input class="input" name="title" placeholder="Challenge Title" required></div>
        <div class="form-grid">
            <div class="field"><label>Category</label><select class="select" name="category_id" required><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="field"><label>Difficulty</label><select class="select" name="difficulty_id" required><?php foreach ($difficulties as $d): ?><option value="<?= (int)$d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="field"><label>Point Value</label><input class="input" name="points" type="number" min="0" value="100" required></div>
        <div class="field"><label>Description</label><textarea class="textarea" name="description" placeholder="Challenge description, instructions, code snippets..."></textarea></div>
        <div class="field"><label>Flag</label><input class="input" name="flag" value="HONSOC{" placeholder="HONSOC{flag_here}" required></div>
        <div class="field">
            <div style="display:flex;align-items:center;justify-content:space-between"><label>Hints</label><button class="btn btn-ghost btn-small" type="button" id="add-hint-row"><?= svg_icon('plus', 'tiny') ?> ADD HINT</button></div>
            <div id="hint-rows"><div class="hint-input-row"><input class="input" name="hint_text[]" placeholder="Hint 1 text"><input class="input" name="hint_cost[]" type="number" min="0" value="15" placeholder="pts"></div></div>
        </div>
        <div class="field"><label>Challenge Asset (optional)</label><label class="upload-box"><?= svg_icon('upload', 'upload-icon') ?><span>Upload image, pcap, zip, or binary</span><small>EXIF data is preserved as-is</small><input class="sr-only" type="file" name="asset"></label></div>
        <div class="toggle-row"><span>Visible to participants</span><label class="switch"><input type="checkbox" name="is_visible" checked><span class="slider"></span></label></div>
        <button class="btn btn-primary btn-block" type="submit"><?= svg_icon('flag', 'tiny') ?> DEPLOY CHALLENGE</button>
    </form>
</div>
