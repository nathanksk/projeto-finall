<?php
$layoutArea = $layoutArea ?? 'public';

if ($layoutArea === 'private') {
    require __DIR__ . '/private_header.php';
    return;
}

require __DIR__ . '/public_header.php';
