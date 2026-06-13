<?php

if (!function_exists('safe_query')) {
    die('Access denied');
}

global $_database, $plugin;

$modulname = 'messenger';
$version = isset($plugin['version']) ? (string)$plugin['version'] : ($version ?? '1.0.3.3');
$pluginName = 'Messenger';
$pluginPath = 'includes/plugins/messenger/';

if (!function_exists('messenger_sql')) {
    function messenger_sql($value): string
    {
        return escape((string)$value);
    }
}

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

## SYSTEM #######################################################################

$pluginRes = safe_query("SELECT pluginID FROM settings_plugins WHERE modulname = 'messenger' LIMIT 1");
if ($pluginRes && ($pluginRow = mysqli_fetch_assoc($pluginRes))) {
    safe_query("UPDATE settings_plugins SET
        admin_file = '',
        activate = 1,
        author = 'T-Seven',
        website = 'https://www.nexpell.de',
        index_link = 'messenger',
        hiddenfiles = '',
        version = '" . messenger_sql($version) . "',
        path = '" . messenger_sql($pluginPath) . "',
        status_display = 1,
        plugin_display = 1,
        widget_display = 1,
        delete_display = 1,
        sidebar = 'deactivated'
        WHERE pluginID = " . (int)$pluginRow['pluginID'] . "
    ");
} else {
    safe_query("INSERT INTO settings_plugins
        (modulname, admin_file, activate, author, website, index_link, hiddenfiles, version, path, status_display, plugin_display, widget_display, delete_display, sidebar)
    VALUES
        ('messenger', '', 1, 'T-Seven', 'https://www.nexpell.de', 'messenger', '', '" . messenger_sql($version) . "', '" . messenger_sql($pluginPath) . "', 1, 1, 1, 1, 'deactivated')
    ");
}

safe_query("
    INSERT INTO settings_plugins_lang
        (content_key, language, content, modulname, updated_at)
    VALUES
        ('plugin_name_messenger', 'de', 'Messenger', 'messenger', NOW()),
        ('plugin_name_messenger', 'en', 'Messenger', 'messenger', NOW()),
        ('plugin_name_messenger', 'it', 'Messenger', 'messenger', NOW()),
        ('plugin_info_messenger', 'de', 'Mit diesem Plugin kannst du private Nachrichten zwischen Benutzern senden und empfangen.', 'messenger', NOW()),
        ('plugin_info_messenger', 'en', 'With this plugin you can send and receive private messages between users.', 'messenger', NOW()),
        ('plugin_info_messenger', 'it', 'Con questo plugin puoi inviare e ricevere messaggi privati tra gli utenti.', 'messenger', NOW())
    ON DUPLICATE KEY UPDATE
        content = VALUES(content),
        modulname = VALUES(modulname),
        updated_at = VALUES(updated_at)
");

safe_query("
    INSERT INTO settings_plugins_installed
        (name, modulname, description, version, author, url, folder, installed_date)
    VALUES
        ('Messenger', 'messenger', 'With this plugin you can send and receive private messages between users.', '" . messenger_sql($version) . "', 'nexpell-team', 'https://www.nexpell.de', 'messenger', NOW())
    ON DUPLICATE KEY UPDATE
        name = VALUES(name),
        description = VALUES(description),
        version = VALUES(version),
        author = VALUES(author),
        url = VALUES(url),
        folder = VALUES(folder),
        installed_date = NOW()
");

safe_query("
    INSERT IGNORE INTO user_role_admin_navi_rights
        (id, roleID, type, modulname)
    VALUES
        ('', 1, 'link', 'messenger')
");
