<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Media_library_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}

	function library_items($site, $type = '', $search = '', $month = '')
	{
		$items = array();
		$site_id = !empty($site['site_id']) ? (int) $site['site_id'] : 0;
		$m_sub_domain = !empty($site['m_sub_domain']) ? $site['m_sub_domain'] : '';

		if ($type === '' || $type === 'image')
		{
			$this->db->select('id, title, image_name, created_at, created_by');
			$this->db->from('images');
			$this->db->where('site_id', $site_id);
			if ($m_sub_domain !== '')
			{
				$this->db->where('m_sub_domain', $m_sub_domain);
			}
			if ($search !== '')
			{
				$this->db->group_start();
				$this->db->like('title', $search);
				$this->db->or_like('description', $search);
				$this->db->or_like('caption', $search);
				$this->db->or_like('image_name', $search);
				$this->db->group_end();
			}
			if ($month !== '')
			{
				$this->db->where("DATE_FORMAT(created_at, '%Y-%m') = ".$this->db->escape($month), NULL, FALSE);
			}
			$rows = $this->db->get()->result();
			if (!empty($rows))
			{
				foreach ($rows as $row)
				{
					$items[] = (object) array(
						'media_kind' => 'image',
						'media_id' => (int) $row->id,
						'title' => $row->title,
						'filename' => $row->image_name,
						'created_at' => $row->created_at,
						'created_by' => $row->created_by,
					);
				}
			}
		}

		if ($type === '' || $type === 'document')
		{
			$this->db->select('id, document_name, created_at');
			$this->db->from('docs');
			if ($search !== '')
			{
				$this->db->like('document_name', $search);
			}
			if ($month !== '')
			{
				$this->db->where("DATE_FORMAT(created_at, '%Y-%m') = ".$this->db->escape($month), NULL, FALSE);
			}
			$rows = $this->db->get()->result();
			if (!empty($rows))
			{
				foreach ($rows as $row)
				{
					$items[] = (object) array(
						'media_kind' => 'document',
						'media_id' => (int) $row->id,
						'title' => $row->document_name,
						'filename' => $row->document_name,
						'created_at' => $row->created_at,
						'created_by' => 0,
					);
				}
			}
		}

		if ($type === '' || $type === 'video')
		{
			$this->db->select('id, title, video_name, created_at, created_by');
			$this->db->from('videos');
			$this->db->where('site_id', $site_id);
			if ($m_sub_domain !== '')
			{
				$this->db->where('m_sub_domain', $m_sub_domain);
			}
			if ($search !== '')
			{
				$this->db->group_start();
				$this->db->like('title', $search);
				$this->db->or_like('video_name', $search);
				$this->db->or_like('description', $search);
				$this->db->group_end();
			}
			if ($month !== '')
			{
				$this->db->where("DATE_FORMAT(created_at, '%Y-%m') = ".$this->db->escape($month), NULL, FALSE);
			}
			$rows = $this->db->get()->result();
			if (!empty($rows))
			{
				foreach ($rows as $row)
				{
					$items[] = (object) array(
						'media_kind' => 'video',
						'media_id' => (int) $row->id,
						'title' => $row->title,
						'filename' => $row->video_name,
						'created_at' => $row->created_at,
						'created_by' => $row->created_by,
					);
				}
			}
		}

		usort($items, array($this, 'sort_library_items'));
		return $items;
	}

	function sort_library_items($a, $b)
	{
		$time_a = !empty($a->created_at) ? strtotime($a->created_at) : 0;
		$time_b = !empty($b->created_at) ? strtotime($b->created_at) : 0;
		if ($time_a === $time_b)
		{
			if ($a->media_id === $b->media_id)
			{
				return strcmp($a->media_kind, $b->media_kind);
			}
			return ($a->media_id > $b->media_id) ? -1 : 1;
		}
		return ($time_a > $time_b) ? -1 : 1;
	}

	function library_counts($site)
	{
		$all = $this->library_items($site);
		$counts = array(
			'all' => count($all),
			'image' => 0,
			'document' => 0,
			'video' => 0,
		);
		foreach ($all as $item)
		{
			if (isset($counts[$item->media_kind]))
			{
				$counts[$item->media_kind]++;
			}
		}
		return $counts;
	}

	function library_months($site, $type = '')
	{
		$items = $this->library_items($site, $type);
		$months = array();
		foreach ($items as $item)
		{
			if (empty($item->created_at))
			{
				continue;
			}
			$key = date('Y-m', strtotime($item->created_at));
			if (!isset($months[$key]))
			{
				$months[$key] = date('F Y', strtotime($item->created_at));
			}
		}
		return $months;
	}

	function hydrate_item($item, $site_folder)
	{
		$kind = $item->media_kind;
		$id = $item->media_id;
		$record = NULL;
		$thumb = base_url('assets/admin/global/img/no-image.jpg');
		$url = '';
		$caption = '';
		$source = '';
		$title = !empty($item->title) ? $item->title : $item->filename;
		$filename = !empty($item->filename) ? $item->filename : '';

		if ($kind === 'image')
		{
			$record = $this->db->get_where('images', array('id' => $id))->row();
			if (!empty($record))
			{
				$title = !empty($record->title) ? $record->title : $record->image_name;
				$filename = !empty($record->image_name) ? $record->image_name : $filename;
				$caption = !empty($record->caption) ? $record->caption : '';
				$url = getImageUrlByImageId($record->id, $site_folder);
				$thumb = $url;
				$source = !empty($record->img_source) ? $record->img_source : 'UPLOAD';
			}
		}
		elseif ($kind === 'document')
		{
			$record = $this->db->get_where('docs', array('id' => $id))->row();
			if (!empty($record))
			{
				$title = !empty($record->document_name) ? $record->document_name : $title;
				$filename = $title;
				$url = !empty($record->upload_path) ? base_url($record->upload_path) : '';
				$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
				if (in_array($ext, array('gif', 'jpg', 'jpeg', 'png', 'webp'), TRUE) && $url !== '')
				{
					$thumb = $url;
				}
				else
				{
					$thumb = base_url('assets/admin/global/img/default-docs.webp');
				}
				$source = !empty($record->doc_source) ? $record->doc_source : '';
			}
		}
		elseif ($kind === 'video')
		{
			$record = $this->db->get_where('videos', array('id' => $id))->row();
			if (!empty($record))
			{
				$title = !empty($record->title) ? $record->title : $record->video_name;
				$filename = !empty($record->video_name) ? $record->video_name : $filename;
				$caption = !empty($record->description) ? $record->description : '';
				$source = !empty($record->video_source) ? $record->video_source : 'UPLOAD';
				if ($source === 'UPLOAD')
				{
					$url = !empty($record->upload_path) ? base_url(str_replace('{$video_upload_dir}', $site_folder, $record->upload_path)) : '';
					$thumb = !empty($record->upload_thumb_path)
						? base_url(str_replace('{$video_upload_dir}', $site_folder, $record->upload_thumb_path))
						: base_url('assets/admin/global/img/default-video-thumbs.png');
				}
				else
				{
					$url = !empty($record->upload_path) ? $record->upload_path : '';
					$thumb = !empty($record->upload_thumb_path)
						? base_url(str_replace('{$video_upload_dir}', $site_folder, $record->upload_thumb_path))
						: base_url('assets/admin/global/img/default-video-thumbs.png');
				}
			}
		}

		$item->record = $record;
		$item->title = $title;
		$item->filename = $filename;
		$item->caption = $caption;
		$item->thumb = $thumb;
		$item->url = $url;
		$item->source = $source;
		return $item;
	}
}
