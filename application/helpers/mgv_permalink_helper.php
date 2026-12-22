<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * WordPress-like permalink helpers.
 *
 * Pages use hierarchical paths such as /{parent}/{child}. Posts and other
 * public content follow the selected permalink structure. Generated links
 * use the current host.
 */

function mgv_permalink_defaults()
{
	return array(
		'PERMALINK_STRUCTURE' => 'post_name',
		'PERMALINK_CUSTOM' => '/%postname%/',
		'PERMALINK_CATEGORY_BASE' => 'category',
		'PERMALINK_TAG_BASE' => 'tag',
	);
}

function mgv_permalink_structures()
{
	return array(
		'plain' => 'Plain',
		'day_name' => 'Day and name',
		'month_name' => 'Month and name',
		'numeric' => 'Numeric',
		'post_name' => 'Post name',
		'custom' => 'Custom Structure',
	);
}

function mgv_ensure_permalink_settings()
{
	static $ready = FALSE;
	if ($ready)
	{
		return;
	}

	$CI =& get_instance();
	if (empty($CI->db))
	{
		return;
	}

	$site_id = ! empty($_SESSION['site_id']) ? (int) $_SESSION['site_id'] : 1;
	$defaults = mgv_permalink_defaults();
	$serial = 1;
	foreach ($defaults as $key => $value)
	{
		$exists = $CI->db->where('setting_key', $key)->where('site_id', $site_id)->get('settings')->row();
		if (empty($exists))
		{
			$CI->db->insert('settings', array(
				'setting_group_key' => 'HIDDEN_SETTINGS',
				'setting_key' => $key,
				'global_setting' => 0,
				'setting_title' => strtolower($key),
				'setting_value' => $value,
				'field_type' => 1,
				'setting_option' => '',
				'serial_no' => $serial,
				'site_id' => $site_id,
				'm_sub_domain' => NULL,
				'display_status' => 0,
				'created_by' => 0,
				'updated_by' => 0,
			));
		}
		$serial++;
	}

	$ready = TRUE;
}

function mgv_permalink_setting($key, $refresh = FALSE)
{
	static $cache = array();
	if ($refresh)
	{
		$cache = array();
	}

	mgv_ensure_permalink_settings();
	$key = strtoupper((string) $key);
	if (array_key_exists($key, $cache))
	{
		return $cache[$key];
	}

	$defaults = mgv_permalink_defaults();
	$value = isset($defaults[$key]) ? $defaults[$key] : '';
	$CI =& get_instance();
	if ( ! empty($CI->db))
	{
		$site_id = ! empty($_SESSION['site_id']) ? (int) $_SESSION['site_id'] : 1;
		$row = $CI->db->where('setting_key', $key)->where('site_id', $site_id)->get('settings')->row();
		if ( ! empty($row) && $row->setting_value !== NULL && $row->setting_value !== '')
		{
			$value = $row->setting_value;
		}
	}

	if ($key === 'PERMALINK_STRUCTURE' && ! isset(mgv_permalink_structures()[$value]))
	{
		$value = 'post_name';
	}
	if ($key === 'PERMALINK_CUSTOM')
	{
		$value = mgv_normalize_custom_structure($value);
	}
	if ($key === 'PERMALINK_CATEGORY_BASE' || $key === 'PERMALINK_TAG_BASE')
	{
		$value = mgv_sanitize_permalink_base($value, $key === 'PERMALINK_TAG_BASE' ? 'tag' : 'category');
	}

	$cache[$key] = $value;
	return $value;
}

