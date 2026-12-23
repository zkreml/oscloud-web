<?php /** Loga partnerů a podporovatelů: items = [['name' =>, 'url' =>, 'img' => 'img/sponzori/x.svg', 'w' =>, 'h' =>]] */ ?>
<ul class="sponsors">
    <?php foreach ($block['items'] as $s): ?>
        <li>
            <a href="<?= e($s['url']) ?>" rel="noopener" title="<?= e($s['name']) ?>">
                <img src="<?= asset($s['img']) ?>" alt="<?= e($s['name']) ?>" width="<?= (int) $s['w'] ?>" height="<?= (int) $s['h'] ?>" loading="lazy">
            </a>
        </li>
    <?php endforeach; ?>
</ul>
<?php if (!empty($block['after'])): ?>
    <p class="card-grid__after"><?= rich($block['after']) ?></p>
<?php endif; ?>
