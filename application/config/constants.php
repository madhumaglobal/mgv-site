<?php
defined('BASEPATH') OR exit('No direct script access allowed');

defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

defined('FILE_READ_MODE')  OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE')   OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE')  OR define('DIR_WRITE_MODE', 0755);

defined('FOPEN_READ')                           OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb');
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE')  OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b');
defined('FOPEN_WRITE_CREATE')                   OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

defined('EXIT_SUCCESS')        OR define('EXIT_SUCCESS', 0);
defined('EXIT_ERROR')          OR define('EXIT_ERROR', 1);
defined('EXIT_CONFIG')         OR define('EXIT_CONFIG', 3);
defined('EXIT_UNKNOWN_FILE')   OR define('EXIT_UNKNOWN_FILE', 4);
defined('EXIT_UNKNOWN_CLASS')  OR define('EXIT_UNKNOWN_CLASS', 5);
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6);
defined('EXIT_USER_INPUT')     OR define('EXIT_USER_INPUT', 7);
defined('EXIT_DATABASE')       OR define('EXIT_DATABASE', 8);
defined('EXIT__AUTO_MIN')      OR define('EXIT__AUTO_MIN', 9);
defined('EXIT__AUTO_MAX')      OR define('EXIT__AUTO_MAX', 125);
defined('UPLOAD_DIR')      OR define('UPLOAD_DIR', 'uploads/');
defined('ADMIN_THEME_PREFIX')      OR define('ADMIN_THEME_PREFIX', 'admin/');
defined('CACHE_TIMING_IN_MINUTES')  OR define('CACHE_TIMING_IN_MINUTES', '10080');
defined('QM_BLANK_DB')  OR define('QM_BLANK_DB', 'qm_quickmax_dev_3');
defined('SYS_NAME')  OR define('SYS_NAME', 'MGV Site');
defined('SYS_VERSION')  OR define('SYS_VERSION', '0.1.0');
defined('MGONE_VENDOR_URL') OR define('MGONE_VENDOR_URL', rtrim((string) (getenv('MGONE_VENDOR_URL') ?: 'https://madhumaglobal.com'), '/'));
defined('MGONE_API_URL') OR define('MGONE_API_URL', rtrim((string) (getenv('MGONE_API_URL') ?: 'https://madhumaglobal.com/api/v1'), '/'));
defined('PRODUCT_NAME') OR define('PRODUCT_NAME', 'MGV Site');
defined('PRODUCT_URL') OR define('PRODUCT_URL', MGONE_VENDOR_URL.'/products/mgv-site');
defined('PRODUCT_VERSION') OR define('PRODUCT_VERSION', '0.1.0');
defined('PRODUCT_REPO') OR define('PRODUCT_REPO', 'madhumaglobal/mgv-site');
defined('PRODUCT_CODE') OR define('PRODUCT_CODE', 'mgv-site');
defined('QM_MANAGER_USERNAME')  OR define('QM_MANAGER_USERNAME', '');
defined('QM_MANAGER_PASSWORD')  OR define('QM_MANAGER_PASSWORD', '');
defined('QM_MANAGER_API_END_POINT')  OR define('QM_MANAGER_API_END_POINT', '');
if (file_exists(APPPATH.'config/qm_constants.php'))
{
	require_once(APPPATH.'config/qm_constants.php');
}