function mgv_save_permalink_settings($values)
{
	$CI =& get_instance();
	mgv_ensure_permalink_settings();
	$site_id = ! empty($_SESSION['site_id']) ? (int) $_SESSION['site_id'] : 1;
	$defaults = mgv_permalink_defaults();

	$structure = isset($values['permalink_structure']) ? strtolower(trim($values['permalink_structure'])) : 'post_name';
	if ( ! isset(mgv_permalink_structures()[$structure]))
	{
		$structure = 'post_name';
	}

	$custom = isset($values['permalink_custom']) ? $values['permalink_custom'] : $defaults['PERMALINK_CUSTOM'];
	$custom = mgv_normalize_custom_structure($custom);
	if ($structure === 'custom' && strpos($custom, '%postname%') === FALSE && strpos($custom, '%post_id%') === FALSE)
	{
		return array('ok' => FALSE, 'msg' => 'Custom structure must include %postname% or %post_id%.');
	}

	$category_base = mgv_sanitize_permalink_base(isset($values['category_base']) ? $values['category_base'] : '', 'category');
	$tag_base = mgv_sanitize_permalink_base(isset($values['tag_base']) ? $values['tag_base'] : '', 'tag');

	$save = array(
		'PERMALINK_STRUCTURE' => $structure,
		'PERMALINK_CUSTOM' => $custom,
		'PERMALINK_CATEGORY_BASE' => $category_base,
		'PERMALINK_TAG_BASE' => $tag_base,
	);

	foreach ($save as $key => $value)
	{
		$CI->db->where('setting_key', $key)->where('site_id', $site_id)->update('settings', array('setting_value' => $value));
	}

	mgv_permalink_setting('PERMALINK_STRUCTURE', TRUE);
	mgv_update_menu_permalinks();
	return array('ok' => TRUE);
}

function mgv_sanitize_permalink_base($value, $fallback)
{
	$value = strtolower(trim((string) $value));
	$value = trim($value, '/');
	$value = preg_replace('/[^a-z0-9\-_]+/', '-', $value);
	$value = trim($value, '-');
	return $value !== '' ? $value : $fallback;
}

function mgv_normalize_custom_structure($structure)
{
	$structure = trim((string) $structure);
	if ($structure === '')
	{
		$structure = '/%postname%/';
	}
	$structure = '/'.trim($structure, '/').'/';
	$structure = preg_replace('#/+#', '/', $structure);
	return $structure;
}

function mgv_permalink_lang_prefix()
{
	$prefix = '';
	if (function_exists('geturlLanguage') && ! empty($_SESSION['site_id']))
	{
		$lang = geturlLanguage($_SESSION['site_id']);
		if ( ! empty($lang) && $lang !== '/')
		{
			$prefix = '/'.trim($lang, '/');
		}
	}
	return $prefix;
}

function mgv_is_page_content($content)
{
	if (empty($content))
	{
		return FALSE;
	}
	$type = ! empty($content->content_type_key) ? strtoupper($content->content_type_key) : '';
	$format = ! empty($content->content_format) ? strtoupper($content->content_format) : '';
	return ($type === 'PAGES' || ($format === 'PAGE' && empty($content->content_type_slug)));
}

function mgv_content_type_prefix($content)
{
	if ( ! empty($content->content_type_slug))
	{
		return strtolower(trim($content->content_type_slug, '/'));
	}
	if (empty($content->content_type_key))
	{
		return '';
	}

	static $types = NULL;
	if ($types === NULL)
	{
		$types = array();
		$CI =& get_instance();
		if ( ! empty($CI->db))
		{
			$rows = $CI->db->select('content_type_key, content_type_slug')->get('content_types')->result();
			foreach ($rows as $row)
			{
				$types[strtoupper($row->content_type_key)] = ! empty($row->content_type_slug) ? strtolower($row->content_type_slug) : '';
			}
		}
	}

	$key = strtoupper($content->content_type_key);
	return isset($types[$key]) ? $types[$key] : '';
}

function mgv_content_primary_category($content)
{
	if (empty($content->id))
	{
		return 'uncategorized';
	}

	$CI =& get_instance();
	if (empty($CI->db))
	{
		return 'uncategorized';
	}

	$row = $CI->db->select('taxonomy_list.taxonomy_content_slug')
		->from('content_taxonomy')
		->join('taxonomy_list', 'content_taxonomy.taxonomy_list_id = taxonomy_list.id', 'left')
		->where('content_taxonomy.content_id', (int) $content->id)
		->limit(1)
		->get()
		->row();

	if ( ! empty($row->taxonomy_content_slug))
	{
		return strtolower($row->taxonomy_content_slug);
	}
	return 'uncategorized';
}

function mgv_content_date_parts($content)
{
	$stamp = ! empty($content->created_at) ? strtotime($content->created_at) : time();
	if ( ! $stamp)
	{
		$stamp = time();
	}
	return array(
		'year' => date('Y', $stamp),
		'month' => date('m', $stamp),
		'day' => date('d', $stamp),
	);
}

