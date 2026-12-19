<?php
require __DIR__ . '/common.php';
$theme_id = (int)param('theme');
$themes = query('SELECT theme_id, name FROM themes ORDER BY sort_order')->fetchAll();
$stories = query("$memory_sql WHERE m.visibility = 'public' AND (? = 0 OR m.theme_id = ?)
                  ORDER BY m.memory_id DESC LIMIT 5", [$theme_id, $theme_id])->fetchAll();
$featured = query("SELECT memory_id, title FROM memories WHERE visibility = 'public' ORDER BY memory_id LIMIT 1")->fetch();

if ($direct) {
    api_result(['themes' => $themes, 'stories' => array_map('story_data', $stories), 'featured' => $featured]);
}
