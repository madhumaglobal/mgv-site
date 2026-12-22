<?php
(defined('BASEPATH')) OR exit('No direct script access allowed');

class Media extends MY_Controller {

	function __construct() {
		parent::__construct();
		redirectStaffNotLogin();
		$this->load->database();
		$this->load->model('cms/media_library_model');
		$this->load->helper('image');
	}

	function library($m_subdomain, $page = NULL)
	{
		$data['page_title'] = lang('cms_media_library_title');
		$active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
		$data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
		$data['site_folder'] = $site_folder = get_site_folder($site_details->id);
		$site = array('site_id' => $site_details->id, 'm_sub_domain' => $site_details->m_sub_domain);

		$type = $this->input->get('type');
		if (!in_array($type, array('image', 'document', 'video'), TRUE))
		{
			$type = '';
		}
		$search_value = trim((string) $this->input->get('s'));
		if ($search_value === '')
		{
			$search_value = trim((string) $this->input->get('search_value'));
		}
		$month = trim((string) $this->input->get('m'));
		if ($month !== '' && !preg_match('/^\d{4}-\d{2}$/', $month))
		{
			$month = '';
		}
		$mode = $this->input->get('mode');
		if ($mode !== 'grid')
		{
			$mode = 'list';
		}

		$counts = $this->media_library_model->library_counts($site);
		$months = $this->media_library_model->library_months($site, $type);
		$items = $this->media_library_model->library_items($site, $type, $search_value, $month);
		$total_count = count($items);

		$query = array();
		if ($type !== '')
		{
			$query['type'] = $type;
		}
		if ($search_value !== '')
		{
			$query['s'] = $search_value;
		}
		if ($month !== '')
		{
			$query['m'] = $month;
		}
		if ($mode === 'grid')
		{
			$query['mode'] = 'grid';
		}

		$pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/media');
		$pagination_link = pagination_link($pagination_url, $total_count, 20, 7);
		$offset = $pagination_link['page'];
		$per_page = $pagination_link['per_page'];
		$page_items = array_slice($items, $offset, $per_page);
		foreach ($page_items as $index => $item)
		{
			$page_items[$index] = $this->media_library_model->hydrate_item($item, $site_folder);
		}

		$data['media_type'] = $type;
		$data['search_value'] = $search_value;
		$data['media_month'] = $month;
		$data['media_mode'] = $mode;
		$data['media_counts'] = $counts;
		$data['media_months'] = $months;
		$data['media_query'] = $query;
		$data['media_items'] = $page_items;
		$data['total_count'] = $total_count;
		$data['pagenum'] = $offset;
		$data['links'] = $pagination_link['links'];
		$data['m_subdomain'] = $m_subdomain;
		$this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/media_library', $data);
	}

	function add_new($m_subdomain)
	{
		$data['page_title'] = lang('cms_media_add_new_title');
		$active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
		$data['site_details'] = get_site_details_by_msubdomain($m_subdomain);
		$data['m_subdomain'] = $m_subdomain;
		$can_images = is_action_allow('p_add_update_images', 'CMS');
		$can_docs = is_action_allow('p_add_update_doc_files', 'CMS');
		$can_videos = is_action_allow('p_add_update_videos', 'CMS');
		$data['can_images'] = $can_images;
		$data['can_docs'] = $can_docs;
		$data['can_videos'] = $can_videos;
		if (empty($can_images) && empty($can_docs) && empty($can_videos))
		{
			$data['page_title'] = lang('p_add_update_images_dt');
			$data['page_description'] = lang('p_add_update_images_dd');
			$this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission');
			return;
		}
		$this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/media_add', $data);
	}
}