function mgv_apply_permalink_tokens($structure, $content)
{
	$date = mgv_content_date_parts($content);
	$replace = array(
		'%year%' => $date['year'],
		'%monthnum%' => $date['month'],
		'%day%' => $date['day'],
		'%post_id%' => ! empty($content->id) ? $content->id : '0',
		'%postname%' => ! empty($content->slug) ? $content->slug : '',
		'%category%' => mgv_content_primary_category($content),
		'%prefix%' => mgv_content_type_prefix($content),
	);
	$path = strtr($structure, $replace);
	$path = '/'.trim(preg_replace('#/+#', '/', $path), '/');
	return $path === '/' ? '/' : $path;
}

function mgv_post_permalink_path($content, $structure = NULL)
{
	if ($structure === NULL)
	{
		$structure = mgv_permalink_setting('PERMALINK_STRUCTURE');
	}

	$id = ! empty($content->id) ? (int) $content->id : 0;
	$slug = ! empty($content->slug) ? $content->slug : '';
	$date = mgv_content_date_parts($content);

	switch ($structure)
	{
		case 'plain':
			return '/?p='.$id;
		case 'day_name':
			return '/'.$date['year'].'/'.$date['month'].'/'.$date['day'].'/'.$slug;
		case 'month_name':
			return '/'.$date['year'].'/'.$date['month'].'/'.$slug;
		case 'numeric':
			return '/archives/'.$id;
		case 'custom':
			$path = mgv_apply_permalink_tokens(mgv_permalink_setting('PERMALINK_CUSTOM'), $content);
			if (strpos(mgv_permalink_setting('PERMALINK_CUSTOM'), '%postname%') === FALSE && strpos(mgv_permalink_setting('PERMALINK_CUSTOM'), '%post_id%') !== FALSE)
			{
				return $path;
			}
			return $path;
		case 'post_name':
		default:
			return '/'.$slug;
	}
}

function mgv_content_permalink_path($content)
{
	if (empty($content))
	{
		return '/';
	}
	if ( ! empty($content->homepage))
	{
		$prefix = mgv_permalink_lang_prefix();
		return $prefix === '' ? '/' : $prefix.'/';
	}

	$structure = mgv_permalink_setting('PERMALINK_STRUCTURE');
	if (mgv_is_page_content($content))
	{
		if ($structure === 'plain')
		{
			$path = '/?page_id='.(int) $content->id;
		}
		else
		{
			if (function_exists('mgv_ensure_page_parent_schema'))
			{
				mgv_ensure_page_parent_schema();
			}
			$slug_path = function_exists('mgv_page_slug_path') ? mgv_page_slug_path($content) : '';
			if ($slug_path === '')
			{
				$slug_path = ! empty($content->slug) ? $content->slug : '';
			}
			$path = '/'.$slug_path;
		}
	}
	else
	{
		$path = mgv_post_permalink_path($content, $structure);
	}

	$prefix = mgv_permalink_lang_prefix();
	if ($prefix === '')
	{
		return $path;
	}
	if (strpos($path, '?') === 0)
	{
		return $prefix.'/'.$path;
	}
	return $prefix.$path;
}

function mgv_content_permalink($content, $preview = FALSE)
{
	if ( ! function_exists('mgv_absolute_url'))
	{
		require_once APPPATH.'helpers/mgv_urls.php';
	}

	$path = mgv_content_permalink_path($content);
	$query = NULL;
	if (strpos($path, '?') !== FALSE)
	{
		list($path, $query) = explode('?', $path, 2);
	}
	if ($preview)
	{
		$query = ($query ? $query.'&' : '').'preview='.date('YmdHis');
	}
	if ($path === '')
	{
		$path = '/';
	}
	return mgv_absolute_url($path, $query);
}

function mgv_content_permalink_editor($content)
{
	$path = mgv_content_permalink_path($content);
	$uses_slug = (strpos($path, '?') === FALSE && ! empty($content->slug) && substr($path, -strlen($content->slug)) === $content->slug);
	$prefix = $path;
	$suffix = '';
	if ($uses_slug)
	{
		$prefix = substr($path, 0, -strlen($content->slug));
		if ( ! function_exists('mgv_absolute_url'))
		{
			require_once APPPATH.'helpers/mgv_urls.php';
		}
		$origin = rtrim(mgv_absolute_url('/'), '/');
		return array(
			'url' => mgv_content_permalink($content),
			'prefix' => $origin.$prefix,
			'suffix' => $suffix,
			'slug' => $content->slug,
			'uses_slug' => TRUE,
		);
	}

	return array(
		'url' => mgv_content_permalink($content),
		'prefix' => mgv_content_permalink($content),
		'suffix' => '',
		'slug' => ! empty($content->slug) ? $content->slug : '',
		'uses_slug' => FALSE,
	);
}

