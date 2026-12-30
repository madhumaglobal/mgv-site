<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'compatibility/functions.php';
require_once APPPATH.'compatibility/Database.php';

class CI_Controller
{
	private static $instance;
	public $load;
	public $benchmark;
	public $hooks;
	public $config;
	public $log;
	public $utf8;
	public $uri;
	public $router;
	public $output;
	public $security;
	public $input;
	public $lang;
	public $db;
	public $session;

	public function __construct()
	{
		$existing = self::$instance;
		if ($existing instanceof self && $existing !== $this)
		{
			foreach (get_object_vars($existing) as $key => $value)
			{
				$this->$key = $value;
			}
			self::$instance =& $this;
			if (isset($this->load) && is_object($this->load))
			{
				$this->load->initialize($this);
			}
			return;
		}

		self::$instance =& $this;
		$this->config = new CI_Config();
		$this->uri = new CI_URI();
		$this->input = new CI_Input();
		$this->output = new CI_Output();
		$this->lang = new MY_Lang();
		$this->router = new CI_Router();
		$this->load = new CI_Loader();
		$this->load->initialize($this);
	}

	public static function &get_instance()
	{
		return self::$instance;
	}

	public function __get($key)
	{
		return isset($this->$key) ? $this->$key : NULL;
	}
}

class MX_Controller extends CI_Controller {}

class CI_Model
{
	public function __construct() {}

	public function __get($key)
	{
		$CI =& get_instance();
		return $CI->$key;
	}
}

class CI_Config
{
	public $config = array();
	public $is_loaded = array();

	public function __construct()
	{
		if (is_file(APPPATH.'config/config.php'))
		{
			require APPPATH.'config/config.php';
			$this->config = $config;
		}
	}

	public function item($item, $index = '')
	{
		if ($index === '' OR $index === NULL)
		{
			return isset($this->config[$item]) ? $this->config[$item] : NULL;
		}
		return isset($this->config[$index][$item]) ? $this->config[$index][$item] : NULL;
	}

	public function set_item($item, $value)
	{
		$this->config[$item] = $value;
	}

	public function slash_item($item)
	{
		$value = $this->item($item);
		if ( ! $value)
		{
			return $value;
		}
		return rtrim($value, '/').'/';
	}

	public function load($file = '', $use_sections = FALSE, $fail_gracefully = FALSE)
	{
		$file = ($file === '') ? 'config' : str_replace('.php', '', $file);
		$path = APPPATH.'config/'.$file.'.php';
		if ( ! is_file($path))
		{
			return $fail_gracefully ? FALSE : show_error('The configuration file '.$file.'.php does not exist.');
		}
		require $path;
		if ( ! isset($config) OR ! is_array($config))
		{
			return FALSE;
		}
		if ($use_sections)
		{
			$this->config[$file] = isset($this->config[$file]) ? array_merge($this->config[$file], $config) : $config;
		}
		else
		{
			$this->config = array_merge($this->config, $config);
		}
		$this->is_loaded[] = $file;
		return TRUE;
	}

	public function site_url($uri = '', $protocol = NULL)
	{
		if (is_array($uri))
		{
			$uri = implode('/', $uri);
		}
		if (function_exists('get_instance'))
		{
			$CI =& get_instance();
			if (isset($CI->lang) && method_exists($CI->lang, 'localized'))
			{
				$uri = $CI->lang->localized($uri);
			}
		}
		$base = $this->slash_item('base_url');
		$index = $this->item('index_page');
		$url = $base.($index !== '' ? $index.'/' : '').ltrim((string) $uri, '/');
		if (is_file(APPPATH.'helpers/mgv_urls.php'))
		{
			require_once APPPATH.'helpers/mgv_urls.php';
			$url = mgv_publicize_url($url);
		}
		return $url;
	}

	public function base_url($uri = '', $protocol = NULL)
	{
		$base = $this->slash_item('base_url');
		if ($uri === '' OR $uri === NULL)
		{
			return $base;
		}
		$url = $base.ltrim(is_array($uri) ? implode('/', $uri) : $uri, '/');
		if (is_file(APPPATH.'helpers/mgv_urls.php'))
		{
			require_once APPPATH.'helpers/mgv_urls.php';
			$url = mgv_publicize_url($url);
		}
		return $url;
	}

