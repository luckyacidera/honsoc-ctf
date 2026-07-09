<svg class="circuit-bg" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
<?php $hLines=[8,19,31,44,57,69,82,93]; $vLines=[6,16,27,38,51,63,74,86,95]; ?>
<?php foreach ($hLines as $i=>$y): ?><line x1="0" y1="<?= $y ?>%" x2="100%" y2="<?= $y ?>%" stroke="#770505" stroke-width="<?= $i%3===0 ? '1.5' : '0.8' ?>" /><?php endforeach; ?>
<?php foreach ($vLines as $i=>$x): ?><line x1="<?= $x ?>%" y1="0" x2="<?= $x ?>%" y2="100%" stroke="#770505" stroke-width="<?= $i%3===0 ? '1.5' : '0.8' ?>" /><?php endforeach; ?>
<?php foreach ($hLines as $yi=>$y): foreach ($vLines as $xi=>$x): ?><circle cx="<?= $x ?>%" cy="<?= $y ?>%" r="<?= $yi%2===0 && $xi%2===0 ? '2.5' : '1.5' ?>" fill="#770505" opacity="<?= $yi%2===0 && $xi%2===0 ? '0.9' : '0.5' ?>" /><?php endforeach; endforeach; ?>
<path d="M 16% 31% L 27% 31% L 27% 44%" stroke="#770505" stroke-width="2" fill="none" />
<path d="M 63% 19% L 74% 19% L 74% 31%" stroke="#770505" stroke-width="2" fill="none" />
<path d="M 38% 57% L 51% 57% L 51% 69%" stroke="#770505" stroke-width="2" fill="none" />
<path d="M 86% 44% L 95% 44% L 95% 57%" stroke="#770505" stroke-width="1.5" fill="none" />
</svg>
