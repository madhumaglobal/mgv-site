<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * WordPress-like Pages: parent page, order, and hierarchical lists.
 */

function mgv_ensure_page_parent_schema()
{
	static $ready = FALSE;
	if ($ready)
	{
		return;
	}

	$CI =& get_instance();
	if (empty($CI->db) || ! $CI->db->table_exists('content'))
	{
		return;
	}

	if ( ! $CI->db->field_exists('parent_id', 'content'))
	{
		$CI->db->query('ALTER TABLE `content` ADD `parent_id` INT NOT NULL DEFAULT 0 AFTER `content_order`');
	}

	$view_has_parent = FALSE;
	if ($CI->db->table_exists('qm_content_v'))
	{
		$view_has_parent = (bool) $CI->db->query("SHOW COLUMNS FROM `qm_content_v` LIKE 'parent_id'")->row();
	}
	if ( ! $view_has_parent)
	{
		mgv_recreate_content_view();
	}

	mgv_ensure_page_parent_labels();
	$ready = TRUE;
}

function mgv_recreate_content_view()
{
	$CI =& get_instance();
	if (empty($CI->db) || ! $CI->db->table_exists('content'))
	{
		return;
	}

	$columns = $CI->db->query('SHOW COLUMNS FROM `content`')->result();
	if (empty($columns))
	{
		return;
	}

	$select = array();
	foreach ($columns as $column)
	{
		$field = ! empty($column->Field) ? $column->Field : '';
		if ($field === '')
		{
			continue;
		}
		$select[] = '`content`.`'.$field.'` AS `'.$field.'`';
	}
	$select[] = '`content`.`title_inter` AS `title`';
	$select[] = '`content`.`meta_title_inter` AS `meta_title`';
	$select[] = '`content`.`meta_description_inter` AS `meta_description`';
	$select[] = '`content`.`short_description_inter` AS `short_description`';
	$select[] = '`content`.`description_inter` AS `description`';

	$CI->db->query('DROP VIEW IF EXISTS `qm_content_v`');
	$CI->db->query('CREATE VIEW `qm_content_v` AS SELECT '.implode(', ', $select).' FROM `content`');
}

function mgv_ensure_page_parent_labels()
{
	$CI =& get_instance();
	if (empty($CI->db) || ! $CI->db->table_exists('lang_translation'))
	{
		return;
	}

	$labels = array(
		'cms_content_page_attributes' => 'Page Attributes',
		'cms_content_field_parent_page' => 'Parent',
		'cms_content_field_no_parent' => '(no parent)',
		'cms_content_field_page_order' => 'Order',
	);

	foreach ($labels as $key => $value)
	{
		$exists = $CI->db->where('lang_key', $key)->get('lang_translation')->row();
		if (empty($exists))
		{
			$CI->db->insert('lang_translation', array(
				'module_key' => 'CMS',
				'lang_key' => $key,
				'user_updated' => 0,
				'inter' => $value,
				'en-in' => $value,
			));
		}
	}
}

function mgv_page_label($key, $fallback)
{
	$label = function_exists('lang') ? lang($key) : '';
	if ($label === '' || $label === FALSE || $label === $key)
	{
		return $fallback;
	}
	if (function_exists('mgv_readable_lang') && $label === mgv_readable_lang($key))
	{
		return $fallback;
	}
	return $label;
}

function mgv_is_pages_type($content_type_key)
{
	return strtoupper((string) $content_type_key) === 'PAGES';
}

function mgv_page_parent_id($content)
{
	if (empty($content) || ! isset($content->parent_id))
	{
		return 0;
	}
	return (int) $content->parent_id;
}

function mgv_homepage_page_id($site_id = 0)
{
	$CI =& get_instance();
	if (empty($CI->db))
	{
		return 0;
	}
	mgv_ensure_page_parent_schema();
	if ($site_id < 1)
	{
		$site_id = ! empty($_SESSION['site_id']) ? (int) $_SESSION['site_id'] : 1;
	}
	$row = $CI->db->select('id')->where('content_type_key', 'PAGES')->where('homepage', 1)->where('site_id', $site_id)->get('content')->row();
	return ! empty($row->id) ? (int) $row->id : 0;
}