function mgv_ensure_permalink_label()
{
	static $ready = FALSE;
	if ($ready)
	{
		return;
	}

	$CI =& get_instance();
	if (empty($CI->db) || ! $CI->db->table_exists('lang_translation'))
	{
		return;
	}

	$exists = $CI->db->where('lang_key', 'cms_content_permalink')->get('lang_translation')->row();
	if (empty($exists))
	{
		$CI->db->insert('lang_translation', array(
			'module_key' => 'CMS',
			'lang_key' => 'cms_content_permalink',
			'user_updated' => 0,
			'inter' => 'Permalink',
			'en-in' => 'Permalink',
		));
	}

	$ready = TRUE;
}

function mgv_permalink_editor_label()
{
	mgv_ensure_permalink_label();
	$label = function_exists('lang') ? lang('cms_content_permalink') : '';
	if ($label === '' || $label === FALSE || $label === 'cms_content_permalink')
	{
		return 'Permalink';
	}
	if (function_exists('mgv_readable_lang') && $label === mgv_readable_lang('cms_content_permalink'))
	{
		return 'Permalink';
	}
	return $label;
}

function mgv_taxonomy_permalink($taxonomy, $kind = 'category')
{
	$base = ($kind === 'tag') ? mgv_permalink_setting('PERMALINK_TAG_BASE') : mgv_permalink_setting('PERMALINK_CATEGORY_BASE');
	$slug = '';
	if (is_object($taxonomy) && ! empty($taxonomy->taxonomy_content_slug))
	{
		$slug = $taxonomy->taxonomy_content_slug;
	}
	elseif (is_string($taxonomy))
	{
		$slug = $taxonomy;
	}
	$path = mgv_permalink_lang_prefix().'/'.$base.'/'.$slug;
	if ( ! function_exists('mgv_absolute_url'))
	{
		require_once APPPATH.'helpers/mgv_urls.php';
	}
	return mgv_absolute_url($path);
}

function mgv_menu_permalink_token($content)
{
	if (empty($content) || ! empty($content->homepage))
	{
		return '{$base_url}/{$lang}';
	}
	$path = mgv_content_permalink_path($content);
	if (strpos($path, '?') !== FALSE)
	{
		return '{$base_url}/{$lang}'.$path;
	}
	return '{$base_url}/{$lang}'.$path;
}

function mgv_menu_taxonomy_permalink_token($taxonomy, $kind = 'category')
{
	$base = ($kind === 'tag') ? mgv_permalink_setting('PERMALINK_TAG_BASE') : mgv_permalink_setting('PERMALINK_CATEGORY_BASE');
	$slug = '';
	if (is_object($taxonomy) && ! empty($taxonomy->taxonomy_content_slug))
	{
		$slug = $taxonomy->taxonomy_content_slug;
	}
	elseif (is_string($taxonomy))
	{
		$slug = $taxonomy;
	}
	return '{$base_url}/{$lang}/'.$base.'/'.$slug;
}

function mgv_rewrite_menu_href($href)
{
	$href = trim((string) $href);
	if ($href === '' || strpos($href, 'javascript:') === 0 || $href === '#')
	{
		return $href;
	}

	$parts = parse_url($href);
	$path = isset($parts['path']) ? $parts['path'] : $href;
	$query = isset($parts['query']) ? $parts['query'] : '';
	$path = '/'.trim($path, '/');
	if ($path !== '/')
	{
		$path = rtrim($path, '/');
	}

	$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));
	if (count($segments) === 2 && strtolower($segments[0]) === 'page')
	{
		$content = mgv_find_public_content_by_slug($segments[1]);
		if ( ! empty($content) && mgv_is_page_content($content))
		{
			return mgv_content_permalink($content);
		}
	}

	if (count($segments) === 1)
	{
		$content = mgv_find_public_content_by_slug($segments[0]);
		if ( ! empty($content))
		{
			$permalink = mgv_content_permalink($content);
			if ($query !== '')
			{
				$permalink .= (strpos($permalink, '?') === FALSE ? '?' : '&').$query;
			}
			return $permalink;
		}
	}

	return $href;
}