	public function i18n_url($uri = '', $language = '')
	{
		return $this->site_url($uri);
	}
}

class CI_URI
{
	public $uri_string = '';
	public $segments = array();
	public $rsegments = array();

	public function __construct()
	{
		$this->set_uri();
	}

	public function set_uri()
	{
		$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
		$path = parse_url($uri, PHP_URL_PATH);
		if ($path === NULL OR $path === FALSE)
		{
			$path = '/';
		}
		$script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '/index.php';
		$base = str_replace('\\', '/', dirname($script));
		if ($base !== '/' AND $base !== '.' AND strpos($path, $base) === 0)
		{
			$path = substr($path, strlen($base));
		}
		if (strpos($path, '/index.php') === 0)
		{
			$path = substr($path, strlen('/index.php'));
		}
		$this->uri_string = trim(remove_invisible_characters((string) $path), '/');
		$this->segments = array();
		if ($this->uri_string !== '')
		{
			foreach (explode('/', $this->uri_string) as $val)
			{
				if ($val !== '')
				{
					$this->segments[] = $val;
				}
			}
		}
		array_unshift($this->segments, NULL);
		unset($this->segments[0]);
	}

	public function segment($n, $no_result = NULL)
	{
		return isset($this->segments[$n]) ? $this->segments[$n] : $no_result;
	}

	public function rsegment($n, $no_result = NULL)
	{
		return isset($this->rsegments[$n]) ? $this->rsegments[$n] : $no_result;
	}

	public function uri_string()
	{
		return $this->uri_string;
	}

	public function ruri_string()
	{
		return implode('/', $this->rsegments);
	}

	public function total_segments()
	{
		return count($this->segments);
	}
}

class CI_Input
{
	public function post($index = NULL, $xss_clean = NULL)
	{
		return $this->_fetch_from_array($_POST, $index);
	}

	public function get($index = NULL, $xss_clean = NULL)
	{
		return $this->_fetch_from_array($_GET, $index);
	}

	public function get_post($index = '', $xss_clean = NULL)
	{
		return isset($_POST[$index]) ? $this->post($index) : $this->get($index);
	}

	public function cookie($index = NULL, $xss_clean = NULL)
	{
		return $this->_fetch_from_array($_COOKIE, $index);
	}

	public function server($index = '', $xss_clean = NULL)
	{
		return $this->_fetch_from_array($_SERVER, $index);
	}

	public function method($upper = FALSE)
	{
		$method = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
		return $upper ? strtoupper($method) : strtolower($method);
	}

	public function ip_address()
	{
		return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
	}

	public function is_ajax_request()
	{
		return ( ! empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
	}

	protected function _fetch_from_array(&$array, $index = NULL)
	{
		if ($index === NULL)
		{
			return $array;
		}
		if (is_array($index))
		{
			$out = array();
			foreach ($index as $key)
			{
				$out[$key] = $this->_fetch_from_array($array, $key);
			}
			return $out;
		}
		return isset($array[$index]) ? $array[$index] : NULL;
	}
}

class CI_Output
{
	protected $output = '';
	protected $cache_expiration = 0;

	public function get_output()
	{
		return $this->output;
	}

	public function set_output($output)
	{
		$this->output = $output;
		return $this;
	}

	public function append_output($output)
	{
		$this->output .= $output;
		return $this;
	}

	public function cache($time)
	{
		$this->cache_expiration = (int) $time;
		return $this;
	}

	public function display_cache()
	{
		if ( ! $this->is_cacheable_request())
		{
			return FALSE;
		}

		if ( ! $this->page_cache_enabled())
		{
			$this->delete_cache();
			return FALSE;
		}

		$file = $this->page_cache_file();
		if ( ! is_file($file))
		{
			return FALSE;
		}

		$contents = @file_get_contents($file);
		if ($contents === FALSE)
		{
			return FALSE;
		}

		$newline = strpos($contents, "\n");
		if ($newline === FALSE)
		{
			@unlink($file);
			return FALSE;
		}

		$expire = (int) substr($contents, 0, $newline);
		if ($expire < time())
		{
			@unlink($file);
			return FALSE;
		}

		echo substr($contents, $newline + 1);
		return TRUE;
	}

