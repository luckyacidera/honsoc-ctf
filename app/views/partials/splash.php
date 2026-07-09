<div id="splash-screen" class="splash scanline-wrap select-none">
    <?php require ROOT_PATH . '/app/views/partials/circuit_bg.php'; ?>
    <svg class="splash-traces" aria-hidden="true">
        <line class="anim-draw" x1="0" y1="40%" x2="50%" y2="40%" stroke="#770505" stroke-width="1.5" />
        <line class="anim-draw-2" x1="100%" y1="40%" x2="50%" y2="40%" stroke="#770505" stroke-width="1.5" />
        <line class="anim-draw" x1="50%" y1="0" x2="50%" y2="35%" stroke="#770505" stroke-width="1.5" />
        <line class="anim-draw-3" x1="50%" y1="100%" x2="50%" y2="55%" stroke="#770505" stroke-width="1.5" />
        <circle cx="50%" cy="40%" r="4" fill="#770505" class="anim-node" />
    </svg>
    <div class="splash-logo">
        <p class="splash-kicker anim-fade">HONSOC presents</p>
        <h1 class="splash-title anim-power">HonSoc</h1>
        <h2 class="splash-subtitle anim-fade2">CTF</h2>
        <p class="splash-version anim-fade3">v2025.1 // SYSTEM ONLINE</p>
    </div>
    <div class="splash-progress anim-fade4">
        <div class="progress-meta"><span>INITIALIZING CIRCUITS</span><span id="splash-pct">0%</span></div>
        <div class="progress-track"><div id="splash-bar" class="progress-bar"></div></div>
    </div>
</div>