function mgv_update_menu_permalinks()
{
	$CI =& get_instance();
	if (empty($CI->db) || ! $CI->db->table_exists('menu_items'))
	{
		return;
	}

	$items = $CI->db->get('menu_items')->result();
	foreach ($items as $item)
	{
		if (empty($item->link))
		{
			continue;
		}
		$link = $item->link;
		$normalized = str_replace(array('{$base_url}', '{$lang}'), array('', ''), $link);
		$normalized = '/'.trim(str_replace('//', '/', $normalized), '/');
		$segments = array_values(array_filter(explode('/', trim($normalized, '/')), 'strlen'));
		$slug = '';
		if (count($segments) === 2 && strtolower($segments[0]) === 'page')
		{
			$slug = $segments[1];
		}
		elseif (count($segments) >= 1)
		{
			$slug = $segments[count($segments) - 1];
		}
		if ($slug === '')
		{
			continue;
		}
		$content = NULL;
		if (count($segments) > 1 && function_exists('mgv_find_page_by_slug_path'))
		{
			$content = mgv_find_page_by_slug_path($segments, TRUE);
		}
		if (empty($content))
		{
			$content = mgv_find_public_content_by_slug($slug, TRUE);
		}
		if (empty($content))
		{
			continue;
		}
		$new_link = mgv_menu_permalink_token($content);
		if ($new_link !== $link)
		{
			$CI->db->where('id', $item->id)->update('menu_items', array('link' => $new_link));
		}
	}
}

function mgv_find_public_content_by_slug($slug, $include_unpublished = FALSE)
{
	$CI =& get_instance();
	if (empty($CI->db) || $slug === '')
	{
		return NULL;
	}

	$CI->db->select('qm_content_v.*, content_types.content_type_slug, content_types.content_format');
	$CI->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key', 'left');
	$CI->db->where('qm_content_v.slug', $slug);
	if ( ! empty($_SESSION['site_id']))
	{
		$CI->db->where('qm_content_v.site_id', $_SESSION['site_id']);
	}
	if ( ! $include_unpublished)
	{
		$admin = ( ! empty($_SESSION['user_login']) && ($_SESSION['user_login'] === 'ADMIN' || $_SESSION['user_login'] === 'STAFF'));
		if ( ! $admin || empty($_GET['preview']))
		{
			$CI->db->where('qm_content_v.status', '1');
		}
	}
	return $CI->db->get('qm_content_v')->row();
}

function mgv_find_public_content_by_id($id, $include_unpublished = FALSE)
{
	$CI =& get_instance();
	if (empty($CI->db) || empty($id))
	{
		return NULL;
	}

	$CI->db->select('qm_content_v.*, content_types.content_type_slug, content_types.content_format');
	$CI->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key', 'left');
	$CI->db->where('qm_content_v.id', (int) $id);
	if ( ! empty($_SESSION['site_id']))
	{
		$CI->db->where('qm_content_v.site_id', $_SESSION['site_id']);
	}
	if ( ! $include_unpublished)
	{
		$admin = ( ! empty($_SESSION['user_login']) && ($_SESSION['user_login'] === 'ADMIN' || $_SESSION['user_login'] === 'STAFF'));
		if ( ! $admin || empty($_GET['preview']))
		{
			$CI->db->where('qm_content_v.status', '1');
		}
	}
	return $CI->db->get('qm_content_v')->row();
}

function mgv_public_request_parts()
{
	$raw = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
	$path = parse_url($raw, PHP_URL_PATH);
	$query = parse_url($raw, PHP_URL_QUERY);
	if ( ! empty($_SERVER['MGV_PUBLIC_URI']))
	{
		$public = $_SERVER['MGV_PUBLIC_URI'];
		$path = parse_url($public, PHP_URL_PATH);
		if ($query === NULL)
		{
			$query = parse_url($public, PHP_URL_QUERY);
		}
	}
	if (function_exists('mgv_base_path'))
	{
		$base = mgv_base_path();
		if ($base !== '' && strpos((string) $path, $base) === 0)
		{
			$path = substr($path, strlen($base));
		}
	}
	$path = '/'.trim((string) $path, '/');
	if ($path !== '/')
	{
		$path = rtrim($path, '/');
	}
	return array($path === '' ? '/' : $path, (string) $query);
}

