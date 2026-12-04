<?php
// Return a small category illustration; the visible name labels the link.
function categoryIcon($category) {
    // Match each category name to an SVG drawing.
    $icons = [
        'biography' => '<circle cx="32" cy="21" r="9"/><path d="M15 54v-5c0-10 7-16 17-16s17 6 17 16v5M22 54h20"/>',
        'business' => '<rect x="9" y="23" width="46" height="31" rx="3"/><path d="M23 23v-9h18v9M9 34c14 8 32 8 46 0M28 34h8v9h-8z"/>',
        'cookery' => '<path d="M19 32c-14-2-12-20 1-20 4-10 20-10 24 0 13 0 15 18 1 20v21H19zM19 44h26M27 27v9M37 27v9"/>',
        'fiction' => '<path d="M32 20C22 13 13 13 6 16v35c8-3 17-2 26 4 9-6 18-7 26-4V16c-7-3-16-3-26 4v35M14 25l10 2M14 34l10 2M40 27l10-2M40 36l10-2"/>',
        'health' => '<path d="M32 54 11 33C-5 14 19 1 32 17 45 1 69 14 53 33zM20 31h8l4-9 5 17 4-8h6"/>',
        'self-help' => '<path d="M32 55V31M32 42C12 43 9 32 10 23c13-1 23 5 22 19M32 33c-1-18 10-24 23-22 1 12-6 23-23 22M21 55h22"/>',
        'technology' => '<rect x="9" y="10" width="46" height="34" rx="3"/><path d="M24 55h16M32 44v11M25 21l-7 6 7 6M39 21l7 6-7 6M35 19l-6 16"/>',
        'travel' => '<circle cx="32" cy="32" r="24"/><ellipse cx="32" cy="32" rx="11" ry="24"/><path d="M8 32h48M13 18h38M13 46h38"/>'
    ];
    // Ignore capital letters and use the fiction icon for unknown names.
    $drawing = $icons[strtolower(trim($category))] ?? $icons['fiction'];
    // Hide the decorative icon from screen readers to avoid repeated labels.
    return '<svg class="category-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $drawing . '</svg>';
}