function mgv_get_page_row($page_id)
{
	$CI =& get_instance();
	if (empty($CI->db) || (int) $page_id < 1)
	{
		return NULL;
	}
	mgv_ensure_page_parent_schema();
	return $CI->db->where('id', (int) $page_id)->get('content')->row();
}

function mgv_page_ancestor_ids($page_id)
{
	$ids = array();
	$seen = array();
	$current = mgv_get_page_row($page_id);
	while ( ! empty($current) && mgv_page_parent_id($current) > 0)
	{
		$parent_id = mgv_page_parent_id($current);
		if (isset($seen[$parent_id]))
		{
			break;
		}
		$seen[$parent_id] = TRUE;
		$ids[] = $parent_id;
		$current = mgv_get_page_row($parent_id);
	}
	return $ids;
}

function mgv_page_descendant_ids($page_id)
{
	$CI =& get_instance();
	$ids = array();
	if (empty($CI->db) || (int) $page_id < 1)
	{
		return $ids;
	}
	mgv_ensure_page_parent_schema();
	$queue = array((int) $page_id);
	$seen = array((int) $page_id => TRUE);
	while ( ! empty($queue))
	{
		$current = array_shift($queue);
		$children = $CI->db->select('id')->where('content_type_key', 'PAGES')->where('parent_id', $current)->get('content')->result();
		foreach ($children as $child)
		{
			$child_id = (int) $child->id;
			if (isset($seen[$child_id]))
			{
				continue;
			}
			$seen[$child_id] = TRUE;
			$ids[] = $child_id;
			$queue[] = $child_id;
		}
	}
	return $ids;
}

function mgv_sanitize_page_parent($page_id, $parent_id, $site_id = 0)
{
	$page_id = (int) $page_id;
	$parent_id = (int) $parent_id;
	if ($parent_id < 1)
	{
		return 0;
	}

	$page = $page_id > 0 ? mgv_get_page_row($page_id) : NULL;
	if ( ! empty($page) && ! empty($page->homepage))
	{
		return 0;
	}
	if ($page_id > 0 && $parent_id === $page_id)
	{
		return 0;
	}

	$parent = mgv_get_page_row($parent_id);
	if (empty($parent) || strtoupper((string) $parent->content_type_key) !== 'PAGES')
	{
		return 0;
	}
	if ($site_id > 0 && (int) $parent->site_id !== (int) $site_id)
	{
		return 0;
	}
	if ($page_id > 0 && in_array($parent_id, mgv_page_descendant_ids($page_id), TRUE))
	{
		return 0;
	}

	return $parent_id;
}

function mgv_page_slug_segments($content)
{
	mgv_ensure_page_parent_schema();
	$segments = array();
	if (empty($content))
	{
		return $segments;
	}

	$homepage_id = mgv_homepage_page_id( ! empty($content->site_id) ? (int) $content->site_id : 0);
	$chain = array($content);
	$parent_id = mgv_page_parent_id($content);
	$seen = array();
	if ( ! empty($content->id))
	{
		$seen[(int) $content->id] = TRUE;
	}

	while ($parent_id > 0 && $parent_id !== $homepage_id)
	{
		if (isset($seen[$parent_id]))
		{
			break;
		}
		$seen[$parent_id] = TRUE;
		$parent = mgv_get_page_row($parent_id);
		if (empty($parent) || ! empty($parent->homepage))
		{
			break;
		}
		array_unshift($chain, $parent);
		$parent_id = mgv_page_parent_id($parent);
	}

	foreach ($chain as $page)
	{
		if ( ! empty($page->slug))
		{
			$segments[] = $page->slug;
		}
	}
	return $segments;
}

function mgv_page_slug_path($content)
{
	$segments = mgv_page_slug_segments($content);
	if (empty($segments))
	{
		return '';
	}
	return implode('/', $segments);
}

function mgv_flatten_page_tree($pages, $parent_id = 0, $depth = 0)
{
	$pages = is_array($pages) ? $pages : array();
	$by_parent = array();
	$ids = array();
	foreach ($pages as $page)
	{
		$ids[(int) $page->id] = TRUE;
	}

	foreach ($pages as $page)
	{
		$pid = mgv_page_parent_id($page);
		if ($pid > 0 && empty($ids[$pid]))
		{
			$pid = 0;
		}
		if ( ! isset($by_parent[$pid]))
		{
			$by_parent[$pid] = array();
		}
		$by_parent[$pid][] = $page;
	}

	foreach ($by_parent as $pid => $group)
	{
		usort($by_parent[$pid], 'mgv_sort_pages_for_tree');
	}

	return mgv_flatten_page_tree_walk($by_parent, (int) $parent_id, (int) $depth);
}

