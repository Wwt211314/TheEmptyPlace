<?php
require __DIR__ . '/common.php';
$id = (int)param('s');
$story = query("$memory_sql WHERE m.memory_id = ?", [$id])->fetch();
if (!can_read($story)) {
    stop_page(404, 'This memory is unavailable.');
}

$public = $story['visibility'] === 'public';
$owner = $story['author_id'] == $user_id;
$saved = $user && query('SELECT 1 FROM saved_memories WHERE user_id = ? AND memory_id = ?', [$user_id, $id])->fetchColumn();
if ($is_post) {
    if (!$public) {
        stop_page(403, 'Only public memories can be saved or reported.');
    }
    $action = post('action');
    if ($action === 'feedback') {
        $error = save_feedback($id);
    } else {
        require_login();
        if (!in_array($action, ['save', 'remove'], true)) {
            stop_page(400, 'Unknown bookmark action.');
        }
        if ($action === 'save' && !$saved) {
            query('INSERT INTO saved_memories (user_id, memory_id) VALUES (?, ?)', [$user_id, $id]);
        } elseif ($action === 'remove') {
            query('DELETE FROM saved_memories WHERE user_id = ? AND memory_id = ?', [$user_id, $id]);
        }
        redirect("story.php?s=$id");
    }
}

$notes = query('SELECT * FROM memory_notes WHERE memory_id = ? ORDER BY note_id', [$id])->fetchAll();
$headings = ['before_text' => 'Once, in everyday life', 'changed_text' => 'Then, what changed',
             'remains_text' => 'Now, what remains'];
// Follow the same scene to another public memory, wrapping back to the first.
$next = query("SELECT memory_id, title FROM memories
               WHERE visibility = 'public' AND theme_id = ? AND memory_id <> ?
               ORDER BY memory_id < ?, memory_id LIMIT 1", [$story['theme_id'], $id, $id])->fetch();
$feedback_kind = post('kind');
$feedback_text = post('message');

if ($direct) {
    api_result(['story' => story_data($story), 'notes' => $notes, 'saved' => $saved,
                'owner' => $owner, 'next' => $next ?: null]);
}