	public function delete_cache($uri = '')
	{
		$file = $this->page_cache_file($uri);
		if (is_file($file))
		{
			return @unlink($file);
		}

		return TRUE;
	}

	public function clear_all_cache()
	{
		$cleared = $this->clear_cache_directory($this->page_cache_path(), array('index.html', '.htaccess'));

		$writable = defined('WRITEPATH') ? rtrim(WRITEPATH, '/\\').DIRECTORY_SEPARATOR.'cache'.DIRECTORY_SEPARATOR : dirname(APPPATH).DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'cache'.DIRECTORY_SEPARATOR;
		$cleared = $this->clear_cache_directory($writable, array('.gitkeep', 'index.html', '.htaccess')) && $cleared;

		if (function_exists('cache'))
		{
			try
			{
				cache()->clean();
			}
			catch (Throwable $e)
			{
				$cleared = FALSE;
			}
		}

		return $cleared;
	}

	public function _display($output = '')
	{
		if ($output === '')
		{
			$output = $this->output;
		}

		$this->write_page_cache($output);
		echo $output;
	}

	protected function is_cacheable_request()
	{
		$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
		return $method === 'GET';
	}

	protected function page_cache_enabled()
	{
		if ( ! function_exists('get_instance'))
		{
			return FALSE;
		}

		$CI =& get_instance();
		if (empty($CI->db))
		{
			$CI->load->database();
		}

		$row = $CI->db->where('setting_key', 'ALLOW_WEBSITE_PAGE_CACHE')->get('settings')->row();
		return ( ! empty($row->setting_value) && $row->setting_value === 'YES');
	}

	protected function page_cache_path()
	{
		$path = APPPATH.'cache'.DIRECTORY_SEPARATOR;
		if ( ! is_dir($path))
		{
			@mkdir($path, 0755, TRUE);
		}

		return $path;
	}

	protected function page_cache_uri($uri = '')
	{
		if ($uri === '' || $uri === NULL)
		{
			if ( ! empty($_SERVER['MGV_PUBLIC_URI']))
			{
				return $_SERVER['MGV_PUBLIC_URI'];
			}

			if (function_exists('mgv_request_parts'))
			{
				list($path, $query) = mgv_request_parts();
			}
			else
			{
				$path = isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '/';
				$query = isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '';
			}

			$path = ($path === NULL || $path === FALSE || $path === '') ? '/' : $path;
			return $path.(($query !== NULL && $query !== FALSE && $query !== '') ? '?'.$query : '');
		}

		$path = parse_url($uri, PHP_URL_PATH);
		$query = parse_url($uri, PHP_URL_QUERY);
		if ($path === NULL || $path === FALSE || $path === '')
		{
			$path = $uri;
			$query = '';
		}

		$path = '/'.trim($path, '/');
		if ($path !== '/')
		{
			$path = rtrim($path, '/');
		}

		return $path.(($query !== NULL && $query !== FALSE && $query !== '') ? '?'.$query : '');
	}

	protected function page_cache_file($uri = '')
	{
		return $this->page_cache_path().md5($this->page_cache_uri($uri)).'.cache';
	}

	protected function write_page_cache($output)
	{
		if ($this->cache_expiration < 1 || $output === '' || ! $this->is_cacheable_request())
		{
			return;
		}

		$expire = time() + ($this->cache_expiration * 60);
		@file_put_contents($this->page_cache_file(), $expire."\n".$output, LOCK_EX);
	}

