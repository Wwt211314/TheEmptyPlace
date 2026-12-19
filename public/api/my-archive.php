<?php
require __DIR__ . '/common.php';
require_login();

if ($is_post) {
    $id = (int)post('memory_id');
    if (post('action') === 'delete') {
        $result = query('DELETE FROM memories WHERE memory_id = ? AND author_id = ?', [$id, $user_id]);
        $message = 'Memory deleted.';
    } elseif (post('action') === 'withdraw') {
        $result = query("UPDATE memories SET visibility = 'private' WHERE memory_id = ? AND author_id = ?", [$id, $user_id]);
        $message = 'Returned to private drafts.';
    }
    if (!isset($result) || !$result->rowCount()) {
        stop_page(404, 'This record is unavailable or already changed.');
    }
    redirect('my-archive.php', $message);
}

$stories = query("$memory_sql WHERE m.author_id = ? ORDER BY m.updated_at DESC, m.memory_id DESC", [$user_id])->fetchAll();
$counts = array_count_values(array_column($stories, 'visibility'));
$notes = query('SELECT n.memory_id, COUNT(*) FROM memory_notes n JOIN memories m ON m.memory_id = n.memory_id
                WHERE m.author_id = ? GROUP BY n.memory_id', [$user_id])->fetchAll(PDO::FETCH_KEY_PAIR);

if ($direct) {
    api_result(['stories' => array_map('story_data', $stories), 'counts' => $counts, 'notes' => $notes]);
}
