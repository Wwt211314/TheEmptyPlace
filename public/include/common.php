<?php
function escape($text)
{
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function token_field()
{
    echo '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';
}

function excerpt($memory)
{
    $text = $memory['before_text'] ?: $memory['changed_text'] ?: $memory['remains_text'];
    return escape(mb_strimwidth($text ?? '', 0, 118, '…'));
}
