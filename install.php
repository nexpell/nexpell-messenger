<?php

if (!function_exists('safe_query')) {
    die('Access denied');
}

global $plugin;

PluginInstallerHelper::install([

    'modulname'  => 'messenger',
    'name'       => 'Messenger',
    'version'    => (string)($plugin['version'] ?? '0.0.0'),
    'author'     => 'T-Seven',
    'website'    => 'https://www.nexpell.de',
    'path'       => 'includes/plugins/messenger/',

    'admin_file' => '',
    'index_link' => 'messenger',
    'sidebar'    => 'deactivated',

    'languages' => [
        'plugin_info_messenger' => [
            'de' => 'Mit diesem Plugin kannst du private Nachrichten zwischen Benutzern senden und empfangen.',
            'en' => 'With this plugin you can send and receive private messages between users.',
            'it' => 'Con questo plugin puoi inviare e ricevere messaggi privati tra gli utenti.'
        ]
    ],

    'permissions' => [
        'messenger'
    ]

]);

safe_query("CREATE TABLE IF NOT EXISTS plugins_messages (
  id INT(11) NOT NULL AUTO_INCREMENT,
  sender_id VARCHAR(255) NOT NULL,
  receiver_id VARCHAR(255) NOT NULL,
  text TEXT NOT NULL,
  image_url VARCHAR(255) DEFAULT NULL,
  timestamp TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