function mgv_strip_public_lang_segments($segments)
{
	if (empty($segments))
	{
		return $segments;
	}
	$first = strtolower($segments[0]);
	if ($first === 'inter' || preg_match('/^[a-z]{2}(?:-[a-z]{2})?$/', $first))
	{
		$CI =& get_instance();
		if ( ! empty($CI->db))
		{
			$lang = $CI->db->like('language_code', $first, 'after')->get('site_languages')->row();
			if ( ! empty($lang) || $first === 'inter')
			{
				array_shift($segments);
			}
		}
	}
	return $segments;
}

function mgv_path_matches_structure($segments, $content, $structure)
{
	$canonical = mgv_post_permalink_path($content, $structure);
	if (strpos($canonical, '?') !== FALSE)
	{
		return FALSE;
	}
	$wanted = array_values(array_filter(explode('/', trim($canonical, '/')), 'strlen'));
	if (count($wanted) !== count($segments))
	{
		return FALSE;
	}
	foreach ($wanted as $i => $part)
	{
		if (strcasecmp($part, $segments[$i]) !== 0)
		{
			return FALSE;
		}
	}
	return TRUE;
}

function mgv_legacy_content_paths($content)
{
	$paths = array();
	$slug = ! empty($content->slug) ? $content->slug : '';
	$prefix = mgv_content_type_prefix($content);
	if ($slug !== '')
	{
		$paths[] = '/'.$slug;
		if ($prefix !== '')
		{
			$paths[] = '/'.$prefix.'/'.$slug;
		}
		if (mgv_is_page_content($content))
		{
			$paths[] = '/page/'.$slug;
			if (function_exists('mgv_page_slug_path'))
			{
				$nested = mgv_page_slug_path($content);
				if ($nested !== '' && $nested !== $slug)
				{
					$paths[] = '/'.$nested;
				}
			}
		}
	}
	if ( ! empty($content->id))
	{
		$paths[] = '/archives/'.$content->id;
		$date = mgv_content_date_parts($content);
		$paths[] = '/'.$date['year'].'/'.$date['month'].'/'.$date['day'].'/'.$slug;
		$paths[] = '/'.$date['year'].'/'.$date['month'].'/'.$slug;
	}
	return array_unique($paths);
}

