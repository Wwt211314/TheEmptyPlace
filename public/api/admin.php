<?php
require __DIR__ . '/common.php';
require_login();
if (!$is_reviewer) {
    stop_page(403, 'Only reviewers can use this page.');
}

$themes = query('SELECT t.*, (SELECT COUNT(*) FROM memories m WHERE m.theme_id = t.theme_id) AS uses_count
                 FROM themes t ORDER BY sort_order, theme_id')->fetchAll();
if ($is_post) {
    $action = post('action');
    $id = (int)post('id');
    if (in_array($action, ['approve', 'return_private', 'withdraw'], true)) {
        // Record the decision only if this story is still in the expected state.
        $old = $action === 'withdraw' ? 'public' : 'in_review';
        $new = $action === 'approve' ? 'public' : 'private';
        $decision = $action === 'approve' ? 'approve' : 'return_private';
        $pdo->beginTransaction();
        $result = query('UPDATE memories SET visibility = ?
                         WHERE memory_id = ? AND visibility = ? AND author_id <> ?', [$new, $id, $old, $user_id]);
        if ($result->rowCount()) {
            query('INSERT INTO reviews (memory_id, reviewer_id, decision) VALUES (?, ?, ?)', [$id, $user_id, $decision]);
            $pdo->commit();
            redirect('admin.php', $new === 'public' ? 'Memory published.' : 'Returned to the author’s private archive.');
        }
        $pdo->rollBack();
        $error = 'The record has changed or you are its author. No decision was saved.';
    } elseif ($action === 'handled') {
        query("UPDATE feedback SET status = 'handled' WHERE feedback_id = ?", [$id]);
        redirect('admin.php', 'Feedback marked as handled.');
    } elseif ($action === 'add') {
        $name = post('name');
        if ($name === '' || mb_strlen($name) > 30 || mb_strlen(post('description')) > 500) {
            $error = 'Enter a theme name of 1–30 characters and a description up to 500 characters.';
        } elseif (query('SELECT 1 FROM themes WHERE name = ?', [$name])->fetchColumn()) {
            $error = 'This theme already exists.';
        } else {
            $order = $themes ? max(array_column($themes, 'sort_order')) + 1 : 1;
            query('INSERT INTO themes (name, description, sort_order) VALUES (?, ?, ?)', [$name, post('description'), $order]);
            redirect('admin.php', 'Theme added.');
        }
    } elseif ($action === 'delete') {
        $result = query('DELETE FROM themes WHERE theme_id = ?
                         AND NOT EXISTS (SELECT 1 FROM memories WHERE theme_id = ?)', [$id, $id]);
        if ($result->rowCount()) {
            redirect('admin.php', 'Unused theme deleted.');
        }
        $error = 'This theme is in use or no longer exists.';
    } elseif ($action === 'up' || $action === 'down') {
        $index = array_search($id, array_column($themes, 'theme_id'), true);
        $other = $index + ($action === 'up' ? -1 : 1);
        if ($index !== false && isset($themes[$other])) {
            $pdo->beginTransaction();
            query('UPDATE themes SET sort_order = ? WHERE theme_id = ?', [$themes[$other]['sort_order'], $id]);
            query('UPDATE themes SET sort_order = ? WHERE theme_id = ?', [$themes[$index]['sort_order'], $themes[$other]['theme_id']]);
            $pdo->commit();
            redirect('admin.php#themes', 'Theme order updated.');
        }
        $error = 'This theme cannot move any further.';
    }
}

$queue = query("$memory_sql WHERE m.visibility = 'in_review' ORDER BY m.updated_at")->fetchAll();
$counts = query('SELECT visibility, COUNT(*) FROM memories GROUP BY visibility')->fetchAll(PDO::FETCH_KEY_PAIR);
$feedback = query("SELECT f.*, m.title FROM feedback f
                   LEFT JOIN memories m ON m.memory_id = f.memory_id AND m.visibility = 'public'
                   ORDER BY f.status, f.kind = 'privacy' DESC, f.feedback_id DESC")->fetchAll();
$open = array_count_values(array_column($feedback, 'status'))['open'] ?? 0;

$keyword = param('q');
$matching_themes = array_filter($themes, function ($theme) use ($keyword) {
    return mb_stripos($theme['name'], $keyword) !== false;
});
$adding = $error && post('action') === 'add';
$theme_name = post('name');
$description = post('description');

if ($direct) {
    api_result(['queue' => array_map('story_data', $queue), 'counts' => $counts,
                'feedback' => $feedback, 'themes' => array_values($matching_themes)]);
}
