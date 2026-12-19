<?php
require __DIR__ . '/common.php';
$themes = query('SELECT * FROM themes ORDER BY sort_order')->fetchAll();
$images = ['Table' => 'story-cup-ring', 'Doorway' => 'story-door', 'Letters' => 'story-drawer'];
$stories = query("$memory_sql WHERE m.visibility = 'public' ORDER BY m.memory_id DESC LIMIT 3")->fetchAll();

if ($direct) {
    api_result(['themes' => $themes, 'stories' => array_map('story_data', $stories)]);
}
