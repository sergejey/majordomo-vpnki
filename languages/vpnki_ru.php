<?php

$dictionary = array(
	'VPNKI_INTRO' => 'Пожалуйста, ознакомьтесь с описанием сервиса и правилами использования на веб-сайте',
	'VPNKI_VPN_CONTROL' => 'Управление VPN',
	'VPNKI_VPN_CONTROL_DESC' => 'Установка VPN-соединения по заданным <a href="?tab=settings">настройкам</a>.',
	'VPNKI_CONNECT' => 'Подключиться',
	'VPNKI_DISCONNECT' => 'Отключиться',
	'VPNKI_QUICK_HELP' => 'Быстрая помощь',
	'VPNKI_QUICK_HELP_DESC' => 'Организация быстрого доступа к системе.',
	'VPNKI_QUICK_HELP_NOTICE' => 'Пожалуйста, имейте в виду, что публикация доступа к системе может занять несколько минут.',
	'VPNKI_SYSTEM_URL' => 'URL системы:',
	'VPNKI_SYSTEM_SSH' => 'SSH системы:',
	'VPNKI_TOKEN' => 'Токен:',
	'VPNKI_INTERNAL_PORT' => 'Внутренний порт:',
	'VPNKI_CONNECTION_TYPE' => 'Тип соединения:',
	'VPNKI_VPN_SERVER' => 'VPN-сервер:',
	'VPNKI_VPN_TYPE' => 'Тип VPN:',
	'VPNKI_VPN_TYPE_LABEL' => 'Тип VPN',
	'VPNKI_PACKAGE_VERSION' => 'Версия пакета',
	'VPNKI_INSTALL' => 'Установить',
	'VPNKI_NETWORK_STATUS' => 'Состояние сети',
	'VPNKI_LOG_SYSTEM_TIME' => 'Системное время: %s',
	'VPNKI_MSG_CONNECTING' => 'Подключение...',
	'VPNKI_MSG_PPTP_QUEUED' => 'Команда установки PPTP добавлена в очередь, подождите около 5 минут.',
	'VPNKI_MSG_OPENVPN_QUEUED' => 'Команда установки OpenVPN добавлена в очередь, подождите около 5 минут.',
	'VPNKI_ERR_TOKEN_STATUS' => 'Некорректный статус токена: %s - %s',
	'VPNKI_LOG_API_TOKEN_NOT_SET' => 'API-токен не задан',
	'VPNKI_LOG_TRYING_CONNECT' => 'Попытка подключения с параметрами: %s',
	'VPNKI_LOG_TOKEN_NOT_SET' => 'Токен не задан',
	'VPNKI_LOG_CONF_RECEIVED' => 'Получен файл конфигурации: %s',
	'VPNKI_LOG_CANNOT_GET_OPENVPN' => 'Не удалось получить данные OpenVPN: %s',
	'VPNKI_LOG_LOGIN_SAVED' => 'Логин сохранён в %s',
	'VPNKI_LOG_CONF_UPDATED' => 'Файл конфигурации обновлён: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
