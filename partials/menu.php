<?php
?>
<nav class="menu">
    <ul>
        <?php foreach ($menuItems as $item):
            $isActive = (basename($item['href'], '.php') === ($activePage ?? 'index'));
            ?>
            <li class="<?= $isActive ? 'active' : '' ?>">
                <a href="<?= htmlspecialchars($item['href']) ?>">
                    <?= htmlspecialchars($item['label']  ?? 'Посилання') ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
