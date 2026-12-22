<?php 
    function pagination_link($base_url,$total_rows,$per_page=10,$uri_segment=5)
    {

        $CI =& get_instance();
        $CI->load->database();

        $config["base_url"] = $base_url;
        $config["total_rows"] = $total_rows;
        $config["per_page"] = $per_page;
        $config["uri_segment"] = $uri_segment;
        $config['use_page_numbers'] = TRUE;
        $config["last_link"] = "Last";
        $config["first_link"] = "First";
        $config['next_link'] = 'Next';
        $config['prev_link'] = 'Prev';
        $config['full_tag_open'] = '<div class="pagging text-center"><nav><ul class="pagination">';
        $config['full_tag_close'] = '</ul></nav></div>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close'] = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close'] = '</span></li>';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close'] = '</span></li>';
        if (!empty($_SERVER['QUERY_STRING']))
        {
            $config['suffix'] = '?'.$_SERVER['QUERY_STRING'];
            $config['first_url'] = $base_url.'?'.$_SERVER['QUERY_STRING'];
        }
        $CI->pagination->initialize($config);
        $current_page = (int) $CI->uri->segment($uri_segment);
        $page = ($current_page > 0) ? (($current_page - 1) * $per_page) : 0;
        if ($current_page > 1 && $total_rows <= ($per_page * ($current_page - 1))) {
            $last_page = $current_page - 1;
            redirect($base_url.'/'.$last_page);
        }
        $pagination['links'] = $CI->pagination->create_links();
        $pagination['page'] =$page;
        $pagination['per_page'] = $per_page;
        return $pagination;

    }
