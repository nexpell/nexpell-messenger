<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $_database, $tpl, $languageService;

$config = mysqli_fetch_array(safe_query("SELECT selected_style FROM settings_headstyle_config WHERE id=1"));
$class = htmlspecialchars((string)($config['selected_style'] ?? ''), ENT_QUOTES, 'UTF-8');

$texts = [
    'select_user' => $languageService->get('select_user'),
    'no_chats' => $languageService->get('no_chats'),
    'no_more_users' => $languageService->get('no_more_users'),
    'chat_with' => $languageService->get('chat_with'),
    'login_required' => $languageService->get('login_required'),
];

$data = [
    'class' => $class,
    'title' => htmlspecialchars($languageService->get('title'), ENT_QUOTES, 'UTF-8'),
    'subtitle' => htmlspecialchars($languageService->get('subtitle'), ENT_QUOTES, 'UTF-8'),
    'start_chat' => htmlspecialchars($languageService->get('start_chat'), ENT_QUOTES, 'UTF-8'),
    'chats' => htmlspecialchars($languageService->get('chats'), ENT_QUOTES, 'UTF-8'),
    'chat' => htmlspecialchars($languageService->get('chat'), ENT_QUOTES, 'UTF-8'),
    'chat_hint' => htmlspecialchars($languageService->get('chat_hint'), ENT_QUOTES, 'UTF-8'),
    'select_user' => htmlspecialchars($texts['select_user'], ENT_QUOTES, 'UTF-8'),
    'message_placeholder' => htmlspecialchars($languageService->get('message_placeholder'), ENT_QUOTES, 'UTF-8'),
    'send' => htmlspecialchars($languageService->get('send'), ENT_QUOTES, 'UTF-8'),
    'login_required_title' => htmlspecialchars($languageService->get('login_required_title'), ENT_QUOTES, 'UTF-8'),
    'login_required' => htmlspecialchars($texts['login_required'], ENT_QUOTES, 'UTF-8'),
    'login_redirect_hint' => htmlspecialchars($languageService->get('login_redirect_hint'), ENT_QUOTES, 'UTF-8'),
    'redirect_url' => '/',
    'redirect_delay' => '5000',
    'js_lang' => (string)json_encode($texts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT),
];

echo $tpl->loadTemplate('messenger', 'head', $data, 'plugin');

if (empty($_SESSION['userID'])) {
    echo $tpl->loadTemplate('messenger', 'login_required', $data, 'plugin');
    return;
}

echo $tpl->loadTemplate('messenger', 'content', $data, 'plugin');

?>