	protected function clear_cache_directory($dir, $keep = array())
	{
		if ( ! is_dir($dir))
		{
			return TRUE;
		}

		$ok = TRUE;
		$items = @scandir($dir);
		if ($items === FALSE)
		{
			return FALSE;
		}

		foreach ($items as $item)
		{
			if ($item === '.' || $item === '..' || in_array($item, $keep, TRUE))
			{
				continue;
			}

			$path = $dir.$item;
			if (is_dir($path))
			{
				$ok = $this->clear_cache_directory($path.DIRECTORY_SEPARATOR, $keep) && $ok;
				@rmdir($path);
				continue;
			}

			if ( ! @unlink($path))
			{
				$ok = FALSE;
			}
		}

		return $ok;
	}
}

class MY_Lang
{
	public $language = array();
	public $is_loaded = array();

	public function lang()
	{
		$CI =& get_instance();
		$CI->load->database();
		$language_code = 'inter';
		if ( ! empty($CI->uri->segment(1)))
		{
			$check = $CI->db->get_where('site_languages', array('language_code' => $CI->uri->segment(1)))->row();
			if ( ! empty($check->language_code))
			{
				$language_code = $check->language_code;
			}
		}
		return $language_code;
	}

	public function localized($uri)
	{
		if (empty($uri))
		{
			return $uri;
		}
		$uri = ltrim((string) $uri, '/');
		$first = explode('/', $uri, 2);
		$prefix = isset($first[0]) ? $first[0] : '';
		if ($prefix === 'inter' OR preg_match('/^[a-z]{2}(-[a-z]{2})?$/', $prefix))
		{
			return $uri;
		}
		if (preg_match('/(.+)\.[a-zA-Z0-9]{2,4}$/', $uri))
		{
			return $uri;
		}
		return $this->lang().'/'.$uri;
	}

	public function line($line, $log_errors = TRUE)
	{
		return isset($this->language[$line]) ? $this->language[$line] : $line;
	}

	public function load($file, $idiom = '', $return = FALSE, $add_suffix = TRUE, $alt_path = '')
	{
		$idiom = $idiom !== '' ? $idiom : 'english';
		$file = str_replace('.php', '', $file);
		if ($add_suffix && substr($file, -5) !== '_lang')
		{
			$file .= '_lang';
		}
		$paths = array(
			APPPATH.'language/'.$idiom.'/'.$file.'.php',
			BASEPATH.'language/'.$idiom.'/'.$file.'.php',
		);
		foreach ($paths as $path)
		{
			if (is_file($path))
			{
				include $path;
				if (isset($lang) && is_array($lang))
				{
					$this->language = array_merge($this->language, $lang);
				}
				$this->is_loaded[] = $file;
				return TRUE;
			}
		}
		return FALSE;
	}
}

class CI_Session
{
	public $sess_expiration = 7200;
	public $sess_expire_on_close = FALSE;

	public function __construct()
	{
		if (class_exists('\Config\Services'))
		{
			\Config\Services::session();
		}
		elseif (session_status() !== PHP_SESSION_ACTIVE)
		{
			$config_name = config_item('sess_cookie_name') ?: 'ci_session';
			$save = config_item('sess_save_path') ?: sys_get_temp_dir();
			if (is_dir($save) && is_writable($save))
			{
				session_save_path($save);
			}
			session_name($config_name);
			session_start();
		}
		$this->sess_expiration = (int) (config_item('sess_expiration') ?: 7200);
		$this->_flashdata_sweep();
	}

	public function userdata($key = NULL)
	{
		if ($key === NULL)
		{
			return $_SESSION;
		}
		return isset($_SESSION[$key]) ? $_SESSION[$key] : NULL;
	}

	public function user_data($key = NULL)
	{
		return $this->userdata($key);
	}

	public function set_userdata($data, $value = NULL)
	{
		if (is_array($data))
		{
			foreach ($data as $key => $val)
			{
				$_SESSION[$key] = $val;
			}
			return;
		}
		$_SESSION[$data] = $value;
	}

	public function unset_userdata($key)
	{
		if (is_array($key))
		{
			foreach ($key as $item)
			{
				unset($_SESSION[$item]);
			}
			return;
		}
		unset($_SESSION[$key]);
	}

	public function set_flashdata($key, $value = NULL)
	{
		if ( ! is_array($key))
		{
			$key = array($key => $value);
		}
		foreach ($key as $k => $v)
		{
			$_SESSION[$k] = $v;
			$_SESSION['__ci_vars'][$k] = 'new';
		}
	}