function mgv_sort_pages_for_tree($a, $b)
{
	$order_a = isset($a->content_order) ? (int) $a->content_order : 0;
	$order_b = isset($b->content_order) ? (int) $b->content_order : 0;
	if ($order_a !== $order_b)
	{
		return $order_a - $order_b;
	}
	$title_a = ! empty($a->title) ? $a->title : ( ! empty($a->title_inter) ? $a->title_inter : '');
	$title_b = ! empty($b->title) ? $b->title : ( ! empty($b->title_inter) ? $b->title_inter : '');
	return strcasecmp($title_a, $title_b);
}

function mgv_flatten_page_tree_walk($by_parent, $parent_id, $depth)
{
	$flat = array();
	if (empty($by_parent[$parent_id]))
	{
		return $flat;
	}
	foreach ($by_parent[$parent_id] as $page)
	{
		$page->page_depth = $depth;
		$flat[] = $page;
		$flat = array_merge($flat, mgv_flatten_page_tree_walk($by_parent, (int) $page->id, $depth + 1));
	}
	return $flat;
}

function mgv_page_parent_choices($site_id, $exclude_id = 0)
{
	$CI =& get_instance();
	mgv_ensure_page_parent_schema();
	if (empty($CI->db))
	{
		return array();
	}

	$CI->db->from('qm_content_v');
	$CI->db->where('content_type_key', 'PAGES');
	if ((int) $site_id > 0)
	{
		$CI->db->where('site_id', (int) $site_id);
	}
	$pages = $CI->db->get()->result();
	$flat = mgv_flatten_page_tree($pages);

	$blocked = array();
	$exclude_id = (int) $exclude_id;
	if ($exclude_id > 0)
	{
		$blocked[$exclude_id] = TRUE;
		foreach (mgv_page_descendant_ids($exclude_id) as $child_id)
		{
			$blocked[$child_id] = TRUE;
		}
	}

	$choices = array();
	foreach ($flat as $page)
	{
		if ( ! empty($page->homepage) || ! empty($blocked[(int) $page->id]))
		{
			continue;
		}
		$choices[] = $page;
	}
	return $choices;
}

function mgv_reparent_page_children($page_id)
{
	$CI =& get_instance();
	$page = mgv_get_page_row($page_id);
	if (empty($page) || empty($CI->db) || ! $CI->db->field_exists('parent_id', 'content'))
	{
		return;
	}
	$new_parent = mgv_page_parent_id($page);
	$CI->db->where('parent_id', (int) $page_id)->where('content_type_key', 'PAGES')->update('content', array('parent_id' => $new_parent));
}

function mgv_find_page_by_slug_path($segments, $include_unpublished = FALSE)
{
	if (empty($segments) || ! is_array($segments))
	{
		return NULL;
	}

	mgv_ensure_page_parent_schema();
	$homepage_id = mgv_homepage_page_id();
	$parent_ids = array(0);
	if ($homepage_id > 0)
	{
		$parent_ids[] = $homepage_id;
	}

	$current = NULL;
	foreach ($segments as $index => $slug)
	{
		$current = mgv_find_page_by_slug_and_parents($slug, $parent_ids, $include_unpublished);
		if (empty($current))
		{
			return NULL;
		}
		$parent_ids = array((int) $current->id);
		if ($index === 0 && ! empty($current->homepage))
		{
			return NULL;
		}
	}

	return $current;
}

function mgv_find_page_by_slug_and_parents($slug, $parent_ids, $include_unpublished = FALSE)
{
	$CI =& get_instance();
	if (empty($CI->db) || $slug === '')
	{
		return NULL;
	}

	$CI->db->select('qm_content_v.*, content_types.content_type_slug, content_types.content_format');
	$CI->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key', 'left');
	$CI->db->where('qm_content_v.slug', $slug);
	$CI->db->where('qm_content_v.content_type_key', 'PAGES');
	$CI->db->where_in('qm_content_v.parent_id', $parent_ids);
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
