<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class MY_Encryption extends CI_Encryption
{

  function encrypt($data, array $params = NULL) {
      $ret = parent::encrypt($data,$params);

      $ret = strtr($ret, array('+' => '.', '=' => '-', '/' => '~'));

      return $ret;
  }

  function decrypt($data, array $params = NULL) {
      $string = strtr($data, array('.' => '+', '-' => '=', '~' => '/'));

      return parent::decrypt($string,$params);
  } 

}  

?>
