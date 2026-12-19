<?php
require __DIR__ . '/common.php';

$photo = query('SELECT author_id, visibility, photo_data FROM memories WHERE memory_id = ?',
               [(int)param('s')])->fetch();
if (!can_read($photo) || !$photo['photo_data']) {
    stop_page(404, 'Photo unavailable.');
}
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . getimagesizefromstring($photo['photo_data'])['mime']);
echo $photo['photo_data'];
