<?php

$dictionary = array(
	'VPNKI_INTRO' => 'Будь ласка, ознайомтеся з описом сервісу та правилами використання на веб-сайті',
	'VPNKI_VPN_CONTROL' => 'Керування VPN',
	'VPNKI_VPN_CONTROL_DESC' => 'Встановлення VPN-з’єднання за заданими <a href="?tab=settings">налаштуваннями</a>.',
	'VPNKI_CONNECT' => 'Підключитися',
	'VPNKI_DISCONNECT' => 'Відключитися',
	'VPNKI_QUICK_HELP' => 'Швидка допомога',
	'VPNKI_QUICK_HELP_DESC' => 'Організація швидкого доступу до системи.',
	'VPNKI_QUICK_HELP_NOTICE' => 'Будь ласка, зверніть увагу, що публікація доступу до системи може зайняти кілька хвилин.',
	'VPNKI_SYSTEM_URL' => 'URL системи:',
	'VPNKI_SYSTEM_SSH' => 'SSH системи:',
	'VPNKI_TOKEN' => 'Токен:',
	'VPNKI_INTERNAL_PORT' => 'Внутрішній порт:',
	'VPNKI_CONNECTION_TYPE' => 'Тип з’єднання:',
	'VPNKI_VPN_SERVER' => 'VPN-сервер:',
	'VPNKI_VPN_TYPE' => 'Тип VPN:',
	'VPNKI_VPN_TYPE_LABEL' => 'Тип VPN',
	'VPNKI_PACKAGE_VERSION' => 'Версія пакета',
	'VPNKI_INSTALL' => 'Встановити',
	'VPNKI_NETWORK_STATUS' => 'Стан мережі',
	'VPNKI_LOG_SYSTEM_TIME' => 'Системний час: %s',
	'VPNKI_MSG_CONNECTING' => 'Підключення...',
	'VPNKI_MSG_PPTP_QUEUED' => 'Команду встановлення PPTP додано до черги, зачекайте близько 5 хвилин.',
	'VPNKI_MSG_OPENVPN_QUEUED' => 'Команду встановлення OpenVPN додано до черги, зачекайте близько 5 хвилин.',
	'VPNKI_ERR_TOKEN_STATUS' => 'Некоректний статус токена: %s - %s',
	'VPNKI_LOG_API_TOKEN_NOT_SET' => 'API-токен не вказано',
	'VPNKI_LOG_TRYING_CONNECT' => 'Спроба підключення з параметрами: %s',
	'VPNKI_LOG_TOKEN_NOT_SET' => 'Токен не вказано',
	'VPNKI_LOG_CONF_RECEIVED' => 'Отримано файл конфігурації: %s',
	'VPNKI_LOG_CANNOT_GET_OPENVPN' => 'Не вдалося отримати дані OpenVPN: %s',
	'VPNKI_LOG_LOGIN_SAVED' => 'Логін збережено в %s',
	'VPNKI_LOG_CONF_UPDATED' => 'Файл конфігурації оновлено: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
