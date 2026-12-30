<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$autoload['packages'] = array();

$autoload['libraries'] = array('session', 'Layout','database','security','form_validation','pagination','upload','encryption');

$autoload['drivers'] = array('cache');

$autoload['helper'] = array('url', 'form', 'language', 'common','permission','site','database_connection','database','pagination', 'auth','image','mgv_product','mgv_ecommerce','mgv_taxonomy','mgv_permalink','mgv_page','mgv_settings','mgv_contact_form');

$autoload['config'] = array();

$autoload['language'] = array();

$autoload['model'] = array('slug_model','setting_model');
