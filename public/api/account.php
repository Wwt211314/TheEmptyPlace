<?php
require __DIR__ . '/common.php';
require_login();

if ($is_post) {
    $action = post('action');
    if ($action === 'delete' && post('confirm') !== 'DELETE MY ACCOUNT') {
        $error = 'Type DELETE MY ACCOUNT to confirm deletion.';
    } elseif ($action === 'logout' || $action === 'delete') {
        if ($action === 'delete') {
            query('DELETE FROM users WHERE user_id = ?', [$user_id]);
        }
        $_SESSION = [];
        session_destroy();
        redirect('../index.php');
    } elseif ($action === 'profile' && post('nickname') !== '' && mb_strlen(post('nickname')) <= 40) {
        query('UPDATE users SET nickname = ? WHERE user_id = ?', [post('nickname'), $user_id]);
    } elseif ($action === 'publication' && in_array(post('default_visibility'), ['private', 'review'], true)) {
        query('UPDATE users SET default_visibility = ? WHERE user_id = ?', [post('default_visibility'), $user_id]);
    } elseif ($action === 'privacy') {
        query('UPDATE users SET anonymous_default = ? WHERE user_id = ?', [(int)isset($_POST['anonymous_default']), $user_id]);
    } else {
        $error = 'Check the nickname or publication preference and try again.';
    }
    if (!$error) {
        redirect('account.php', 'Your changes have been saved.');
    }
}

if ($direct) {
    api_result($user);
}
