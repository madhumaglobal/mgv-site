<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$hook['pre_system'][] = array(
    'class' => 'Single_site',
    'function' => 'rewrite_request',
    'filename' => 'Single_site.php',
    'filepath' => 'hooks'
);

$hook['post_controller'][] = array(
    'class' => 'Single_site',
    'function' => 'publish_urls',
    'filename' => 'Single_site.php',
    'filepath' => 'hooks'
);

$hook['pre_controller'][] = array(
    'class' => 'system_limit_class',
    'function' => 'check_system_limit',
    'filename' => 'System_limits.php',
    'filepath' => 'hooks'
);

$hook['pre_controller'][] = array(
    'class' => 'Temp_Password_Check',
    'function' => 'check_temp_password',
    'filename' => 'temp_password.php',
    'filepath' => 'hooks'
);

$hook['post_controller_constructor'] = array(
    'class'     => 'Remember_Me',
    'function'  => 'remember_me_expiration',
    'filename'  => 'remember_me.php',
    'filepath'  => 'hooks'
);

$hook['pre_controller'][] = array(
    'class' => '',
    'function' => 'check_redirect_manager',
    'filename' => 'Redirect_manager.php',
    'filepath' => 'hooks'
);