	public function flashdata($key = NULL)
	{
		if ($key === NULL)
		{
			$out = array();
			if ( ! empty($_SESSION['__ci_vars']))
			{
				foreach ($_SESSION['__ci_vars'] as $k => $v)
				{
					$out[$k] = isset($_SESSION[$k]) ? $_SESSION[$k] : NULL;
				}
			}
			return $out;
		}
		return isset($_SESSION['__ci_vars'][$key]) ? (isset($_SESSION[$key]) ? $_SESSION[$key] : NULL) : NULL;
	}

	public function sess_destroy()
	{
		$_SESSION = array();
		if (session_status() === PHP_SESSION_ACTIVE)
		{
			session_destroy();
		}
	}

	protected function _flashdata_sweep()
	{
		if (empty($_SESSION['__ci_vars']) OR ! is_array($_SESSION['__ci_vars']))
		{
			return;
		}
		foreach ($_SESSION['__ci_vars'] as $key => $state)
		{
			if ($state === 'old')
			{
				unset($_SESSION[$key], $_SESSION['__ci_vars'][$key]);
			}
			else
			{
				$_SESSION['__ci_vars'][$key] = 'old';
			}
		}
	}
}

class CI_Cache
{
	public function get($id)
	{
		return FALSE;
	}

	public function save($id, $data, $ttl = 60, $raw = FALSE)
	{
		return TRUE;
	}

	public function delete($id)
	{
		return TRUE;
	}

	public function clean()
	{
		return TRUE;
	}
}

class CI_Router
{
	public $routes = array();
	public $class = '';
	public $method = 'index';
	public $directory = '';
	public $module = '';
	public $default_controller = '';
	public $translate_uri_dashes = FALSE;
	protected $params = array();

	public function set_class($class)
	{
		$this->class = str_replace(array('/', '.'), '', $class);
	}

	public function set_method($method)
	{
		$this->method = $method;
	}

	public function fetch_class()
	{
		return $this->class;
	}

	public function fetch_method()
	{
		return $this->method;
	}

	public function fetch_module()
	{
		return $this->module;
	}

	public function params()
	{
		return $this->params;
	}
}

class CI_Loader
{
	protected $CI;
	protected $_ci_models = array();
	protected $_ci_helpers = array();
	protected $_ci_libraries = array();
	protected $_ci_cached_vars = array();

	public function initialize($CI)
	{
		$this->CI = $CI;
	}

	public function __get($key)
	{
		return isset($this->CI->$key) ? $this->CI->$key : NULL;
	}

	public function __isset($key)
	{
		return isset($this->CI->$key);
	}

	public function initialize_autoload()
	{
		if ( ! is_file(APPPATH.'config/autoload.php'))
		{
			return;
		}
		require APPPATH.'config/autoload.php';
		if ( ! empty($autoload['config']))
		{
			foreach ($autoload['config'] as $file)
			{
				$this->CI->config->load($file);
			}
		}
		if ( ! empty($autoload['helper']))
		{
			$this->helper($autoload['helper']);
		}
		if ( ! empty($autoload['libraries']))
		{
			$this->library($autoload['libraries']);
		}
		if ( ! empty($autoload['drivers']))
		{
			foreach ($autoload['drivers'] as $driver)
			{
				$this->driver($driver);
			}
		}
		if ( ! empty($autoload['model']))
		{
			$this->model($autoload['model']);
		}
	}

	public function database()
	{
		if (isset($this->CI->db) && $this->CI->db instanceof MgvCi3Database)
		{
			return $this->CI->db;
		}
		$this->CI->db = MgvCi3Database::connect();
		return $this->CI->db;
	}