function mgv_resolve_public_request()
{
	if (function_exists('mgv_ensure_page_parent_schema'))
	{
		mgv_ensure_page_parent_schema();
	}
	list($path, $query) = mgv_public_request_parts();
	$structure = mgv_permalink_setting('PERMALINK_STRUCTURE');
	$preview = ! empty($_GET['preview']);
	$result = array(
		'homepage' => FALSE,
		'content' => NULL,
		'redirect' => '',
		'not_found' => FALSE,
	);

	if ( ! empty($_GET['p']))
	{
		$content = mgv_find_public_content_by_id((int) $_GET['p']);
		if (empty($content))
		{
			$result['not_found'] = TRUE;
			return $result;
		}
		$result['content'] = $content;
		$canonical = mgv_content_permalink($content, $preview);
		if ($structure !== 'plain' || ! mgv_is_page_content($content))
		{
			if (mgv_permalink_setting('PERMALINK_STRUCTURE') !== 'plain')
			{
				$result['redirect'] = $canonical;
			}
		}
		return $result;
	}

	if ( ! empty($_GET['page_id']))
	{
		$content = mgv_find_public_content_by_id((int) $_GET['page_id']);
		if (empty($content))
		{
			$result['not_found'] = TRUE;
			return $result;
		}
		$result['content'] = $content;
		if ($structure !== 'plain')
		{
			$result['redirect'] = mgv_content_permalink($content, $preview);
		}
		return $result;
	}

	if ($path === '/' || $path === '')
	{
		$result['homepage'] = TRUE;
		return $result;
	}

	$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));
	$segments = mgv_strip_public_lang_segments($segments);
	if (empty($segments))
	{
		$result['homepage'] = TRUE;
		return $result;
	}

	$content = NULL;
	$last = $segments[count($segments) - 1];
	if (function_exists('mgv_ensure_page_parent_schema'))
	{
		mgv_ensure_page_parent_schema();
	}

	if (count($segments) === 2 && strtolower($segments[0]) === 'archives' && ctype_digit($segments[1]))
	{
		$content = mgv_find_public_content_by_id((int) $segments[1]);
	}
	elseif (count($segments) === 2 && (strtolower($segments[0]) === mgv_permalink_setting('PERMALINK_CATEGORY_BASE') || strtolower($segments[0]) === mgv_permalink_setting('PERMALINK_TAG_BASE')))
	{
		$result['not_found'] = TRUE;
		return $result;
	}
	else
	{
		if (count($segments) > 1 && function_exists('mgv_find_page_by_slug_path'))
		{
			$content = mgv_find_page_by_slug_path($segments, $preview);
		}
		if (empty($content) && ctype_digit($last) && count($segments) > 1)
		{
			$content = mgv_find_public_content_by_id((int) $last);
		}
		if (empty($content) && ! ctype_digit($last))
		{
			$content = mgv_find_public_content_by_slug($last);
		}
		if (empty($content) && count($segments) === 1)
		{
			$content = mgv_find_public_content_by_slug($segments[0]);
		}
	}

	if (empty($content))
	{
		$result['not_found'] = TRUE;
		return $result;
	}

	if ( ! empty($content->homepage))
	{
		$result['redirect'] = mgv_content_permalink($content, $preview);
		return $result;
	}

	$result['content'] = $content;
	$canonical_path = mgv_content_permalink_path($content);
	$canonical_only = $canonical_path;
	$canonical_query = '';
	if (strpos($canonical_path, '?') !== FALSE)
	{
		list($canonical_only, $canonical_query) = explode('?', $canonical_path, 2);
	}

	$current = $path;
	$accepted = mgv_legacy_content_paths($content);
	$accepted[] = $canonical_only;
	$accepted[] = rtrim($canonical_only, '/');
	$is_accepted = FALSE;
	foreach ($accepted as $accepted_path)
	{
		if (strcasecmp(rtrim($accepted_path, '/'), rtrim($current, '/')) === 0)
		{
			$is_accepted = TRUE;
			break;
		}
	}

	if ( ! mgv_is_page_content($content))
	{
		foreach (array_keys(mgv_permalink_structures()) as $known)
		{
			if ($known === 'plain' || $known === 'custom')
			{
				continue;
			}
			if (mgv_path_matches_structure($segments, $content, $known))
			{
				$is_accepted = TRUE;
				break;
			}
		}
	}

	if ($structure === 'plain')
	{
		if ( ! empty($_GET['p']) || ! empty($_GET['page_id']))
		{
			return $result;
		}
		$result['redirect'] = mgv_content_permalink($content, $preview);
		return $result;
	}

	if (strcasecmp(rtrim($current, '/'), rtrim($canonical_only, '/')) !== 0)
	{
		if ($is_accepted || $structure === 'custom')
		{
			$result['redirect'] = mgv_content_permalink($content, $preview);
			return $result;
		}
		$result['not_found'] = TRUE;
		$result['content'] = NULL;
		return $result;
	}

	if ($canonical_query !== '' && $query !== $canonical_query && empty($_GET['preview']))
	{
		$result['redirect'] = mgv_content_permalink($content, $preview);
	}

	return $result;
}

function mgv_permalink_example_urls()
{
	if ( ! function_exists('mgv_absolute_url'))
	{
		require_once APPPATH.'helpers/mgv_urls.php';
	}

	$sample = new stdClass();
	$sample->id = 123;
	$sample->slug = 'sample-post';
	$sample->created_at = date('Y-m-d H:i:s');
	$sample->content_type_key = 'BLOGS';
	$sample->content_type_slug = 'blog';
	$sample->homepage = 0;
	$sample->content_format = 'BLOG';

	$CI =& get_instance();
	if ( ! empty($CI->db))
	{
		$row = $CI->db->select('qm_content_v.*, content_types.content_type_slug, content_types.content_format')
			->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key', 'left')
			->where('qm_content_v.content_type_key', 'BLOGS')
			->order_by('qm_content_v.id', 'asc')
			->get('qm_content_v')
			->row();
		if ( ! empty($row))
		{
			$sample = $row;
		}
	}

	$origin = rtrim(mgv_absolute_url('/'), '/');
	$examples = array();
	foreach (array_keys(mgv_permalink_structures()) as $structure)
	{
		if ($structure === 'custom')
		{
			$path = mgv_apply_permalink_tokens(mgv_permalink_setting('PERMALINK_CUSTOM'), $sample);
		}
		else
		{
			$path = mgv_post_permalink_path($sample, $structure);
		}
		$examples[$structure] = $origin.$path;
	}
	return $examples;
}
