<?php
// Pages include the same PHP files that handle direct requests to /api/.
$direct = realpath(dirname($_SERVER['SCRIPT_FILENAME'])) === __DIR__;
if ($direct && in_array(basename($_SERVER['SCRIPT_NAME']), ['common.php', 'response.php'], true)) {
    send_json(['ok' => false, 'error' => 'Not an endpoint.'], 404);
}
$is_post = $_SERVER['REQUEST_METHOD'] === 'POST';
$json = $direct && (!$is_post || !str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'text/html'));
$form_url = basename($_SERVER['SCRIPT_NAME']);
if ($_GET) {
    $form_url .= '?' . http_build_query($_GET);
}

function send_json($data, $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function redirect($page, $message = '')
{
    global $json;
    $url = $page === '../index.php' ? $page : '../page/' . $page;
    if ($json) {
        send_json(['ok' => true, 'message' => $message, 'redirect' => $url, 'token' => $_SESSION['token'] ?? null]);
    }
    $_SESSION['message'] = $message;
    header("Location: $url", true, 303);
    exit;
}

// Direct GET returns JSON. On a form error, return to the same page with its input.
function api_result($data)
{
    global $error, $form_url, $is_post, $json;
    if ($error && !$json) {
        $input = $_POST;
        unset($input['password'], $input['token']);
        $_SESSION['retry'] = ['url' => $form_url, 'error' => $error, 'input' => $input];
        redirect($form_url);
    }
    if ($error || $is_post) {
        stop_page(422, $error ?: 'Unknown action.');
    }
    send_json(['ok' => true, 'data' => $data, 'token' => $_SESSION['token']]);
}

function stop_page($code, $message)
{
    global $json;
    if ($json) {
        send_json(['ok' => false, 'error' => $message], $code);
    }
    http_response_code($code);
    $home = basename($_SERVER['SCRIPT_NAME']) === 'index.php' ? 'index.php' : '../index.php';
    $base = dirname($home);
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width">';
    echo '<title>Request unavailable · The Empty Place</title><link rel="stylesheet" href="' . $base . '/assets/css/common.css">';
    echo '<main class="wrap page-head"><p class="kicker">The Empty Place · ' . $code . '</p>';
    echo '<h1>' . escape($message) . '</h1><div class="actions"><a class="solid" href="' . $home . '">Back to home</a>';
    exit('<a class="link" href="' . $base . '/page/explore.php">Browse public records</a></div></main></html>');
}

set_exception_handler(function ($error) {
    // Avoid logging query values, credentials and request bodies on shared hosts.
    error_log(sprintf('The Empty Place: %s (%s) at %s:%d',
        get_class($error), $error->getCode(), basename($error->getFile()), $error->getLine()));
    stop_page(500, 'Could not complete this request. Check the database settings and try again.');
});