	public function library($library, $params = NULL, $object_name = NULL)
	{
		if (is_array($library))
		{
			foreach ($library as $key => $value)
			{
				if (is_int($key))
				{
					$this->library($value);
				}
				else
				{
					$this->library($key, NULL, $value);
				}
			}
			return $this;
		}

		$library = strtolower((string) $library);
		$object_name = $object_name ?: $library;
		if (isset($this->CI->$object_name))
		{
			return $this;
		}

		if ($library === 'database')
		{
			$this->database();
			return $this;
		}
		if ($library === 'session')
		{
			$this->CI->session = new CI_Session();
			return $this;
		}

		$map = array(
			'form_validation' => array('Form_validation.php', 'CI_Form_validation'),
			'pagination' => array('Pagination.php', 'CI_Pagination'),
			'security' => array('Security.php', 'CI_Security'),
			'upload' => array('Upload.php', 'CI_Upload'),
			'encryption' => array('Encryption.php', 'CI_Encryption'),
			'email' => array('Email.php', 'CI_Email'),
			'image_lib' => array('Image_lib.php', 'CI_Image_lib'),
			'zip' => array('Zip.php', 'CI_Zip'),
			'user_agent' => array('User_agent.php', 'CI_User_agent'),
		);

		if (isset($map[$library]))
		{
			$this->helper('url');
			$path = BASEPATH.'libraries/'.$map[$library][0];
			require_once $path;
			$class = $map[$library][1];
			if ($library === 'encryption' && is_file(APPPATH.'libraries/MY_Encryption.php'))
			{
				require_once APPPATH.'libraries/MY_Encryption.php';
				$class = 'MY_Encryption';
			}
			$this->CI->$object_name = $params === NULL ? new $class() : new $class($params);
			return $this;
		}

		$filename = ucfirst($library).'.php';
		$paths = array(
			APPPATH.'libraries/'.$filename,
			APPPATH.'libraries/'.ucfirst($library).'.php',
		);
		if ($this->CI->router && $this->CI->router->module)
		{
			array_unshift($paths, APPPATH.'modules/'.$this->CI->router->module.'/libraries/'.$filename);
		}
		foreach ($paths as $path)
		{
			if (is_file($path))
			{
				require_once $path;
				$class = ucfirst($library);
				if ( ! class_exists($class, FALSE) && class_exists('CI_'.$class, FALSE))
				{
					$class = 'CI_'.$class;
				}
				$this->CI->$object_name = $params === NULL ? new $class() : new $class($params);
				return $this;
			}
		}

		show_error('Unable to load the requested class: '.$library);
	}

	public function language($files, $lang = '')
	{
		foreach ((array) $files as $file)
		{
			$this->CI->lang->load($file, $lang);
		}
		return $this;
	}

	public function config($file, $use_sections = FALSE, $fail_gracefully = FALSE)
	{
		$this->CI->config->load($file, $use_sections, $fail_gracefully);
		return $this;
	}

	public function driver($library, $params = NULL, $object_name = NULL)
	{
		$object_name = $object_name ?: $library;
		if ($library === 'cache')
		{
			$this->CI->$object_name = new CI_Cache();
			return $this;
		}
		return $this->library($library, $params, $object_name);
	}

	public function model($model, $name = '', $db_conn = FALSE)
	{
		if (is_array($model))
		{
			foreach ($model as $item)
			{
				$this->model($item);
			}
			return $this;
		}

		$model = str_replace('.php', '', (string) $model);
		$path = '';
		$class = '';
		if (strpos($model, '/') !== FALSE)
		{
			list($module, $class) = explode('/', $model, 2);
			$path = APPPATH.'modules/'.$module.'/models/'.ucfirst($class).'.php';
			if ( ! is_file($path))
			{
				$path = APPPATH.'modules/'.$module.'/models/'.$class.'.php';
			}
		}
		else
		{
			$class = $model;
			$path = APPPATH.'models/'.ucfirst($class).'.php';
			if ( ! is_file($path))
			{
				$path = APPPATH.'models/'.$class.'.php';
			}
			if ( ! is_file($path) && $this->CI->router && $this->CI->router->module)
			{
				$path = APPPATH.'modules/'.$this->CI->router->module.'/models/'.ucfirst($class).'.php';
			}
		}

		$name = $name !== '' ? $name : strtolower(basename($class));
		if (isset($this->CI->$name))
		{
			return $this;
		}
		if ( ! is_file($path))
		{
			show_error('Unable to locate the model you have specified: '.$model);
		}
		$this->database();
		if ( ! class_exists('CI_Model', FALSE))
		{
			require_once APPPATH.'compatibility/Kernel.php';
		}
		require_once $path;
		$class_name = ucfirst($class);
		if ( ! class_exists($class_name, FALSE) && class_exists($class, FALSE))
		{
			$class_name = $class;
		}
		$this->CI->$name = new $class_name();
		return $this;
	}

