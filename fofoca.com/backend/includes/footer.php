<?php
$layoutArea = $layoutArea ?? 'public';

if ($layoutArea === 'private') {
    require __DIR__ . '/private_footer.php';
    return;
}

require __DIR__ . '/public_footer.php';
