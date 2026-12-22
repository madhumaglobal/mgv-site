<?php

use CodeIgniter\FrameworkBoot;
use Config\Paths;

$minPhpVersion = '8.2';
if (version_compare(PHP_VERSION, $minPhpVersion, '<'))
{
	header('HTTP/1.1 503 Service Unavailable.', true, 503);
	echo 'Your PHP version must be '.$minPhpVersion.' or higher to run MGV Site. Current version: '.PHP_VERSION;
	exit(1);
}

$mgv_root = dirname(__FILE__);
require $mgv_root.DIRECTORY_SEPARATOR.'install'.DIRECTORY_SEPARATOR.'Installer.php';
if (MGVInstaller::needsInstall($mgv_root))
{
	MGVInstaller::serve($mgv_root);
	exit;
}
MGVInstaller::markInstalledIfConfigured($mgv_root);

define('FCPATH', $mgv_root.DIRECTORY_SEPARATOR);
if (getcwd().DIRECTORY_SEPARATOR !== FCPATH)
{
	chdir(FCPATH);
}

require FCPATH.'app/Config/Paths.php';
$paths = new Paths();

require FCPATH.'app/FrameworkBoot.php';

exit(FrameworkBoot::bootWeb($paths));