	public function helper($helpers = array())
	{
		foreach ((array) $helpers as $helper)
		{
			$helper = str_replace('.php', '', strtolower($helper));
			if (isset($this->_ci_helpers[$helper]))
			{
				continue;
			}
			$paths = array(
				APPPATH.'helpers/'.$helper.'_helper.php',
				BASEPATH.'helpers/'.$helper.'_helper.php',
			);
			foreach ($paths as $path)
			{
				if (is_file($path))
				{
					require_once $path;
					break;
				}
			}
			$ext = APPPATH.'helpers/MY_'.$helper.'_helper.php';
			if (is_file($ext))
			{
				require_once $ext;
			}
			$this->_ci_helpers[$helper] = TRUE;
		}
		return $this;
	}

	public function view($view, $vars = array(), $return = FALSE)
	{
		$view = str_replace('.php', '', (string) $view);
		$path = APPPATH.'themes/'.$view.'.php';
		if ( ! is_file($path))
		{
			$path = APPPATH.'views/'.$view.'.php';
		}
		if ( ! is_file($path))
		{
			show_error('Unable to load the requested file: '.$view.'.php');
		}
		if ( ! is_array($vars))
		{
			$vars = array();
		}
		$vars = array_merge($this->_ci_cached_vars, $vars);
		$this->_ci_cached_vars = $vars;
		extract($vars);
		ob_start();
		include $path;
		$buffer = ob_get_clean();
		if ($return === TRUE)
		{
			return $buffer;
		}
		echo $buffer;
		return NULL;
	}

	public function vars($vars = array(), $val = '')
	{
		if (is_array($vars))
		{
			$this->_ci_cached_vars = array_merge($this->_ci_cached_vars, $vars);
		}
		else
		{
			$this->_ci_cached_vars[$vars] = $val;
		}
	}
}

class MgvCi3Kernel
{
	public static function dispatch()
	{
		$CI = new CI_Controller();
		$CI->uri->set_uri();
		$CI->lang = new MY_Lang();

		self::runHooks('pre_system');
		self::rewriteRequest();
		$CI->uri->set_uri();

		$CI->load->initialize_autoload();

		if ($CI->output->display_cache())
		{
			return;
		}

		self::runHooks('pre_controller');

		$route = self::matchRoute($CI);
		$CI->router->module = $route['module'];
		$CI->router->set_class($route['class']);
		$CI->router->set_method($route['method']);
		$CI->uri->rsegments = $route['segments'];

		$controller = self::loadController($route);
		self::runHooks('post_controller_constructor');

		ob_start();
		self::invoke($controller, $route['method'], $route['params']);
		$buffer = ob_get_clean();
		$existing = $CI->output->get_output();
		$CI->output->set_output($existing.$buffer);

		self::runHooks('post_controller');
		$CI->output->_display();
		self::runHooks('post_system');
	}

	protected static function rewriteRequest()
	{
		require_once APPPATH.'helpers/mgv_urls.php';
		require_once APPPATH.'helpers/mgv_ecommerce_helper.php';
		if (function_exists('mgv_rewrite_incoming_request'))
		{
			mgv_rewrite_incoming_request();
		}
		if (function_exists('mgv_block_ecommerce_request'))
		{
			mgv_block_ecommerce_request();
		}
	}

