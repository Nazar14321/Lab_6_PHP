<?php
if (!function_exists('render_paragraphs')) {
    function render_paragraphs(array $lines): void {
        foreach ($lines as $p) {
            echo '<p>' . htmlspecialchars($p) . '</p>';
        }
    }
}
