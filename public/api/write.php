<?php
require __DIR__ . '/common.php';
require_login();

$id = (int)param('s');
$memory = ['anonymous_display' => $user['anonymous_default']];
if (isset($_GET['s'])) {
    $memory = query('SELECT *, photo_data IS NOT NULL AS uploaded FROM memories
                     WHERE memory_id = ? AND author_id = ?', [$id, $user_id])->fetch();
    if (!$memory) {
        stop_page(404, 'This record is unavailable for editing.');
    }
}

$themes = query('SELECT theme_id, name FROM themes ORDER BY sort_order')->fetchAll();
$passages = ['before_text' => 'What everyday life was like',
             'changed_text' => 'What changed', 'remains_text' => 'What you still remember'];
$share = $id ? $memory['visibility'] !== 'private' : $user['default_visibility'] === 'review';
$photo = $id ? photo_url($memory) : '';

if ($is_post || $error) {
    $fields = ['title', 'theme_id', 'before_text', 'changed_text', 'remains_text',
               'object_status', 'memory_source', 'anonymous_display'];
    $values = [];
    foreach ($fields as $field) {
        $memory[$field] = post($field);
        $values[$field] = $memory[$field];
    }
    $share = post('intent') === 'review';
}

if ($is_post) {
    $text = [$memory['before_text'], $memory['changed_text'], $memory['remains_text']];
    if (mb_strlen($memory['title']) < 2 || mb_strlen($memory['title']) > 90) {
        $error = 'Enter a title of 2 to 90 characters.';
    } elseif (implode('', $text) === '' || max(array_map('mb_strlen', $text)) > 9000) {
        $error = 'Write in at least one section. Each section can hold up to 9,000 characters.';
    } elseif (!ctype_digit(post('theme_id')) || !in_array((int)post('theme_id'), array_column($themes, 'theme_id'), true)) {
        $error = 'Select an existing scene.';
    } elseif (!isset($statuses[post('object_status')], $sources[post('memory_source')])) {
        $error = 'Choose the object status and the source of this memory.';
    } elseif (!in_array(post('intent'), ['draft', 'review'], true) || !in_array(post('anonymous_display'), ['0', '1'], true)) {
        $error = 'Choose a sharing option.';
    }

    // Keep an existing photo unless the author removes or replaces it.
    $path = $memory['photo_path'] ?? null;
    $data = $memory['photo_data'] ?? null;
    if (isset($_POST['remove_photo'])) {
        $path = $data = null;
    }
    $file = $_FILES['image'] ?? null;
    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $info = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
        if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp']) || $file['size'] > 819200) {
            $error = 'Choose a JPG, PNG or WebP photo up to 800 KB.';
        } else {
            $path = null;
            $data = file_get_contents($file['tmp_name']);
        }
    }

    if (!$error) {
        // MySQL accepts SET for both INSERT and UPDATE.
        $columns = 'title=:title, theme_id=:theme_id, before_text=:before_text, changed_text=:changed_text,
                    remains_text=:remains_text, object_status=:object_status, memory_source=:memory_source,
                    anonymous_display=:anonymous_display, photo_path=:path, photo_data=:photo, visibility=:visibility';
        $values['path'] = $path;
        $values['photo'] = $data;
        $values['visibility'] = $share ? 'in_review' : 'private';
        $values['author'] = $user_id;
        if ($id) {
            $values['id'] = $id;
            query("UPDATE memories SET $columns WHERE author_id=:author AND memory_id=:id", $values);
        } else {
            query("INSERT INTO memories SET $columns, author_id=:author", $values);
        }
        redirect('my-archive.php', $share ? 'Sent for review.' : 'Private draft saved.');
    }
}

if ($direct) {
    api_result(['memory' => $id ? story_data($memory) : null, 'themes' => $themes, 'statuses' => $statuses, 'sources' => $sources]);
}
