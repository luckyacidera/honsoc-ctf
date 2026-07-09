<?php
function fmt_time(?string $iso): string {
    if (!$iso) return 'N/A';
    return date('h:i A', strtotime($iso));
}
function render_description(string $text): string {
    $out = '';
    $inCode = false;
    $code = [];
    foreach (preg_split('/\R/', $text) as $line) {
        if (str_starts_with(trim($line), '```')) {
            if ($inCode) {
                $out .= '<pre><code>' . e(implode("\n", $code)) . '</code></pre>';
                $code = [];
                $inCode = false;
            } else {
                $inCode = true;
            }
            continue;
        }
        if ($inCode) {
            $code[] = $line;
            continue;
        }
        if (trim($line) === '') continue;
        $safe = e($line);
        $safe = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $safe);
        $safe = preg_replace('/`([^`]+)`/', '<code>$1</code>', $safe);
        $safe = preg_replace_callback('/\[\[([^|]+)\|([^\]]+)\]\]/', function ($m) {
            $label = trim($m[1]);
            $route = html_entity_decode(trim($m[2]), ENT_QUOTES, 'UTF-8');
            if (preg_match('/^https?:\/\//i', $route)) {
                $href = $route;
            } else {
                $href = url($route);
            }
            return '<a class="lab-link" href="' . e($href) . '">' . e($label) . '</a>';
        }, $safe);
        $safe = preg_replace('/(https?:\/\/[^\s<]+)/', '<a class="lab-link" href="$1" target="_blank" rel="noopener">$1</a>', $safe);
        $out .= '<p>' . $safe . '</p>';
    }
    if ($inCode && $code) {
        $out .= '<pre><code>' . e(implode("\n", $code)) . '</code></pre>';
    }
    return $out;
}
function difficulty_style(array $row): string {
    return 'color:' . e($row['badge_color'] ?? '#770505') . ';background:' . e($row['glow_color'] ?? 'rgba(119,5,5,.25)') . ';';
}
$chromeClass = ($currentUser && ($currentUser['role'] ?? '') === 'admin' && $chrome) ? ' admin-shell' : '';
$routePage = $_GET['page'] ?? 'hub';
$routeAction = $_GET['action'] ?? 'index';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/app.min.css?v=<?= e(ASSET_VERSION) ?>">
</head>
<body>
<div class="app-shell<?= $chromeClass ?>">
    <?php if (!$chrome && empty($hideSplash)): ?>
        <?php require ROOT_PATH . '/app/views/partials/splash.php'; ?>
    <?php endif; ?>
    <?php if ($chrome && $currentUser): ?>
        <?php require ROOT_PATH . '/app/views/partials/header.php'; ?>
        <main class="app-main">
            <?php require $viewPath; ?>
        </main>
        <?php require ROOT_PATH . '/app/views/partials/bottom_nav.php'; ?>
    <?php else: ?>
        <?php require $viewPath; ?>
    <?php endif; ?>
</div>
<script src="<?= BASE_URL ?>/public/js/app.min.js?v=<?= e(ASSET_VERSION) ?>" defer></script>
</body>
</html>
