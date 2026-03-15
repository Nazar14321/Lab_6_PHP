<?php
if (!function_exists('renderParagraphs')) {
    function renderParagraphs(array $lines): void {
        foreach ($lines as $p) {
            echo '<p>' . htmlspecialchars($p) . '</p>';
        }
    }
}
