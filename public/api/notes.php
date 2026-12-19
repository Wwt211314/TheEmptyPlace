<?php
require __DIR__ . '/common.php';
require_login();
$id = (int)param('s');
$story = query('SELECT title, visibility FROM memories WHERE memory_id = ? AND author_id = ?', [$id, $user_id])->fetch();
if (!$story) {
    stop_page(404, 'This memory is unavailable.');
}

$edit = (int)param('edit');
$current = ['note_text' => '', 'memory_source' => 'uncertain'];
if (isset($_GET['edit'])) {
    $current = query('SELECT * FROM memory_notes WHERE note_id = ? AND memory_id = ?', [$edit, $id])->fetch();
    if (!$current) {
        stop_page(404, 'This note is unavailable.');
    }
}

if ($is_post) {
    $text = post('note_text');
    $source = post('memory_source');
    $delete = $edit && post('action') === 'delete';
    if (!$delete && ($text === '' || mb_strlen($text) > 9000 || !isset($sources[$source]))) {
        $error = 'Choose a source and write a note of 1 to 9,000 characters.';
    } else {
        $pdo->beginTransaction();
        if ($delete) {
            query('DELETE FROM memory_notes WHERE note_id = ? AND memory_id = ?', [$edit, $id]);
        } elseif ($edit) {
            query('UPDATE memory_notes SET note_text = ?, memory_source = ? WHERE note_id = ? AND memory_id = ?',
                  [$text, $source, $edit, $id]);
        } else {
            query('INSERT INTO memory_notes (note_text, memory_source, memory_id) VALUES (?, ?, ?)', [$text, $source, $id]);
        }
        // A new passage must be reviewed before it becomes public.
        query("UPDATE memories SET visibility = IF(visibility = 'public', 'in_review', visibility),
               updated_at = NOW() WHERE memory_id = ?", [$id]);
        $pdo->commit();
        redirect("notes.php?s=$id", $delete ? 'Note deleted.' : 'Note saved.');
    }
}
$notes = query('SELECT * FROM memory_notes WHERE memory_id = ? ORDER BY note_id', [$id])->fetchAll();
if ($error) {
    $current['note_text'] = post('note_text');
    $current['memory_source'] = post('memory_source');
}

if ($direct) {
    api_result(['story' => $story, 'notes' => $notes, 'current' => $current]);
}
