<?php
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/partials/paragraph.php';

$activePage  = $activePage  ?? 'index';
$activeTitle = $activeTitle ?? 'index';
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($activeTitle) ?></title>

    <link rel="stylesheet" href="assets/styles.css" />
    <script src="assets/app.js" defer></script>
</head>
<body>

<div class="layout">

    <!-- Блок 1 -->
    <section class="b b1">
        <div class="badge x"><?= htmlspecialchars($x) ?></div>
        <div class="b1-right">
            <?php
            if ($menuBlock === 1) {
                require __DIR__ . '/partials/menu.php';
            } else {
                render_paragraphs($text1);
            }
            ?>
        </div>
    </section>

    <!-- Блок 2 -->
    <section class="b b2">
        <?php if ($activePage === 'world1'): ?>
            <ul>
                <?php foreach ($listUl as $li): ?>
                    <li><?= htmlspecialchars($li) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php render_paragraphs($text2); ?>
        <?php endif; ?>
    </section>

    <!-- Блок 3 -->
    <section class="b b3">
        <?php if ($activePage === 'world2'): ?>
            <ol>
                <?php foreach ($listOl as $li): ?>
                    <li><?= htmlspecialchars($li) ?></li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <?php render_paragraphs($text3); ?>
        <?php endif; ?>
    </section>

    <!-- Блок 4: меню + Play -->
    <section class="b b4">
        <?php require __DIR__ . '/partials/menu.php'; ?>

        <div class="play-wrapper">
            <button id="play-btn" type="button">
                <?= htmlspecialchars($playLabel) ?>
            </button>
        </div>
    </section>

    <!-- Блок 5 -->
    <section class="b b5">
        <?php if ($activePage === 'world3'): ?>
            <ul class="links">
                <?php foreach ($links as $lnk): ?>
                    <li>
                        <a href="<?= htmlspecialchars($lnk['href']) ?>"
                           target="_blank" rel="noopener">
                            <?= htmlspecialchars($lnk['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php render_paragraphs($text5); ?>
        <?php endif; ?>
    </section>

    <!-- Блок 6: текст + таблиця подій -->
    <section class="b b6">
        <?php if ($activePage === 'world4'): ?>
            <img src="<?= htmlspecialchars($imageSrc) ?>"
                 alt="<?= htmlspecialchars($imageAlt) ?>"
                 width="500" loading="lazy">
        <?php else: ?>
            <?php render_paragraphs($text6); ?>
        <?php endif; ?>

        <div id="events-table-container"></div>
    </section>

    <!-- Блок 7 -->
    <section class="b b7">
        <?php if ($activePage === 'world5'): ?>
            <img src="<?= htmlspecialchars($imageSrc) ?>"
                 alt="<?= htmlspecialchars($imageAlt) ?>"
                 usemap="#<?= htmlspecialchars($useMapName) ?>"
                 width="500">
            <map name="<?= htmlspecialchars($useMapName) ?>">
                <?php foreach ($imageMapAreas as $a): ?>
                    <area shape="<?= htmlspecialchars($a['shape']) ?>"
                          coords="<?= htmlspecialchars($a['coords']) ?>"
                          href="<?= htmlspecialchars($a['href']) ?>"
                          alt="<?= htmlspecialchars($a['title']) ?>"
                          title="<?= htmlspecialchars($a['title']) ?>">
                <?php endforeach; ?>
            </map>
        <?php else: ?>
            <div class="b7-left"><?php render_paragraphs($text7); ?></div>
            <div class="badge y"><?= htmlspecialchars($y) ?></div>
        <?php endif; ?>
    </section>

</div>

<!-- Шар work з анімацією -->
<div id="work-layer" class="work hidden">
    <div class="work-inner">

        <!-- Controls: зліва кнопки, справа повідомлення -->
        <div class="work-controls">
            <div class="controls-buttons">
                <button id="close-btn" type="button">
                    <?= htmlspecialchars($closeLabel) ?>
                </button>
                <button id="start-btn" type="button">
                    <?= htmlspecialchars($startLabel) ?>
                </button>
                <button id="stop-btn" type="button" hidden>
                    <?= htmlspecialchars($stopLabel) ?>
                </button>
                <button id="reload-btn" type="button" hidden>
                    <?= htmlspecialchars($reloadLabel) ?>
                </button>
            </div>

            <div id="controls-messages" class="controls-messages"></div>
        </div>

        <!-- Область anim -->
        <div id="anim" class="anim">
            <canvas id="anim-canvas"></canvas>
        </div>
    </div>
</div>

</body>
</html>
