<?php

$dictionary = array(
	'VPNKI_INTRO' => 'Please read the service description and usage rules on the website',
	'VPNKI_VPN_CONTROL' => 'VPN Control',
	'VPNKI_VPN_CONTROL_DESC' => 'Establish a VPN connection using the specified <a href="?tab=settings">settings</a>.',
	'VPNKI_CONNECT' => 'Connect',
	'VPNKI_DISCONNECT' => 'Disconnect',
	'VPNKI_QUICK_HELP' => 'Quick Help',
	'VPNKI_QUICK_HELP_DESC' => 'Quick access to the system.',
	'VPNKI_QUICK_HELP_NOTICE' => 'Please note that publishing access to the system may take a few minutes.',
	'VPNKI_SYSTEM_URL' => 'System URL:',
	'VPNKI_SYSTEM_SSH' => 'System SSH:',
	'VPNKI_TOKEN' => 'Token:',
	'VPNKI_INTERNAL_PORT' => 'Internal port:',
	'VPNKI_CONNECTION_TYPE' => 'Connection type:',
	'VPNKI_VPN_SERVER' => 'VPN Server:',
	'VPNKI_VPN_TYPE' => 'VPN type:',
	'VPNKI_VPN_TYPE_LABEL' => 'VPN type',
	'VPNKI_PACKAGE_VERSION' => 'Package version',
	'VPNKI_INSTALL' => 'Install',
	'VPNKI_NETWORK_STATUS' => 'Network Status',
	'VPNKI_LOG_SYSTEM_TIME' => 'System time: %s',
	'VPNKI_MSG_CONNECTING' => 'Connecting...',
	'VPNKI_MSG_PPTP_QUEUED' => 'PPTP installation command added to queue, please wait about 5 minutes.',
	'VPNKI_MSG_OPENVPN_QUEUED' => 'OpenVPN installation command added to queue, please wait about 5 minutes.',
	'VPNKI_ERR_TOKEN_STATUS' => 'Incorrect token status: %s - %s',
	'VPNKI_LOG_API_TOKEN_NOT_SET' => 'API Token is not set',
	'VPNKI_LOG_TRYING_CONNECT' => 'Trying to connect with: %s',
	'VPNKI_LOG_TOKEN_NOT_SET' => 'Token is not set',
	'VPNKI_LOG_CONF_RECEIVED' => 'Conf file received: %s',
	'VPNKI_LOG_CANNOT_GET_OPENVPN' => 'Cannot get OpenVPN data: %s',
	'VPNKI_LOG_LOGIN_SAVED' => 'Login saved to: %s',
	'VPNKI_LOG_CONF_UPDATED' => 'Conf file updated: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
