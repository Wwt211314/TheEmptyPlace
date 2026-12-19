<?php
require __DIR__ . '/common.php';
$keyword = param('q');
$theme = param('theme');
$status = param('status');
$oldest = param('sort') === 'old';
$order = $oldest ? 'ASC' : 'DESC';

// INSTR looks for literal text, including % and _ in a title.
$stories = query("$memory_sql
    WHERE m.visibility = 'public'
      AND INSTR(CONCAT_WS(' ', m.title, m.before_text, m.changed_text, m.remains_text), ?) > 0
      AND INSTR(t.name, ?) > 0
      AND (? = '' OR m.object_status = ?)
    ORDER BY m.memory_id $order", [$keyword, $theme, $status, $status])->fetchAll();

if ($direct) {
    api_result(['count' => count($stories), 'stories' => array_map('story_data', $stories)]);
}
