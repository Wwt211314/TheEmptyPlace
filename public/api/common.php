<?php
ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
session_name('empty_place');
session_start([
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Lax',
]);
require __DIR__ . '/response.php';
require __DIR__ . '/../include/common.php';
require __DIR__ . '/../config/database.php';

function query($sql, $values = [])
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($values);
    return $statement;
}

function post($name)
{
    global $input;
    return is_string($input[$name] ?? null) ? trim($input[$name]) : '';
}

function param($name)
{
    return is_string($_GET[$name] ?? null) ? trim($_GET[$name]) : '';
}

$input = $_POST;
$error = $message = '';
if (!$direct && !$is_post) {
    $message = $_SESSION['message'] ?? '';
    $retry = $_SESSION['retry'] ?? [];
    if (($retry['url'] ?? '') === $form_url) {
        $error = $retry['error'];
        $input = $retry['input'];
        unset($_SESSION['retry']);
    }
    unset($_SESSION['message']);
}

// Every form that changes data must belong to this session.
$_SESSION['token'] ??= bin2hex(random_bytes(24));

// Reject malformed IDs instead of treating "1abc" as record 1.
foreach (['s', 'edit'] as $key) {
    if (isset($_GET[$key]) && !ctype_digit(param($key))) {
        stop_page(404, 'Invalid record number.');
    }
}

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD', 'POST'], true)) {
    stop_page(405, 'Method not allowed.');
}
if ($is_post && in_array(basename($_SERVER['SCRIPT_NAME']), ['index.php', 'explore.php', 'themes.php', 'photo.php'], true)) {
    stop_page(405, 'This page only supports reading.');
}
if ($is_post && !hash_equals($_SESSION['token'], post('token'))) {
    stop_page(403, 'This form has expired. Reload the page and try again.');
}

$user_id = $_SESSION['user_id'] ?? 0;
$user = $user_id ? query('SELECT nickname, email, role, default_visibility, anonymous_default FROM users WHERE user_id = ?', [$user_id])->fetch() : null;
$is_reviewer = $user && $user['role'] === 'reviewer';

function require_login()
{
    global $user, $json;
    if (!$user) {
        if ($json) {
            stop_page(401, 'Please log in to continue.');
        }
        // Return to the requested page after signing in.
        $_SESSION['next'] = basename($_SERVER['SCRIPT_NAME']);
        if (param('s') !== '') {
            $_SESSION['next'] .= '?s=' . (int)param('s');
        }
        redirect('login.php', 'Please log in to continue.');
    }
}

function can_read($memory)
{
    global $user_id, $is_reviewer;
    return $memory && ($memory['visibility'] === 'public'
        || $memory['author_id'] == $user_id
        || ($is_reviewer && $memory['visibility'] === 'in_review'));
}

$statuses = ['kept' => 'Still kept', 'lost' => 'Lost', 'destroyed' => 'Destroyed',
             'remembered_only' => 'Only in memory', 'unknown' => 'Whereabouts unknown'];
$sources = ['experienced' => 'My own experience', 'family' => 'Family account', 'uncertain' => 'Unsure'];
$visibility = ['private' => 'Private draft', 'in_review' => 'In review', 'public' => 'Public'];

// Lists only need to know whether a photo exists. photo.php reads the actual upload.
$memory_sql = "SELECT m.memory_id, m.author_id, m.theme_id, m.title, m.before_text, m.changed_text,
                      m.remains_text, m.memory_source, m.object_status, m.anonymous_display,
                      m.visibility, m.created_at, m.updated_at, m.photo_path,
                      m.photo_data IS NOT NULL AS uploaded, t.name AS theme,
                      IF(m.anonymous_display, 'Anonymous member', u.nickname) AS display_name
               FROM memories m
               JOIN themes t ON m.theme_id = t.theme_id
               JOIN users u ON m.author_id = u.user_id";

function photo_url($memory)
{
    if ($memory['uploaded']) {
        return '../api/photo.php?s=' . $memory['memory_id'];
    }
    return $memory['photo_path'] ? '../assets/images/' . $memory['photo_path'] : '';
}

// Never send a private author ID or raw photo bytes in a JSON record.
function story_data($story)
{
    if (!$story) {
        return null;
    }
    $story['photo_url'] = photo_url($story);
    unset($story['author_id'], $story['photo_data'], $story['photo_path'], $story['uploaded']);
    return $story;
}

function save_feedback($memory_id = null)
{
    $kind = post('kind');
    $allowed = $memory_id ? ['privacy', 'report'] : ['contact', 'privacy'];
    if (!in_array($kind, $allowed, true) || mb_strlen(post('message')) < 4 || mb_strlen(post('message')) > 1200) {
        return 'Choose a feedback type and write 4 to 1,200 characters.';
    }
    query('INSERT INTO feedback (memory_id, kind, message) VALUES (?, ?, ?)', [$memory_id, $kind, post('message')]);
    redirect($memory_id ? "story.php?s=$memory_id" : 'before-share.php', 'Thank you. Your message has reached the review desk.');
}
