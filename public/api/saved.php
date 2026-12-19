<?php
require __DIR__ . '/common.php';
require_login();

if ($is_post) {
    query('DELETE FROM saved_memories WHERE user_id = ? AND memory_id = ?', [$user_id, (int)post('memory_id')]);
    redirect('saved.php', 'Removed from Saved.');
}

// Keep the bookmark, but never fetch the title of a withdrawn record.
$saved = query("SELECT s.memory_id, s.saved_at, m.title, t.name AS theme
                FROM saved_memories s
                LEFT JOIN memories m ON m.memory_id = s.memory_id AND m.visibility = 'public'
                LEFT JOIN themes t ON t.theme_id = m.theme_id
                WHERE s.user_id = ? ORDER BY s.saved_at DESC, s.memory_id DESC", [$user_id])->fetchAll();

if ($direct) {
    api_result(['saved' => $saved]);
}
