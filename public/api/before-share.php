<?php
require __DIR__ . '/common.php';
if ($is_post) {
    $error = save_feedback();
}
$drafts = $user && query("SELECT 1 FROM memories WHERE author_id = ? AND visibility = 'private' LIMIT 1", [$user_id])->fetchColumn();
$sample = query("$memory_sql WHERE m.visibility = 'public' ORDER BY m.memory_id LIMIT 1")->fetch();
$feedback_kind = post('kind');
$feedback_text = post('message');

if ($direct) {
    api_result(['has_drafts' => $drafts, 'sample' => story_data($sample)]);
}
