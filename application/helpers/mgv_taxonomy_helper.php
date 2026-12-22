<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Each content type uses fixed Categories and Tags.
 * Admins manage terms. Taxonomy types themselves are not created or edited.
 */

function mgv_taxonomy_excluded_types()
{
	return array('HEADER', 'FOOTER', 'LEFT_SIDEBAR', 'RIGHT_SIDEBAR', 'COMMENTS', 'PRODUCTS', 'PAGES');
}

function mgv_content_type_has_taxonomies($content_type_key)
{
	$key = strtoupper(trim((string) $content_type_key));
	if ($key === '')
	{
		return FALSE;
	}
	if (in_array($key, mgv_taxonomy_excluded_types(), TRUE))
	{
		return FALSE;
	}
	if (function_exists('mgv_ecommerce_content_type') && mgv_ecommerce_content_type($key))
	{
		return FALSE;
	}
	return TRUE;
}

function mgv_fixed_taxonomy_keys()
{
	return array('CATEGORY', 'TAG');
}

function mgv_is_fixed_taxonomy_key($taxonomy_key)
{
	return in_array(strtoupper(trim((string) $taxonomy_key)), mgv_fixed_taxonomy_keys(), TRUE);
}

function mgv_taxonomy_title_key($content_type_key, $taxonomy_key)
{
	$type = strtoupper(trim((string) $content_type_key));
	$tax = strtoupper(trim((string) $taxonomy_key));
	if ($type === 'BLOGS' && $tax === 'CATEGORY')
	{
		return 'cms_taxo_blog_category';
	}
	if ($type === 'BLOGS' && $tax === 'TAG')
	{
		return 'cms_taxo_blog_tag';
	}
	$suffix = ($tax === 'TAG') ? 'tag' : 'category';
	return 'cms_taxo_'.strtolower($type).'_'.$suffix;
}

function mgv_taxonomy_label($taxonomy_key)
{
	return (strtoupper(trim((string) $taxonomy_key)) === 'TAG') ? 'Tags' : 'Categories';
}

function mgv_taxonomy_slug($content_type_key, $taxonomy_key)
{
	$type = strtoupper(trim((string) $content_type_key));
	$tax = strtoupper(trim((string) $taxonomy_key));
	if ($type === 'BLOGS')
	{
		return ($tax === 'TAG') ? 'tag' : 'category';
	}
	$base = strtolower($type);
	return ($tax === 'TAG') ? $base.'-tag' : $base.'-category';
}

function mgv_ensure_content_type_taxonomies($content_type_key)
{
	$content_type_key = strtoupper(trim((string) $content_type_key));
	if ( ! mgv_content_type_has_taxonomies($content_type_key))
	{
		return;
	}

	$ci =& get_instance();
	if (empty($ci->db) OR ! $ci->db->table_exists('taxonomy'))
	{
		return;
	}

	foreach (mgv_fixed_taxonomy_keys() as $taxonomy_key)
	{
		$title_key = mgv_taxonomy_title_key($content_type_key, $taxonomy_key);
		$label = mgv_taxonomy_label($taxonomy_key);
		if (function_exists('mgv_ensure_label_translation'))
		{
			mgv_ensure_label_translation($title_key, $label, 'CMS');
		}

		$existing = $ci->db->get_where('taxonomy', array(
			'content_type_key' => $content_type_key,
			'taxonomy_key' => $taxonomy_key,
		))->row();

		if (empty($existing))
		{
			$ci->db->insert('taxonomy', array(
				'taxonomy_title_key' => $title_key,
				'content_type_key' => $content_type_key,
				'taxonomy_key' => $taxonomy_key,
				'taxonomy_slug' => mgv_taxonomy_slug($content_type_key, $taxonomy_key),
				'status' => 1,
				'sitemap_index' => 1,
				'created_by' => 1,
				'updated_by' => 1,
			));
			continue;
		}

		$update = array();
		if ((string) $existing->taxonomy_title_key !== $title_key)
		{
			$update['taxonomy_title_key'] = $title_key;
		}
		if ((int) $existing->status !== 1)
		{
			$update['status'] = 1;
		}
		if ( ! empty($update))
		{
			$ci->db->where('id', $existing->id)->update('taxonomy', $update);
		}
	}
}

function mgv_remove_dynamic_taxonomies()
{
	$ci =& get_instance();
	if (empty($ci->db) OR ! $ci->db->table_exists('taxonomy'))
	{
		return;
	}

	$ci->db->where_in('content_type_key', mgv_taxonomy_excluded_types());
	$removed = $ci->db->get('taxonomy')->result();

	$ci->db->where_not_in('taxonomy_key', mgv_fixed_taxonomy_keys());
	$custom = $ci->db->get('taxonomy')->result();

	$rows = array_merge($removed, $custom);
	if (empty($rows))
	{
		return;
	}

	$ids = array();
	foreach ($rows as $row)
	{
		$ids[] = (int) $row->id;
		if ($ci->db->table_exists('taxonomy_list'))
		{
			$ci->db->where('content_type_key', $row->content_type_key);
			$ci->db->where('taxonomy_key', $row->taxonomy_key);
			$ci->db->delete('taxonomy_list');
		}
		if ($ci->db->table_exists('content_taxonomy'))
		{
			$ci->db->where('content_type_key', $row->content_type_key);
			$ci->db->where('taxonomy_key', $row->taxonomy_key);
			$ci->db->delete('content_taxonomy');
		}
	}

	if ( ! empty($ids))
	{
		$ci->db->where_in('id', array_unique($ids))->delete('taxonomy');
	}
}

function mgv_ensure_all_content_type_taxonomies()
{
	static $done = FALSE;
	if ($done)
	{
		return;
	}
	$done = TRUE;

	$ci =& get_instance();
	if (empty($ci->db) OR ! $ci->db->table_exists('content_types') OR ! $ci->db->table_exists('taxonomy'))
	{
		return;
	}

	mgv_remove_dynamic_taxonomies();

	$rows = $ci->db->select('content_type_key')->get('content_types')->result();
	if (empty($rows))
	{
		return;
	}

	foreach ($rows as $row)
	{
		mgv_ensure_content_type_taxonomies($row->content_type_key);
	}
}