	protected static function runHooks($point)
	{
		if ( ! is_file(APPPATH.'config/hooks.php'))
		{
			return;
		}
		$hook = array();
		include APPPATH.'config/hooks.php';
		if (empty($hook[$point]))
		{
			return;
		}
		$items = $hook[$point];
		if (isset($items['function']) OR isset($items['filename']))
		{
			$items = array($items);
		}
		foreach ($items as $item)
		{
			$filepath = APPPATH.(isset($item['filepath']) ? $item['filepath'] : 'hooks').'/'.$item['filename'];
			if ( ! is_file($filepath))
			{
				continue;
			}
			require_once $filepath;
			if ( ! empty($item['class']))
			{
				$obj = new $item['class']();
				$obj->{$item['function']}();
			}
			elseif (function_exists($item['function']))
			{
				$item['function']();
			}
		}
	}

	protected static function matchRoute($CI)
	{
		$route = array();
		include APPPATH.'config/routes.php';
		$uri = $CI->uri->uri_string();
		$default = isset($route['default_controller']) ? $route['default_controller'] : 'web/content/page';
		$matched = $uri === '' ? $default : NULL;

		if ($uri !== '')
		{
			foreach ($route as $key => $val)
			{
				if (in_array($key, array('default_controller', '404_override', 'translate_uri_dashes'), TRUE))
				{
					continue;
				}
				if ( ! is_string($val))
				{
					continue;
				}
				$pattern = str_replace(array(':any', ':num'), array('[^/]+', '[0-9]+'), $key);
				if (@preg_match('#^'.$pattern.'$#', $uri, $matches))
				{
					if (strpos($val, '$') !== FALSE)
					{
						$val = preg_replace('#^'.$pattern.'$#', $val, $uri);
					}
					$matched = $val;
					break;
				}
			}
		}

		if ($matched === NULL)
		{
			$matched = $uri !== '' ? $uri : $default;
		}

		$parts = array_values(array_filter(explode('/', $matched), 'strlen'));
		$module = isset($parts[0]) ? $parts[0] : 'web';
		$class = isset($parts[1]) ? $parts[1] : $module;
		$method = isset($parts[2]) ? $parts[2] : 'index';

		$moduleFile = APPPATH.'modules/'.$module.'/controllers/'.ucfirst($class).'.php';
		if ( ! is_file($moduleFile))
		{
			$appFile = APPPATH.'controllers/'.ucfirst($parts[0]).'.php';
			if (is_file($appFile))
			{
				$module = '';
				$class = $parts[0];
				$method = isset($parts[1]) ? $parts[1] : 'index';
				$params = array_slice($parts, 2);
			}
			else
			{
				show_404($uri);
			}
		}
		else
		{
			$params = array_slice($parts, 3);
		}

		$segments = array($module !== '' ? $module : $class, $class, $method);
		$segments = array_merge($segments, isset($params) ? $params : array());
		array_unshift($segments, NULL);
		unset($segments[0]);

		return array(
			'module' => $module,
			'class' => $class,
			'method' => $method,
			'params' => isset($params) ? $params : array(),
			'segments' => $segments,
		);
	}

	protected static function loadController($route)
	{
		$file = $route['module'] !== ''
			? APPPATH.'modules/'.$route['module'].'/controllers/'.ucfirst($route['class']).'.php'
			: APPPATH.'controllers/'.ucfirst($route['class']).'.php';
		if ( ! is_file($file))
		{
			show_404($route['class']);
		}
		if (is_file(APPPATH.'core/MY_Controller.php'))
		{
			require_once APPPATH.'core/MY_Controller.php';
		}
		require_once $file;
		$class = ucfirst($route['class']);
		if ( ! class_exists($class, FALSE))
		{
			show_404($class);
		}
		return new $class();
	}

	protected static function invoke($controller, $method, $params)
	{
		if ($method === '' OR $method[0] === '_')
		{
			show_404($method);
		}
		if (method_exists($controller, '_remap'))
		{
			$controller->_remap($method, $params);
			return;
		}
		if ( ! method_exists($controller, $method))
		{
			show_404($method);
		}
		$ref = new ReflectionMethod($controller, $method);
		$needed = $ref->getNumberOfParameters();
		$args = array_slice($params, 0, $needed);
		while (count($args) < $ref->getNumberOfRequiredParameters())
		{
			$args[] = NULL;
		}
		$ref->invokeArgs($controller, $args);
	}
}

