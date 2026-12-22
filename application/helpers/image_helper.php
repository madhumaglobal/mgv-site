<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function getImageData($site_folder='',$image_id='',$data_field_name='')
{
    if (!empty($image_id)) {
        $CI =& get_instance();
        $CI->load->database();
        $records_data =  $CI->db->where(array('id' => $image_id))
        ->get('images')
        ->row();
		if(!empty($records_data)){
            if (empty($data_field_name)) {
                return str_replace('{$image_upload_dir}',$site_folder,$records_data->upload_path) ;
            }else{
                if ($data_field_name == 'title') {
                    return $records_data->image_name;
                }else{
                    return $records_data->description;
                }
            }
        }else{
            return '';
        }
			
    }else{
        return '';
    }

}


function getImageUrlByImageId($image_id,$site_folder=null)
{
    if (!empty($image_id)) 
    {
        $CI =& get_instance();
        $CI->load->database();
        $records_data =  $CI->db->where(array('id' => $image_id))
        ->get('images')
        ->row();

        if (!empty($records_data->img_source) && ($records_data->img_source == 'EXTERNAL')) 
        {
            return (!empty($records_data->upload_path) ? $records_data->upload_path : base_url().'assets/admin/global/img/no-image.jpg');
        }
        else
        {
            
            if (!empty($site_folder)) 
            {
                return base_url().(isset($records_data->upload_path) ? str_replace('{$image_upload_dir}',$site_folder,$records_data->upload_path) : 'assets/admin/global/img/no-image.jpg');
            }
            else
            {
                return base_url().(isset($records_data->upload_path) ? str_replace('{$image_upload_dir}',get_site_data_by_site_id()->m_sub_domain,$records_data->upload_path) : 'assets/admin/global/img/no-image.jpg');
            }
            
        }

    }
    else
    {
        return base_url('assets/admin/global/img/no-image.jpg');
    }
}


function getVideoThumbnailByVideoId($video_id,$site_folder=null)
{
    if (!empty($video_id)) 
    {
        $CI =& get_instance();
        $CI->load->database();
        $records_data =  $CI->db->where(array('id' => $video_id))
        ->get('videos')
        ->row();

        if (!empty($records_data->upload_thumb_path)) 
        {

            return base_url().(isset($records_data->upload_thumb_path) ? str_replace('{$video_upload_dir}',$site_folder,$records_data->upload_thumb_path) : 'assets/admin/global/img/default-video-thumbs.png');

        }
        else
        {
            return base_url('assets/admin/global/img/default-video-thumbs.png');
        }
    }
    else
    {
        return base_url('assets/admin/global/img/default-video-thumbs.png');
    }
}

function getVideoByVideoId($video_id,$site_folder=null)
{
    if (!empty($video_id)) 
    {
        $CI =& get_instance();
        $CI->load->database();
        $records_data =  $CI->db->where(array('id' => $video_id))
        ->get('videos')
        ->row();

        if (!empty($records_data->upload_path)) 
        {

            return base_url().(isset($records_data->upload_path) ? str_replace('{$video_upload_dir}',$site_folder,$records_data->upload_path) : 'assets/admin/global/img/default-video-thumbs.png');

        }
        else
        {
            return base_url('assets/admin/global/img/default-video-thumbs.png');
        }
    }
    else
    {
        return base_url('assets/admin/global/img/default-video-thumbs.png');
    }
}



function getDocPathByDocId($doc_id,$site_folder=null)
{
    if (!empty($doc_id)) 
    {
        $CI =& get_instance();
        $CI->load->database();
        $records_data =  $CI->db->where(array('id' => $doc_id))
        ->get('docs')
        ->row();

        if (!empty($records_data->upload_path)) 
        {

            return base_url().(isset($records_data->upload_path) ? $records_data->upload_path : 'assets/admin/global/img/default-docs.png');

        }
        else
        {
            return base_url('assets/admin/global/img/default-docs.png');
        }
    }
    else
    {
        return base_url('assets/admin/global/img/default-docs.png');
    }
}

function getDocNameByDocId($doc_id,$site_folder=null)
{
    if (!empty($doc_id)) 
    {
        $CI =& get_instance();
        $CI->load->database();
        $records_data =  $CI->db->where(array('id' => $doc_id))
        ->get('docs')
        ->row();

        if (!empty($records_data->document_name)) 
        {

            return $records_data->document_name;

        }
        else
        {
            return '';
        }
    }
    else
    {
        return '';
    }
}


function getImageUrlByImageUrl($image_url,$site_folder=null)
{
    if (!empty($image_url)) 
    {
        $CI =& get_instance();
        $CI->load->database();
        $records_data =  $CI->db->where(array('upload_path' => $image_url))
        ->get('images')
        ->row();
       
        if (!empty($records_data->img_source) && $records_data->img_source == 'EXTERNAL') 
        {
            return (!empty($records_data->upload_path) ? $records_data->upload_path : base_url().'assets/admin/global/img/no-image.jpg');
        }
        else
        {
            return base_url().(isset($records_data->upload_path) ? str_replace('{$image_upload_dir}',$site_folder,$records_data->upload_path) : 'assets/admin/global/img/no-image.jpg');
        }

    }
    else
    {
        return base_url('assets/admin/global/img/no-image.jpg');
    }
}

function mgv_resolve_library_site_id($site_id = '')
{
    if ($site_id === '' || $site_id === null)
    {
        $site = get_site_data_by_site_id();
        return !empty($site->id) ? (int) $site->id : 0;
    }

    if (is_numeric($site_id))
    {
        return (int) $site_id;
    }

    $CI =& get_instance();
    $decrypted = $CI->encryption->decrypt($site_id);
    if ($decrypted !== FALSE && $decrypted !== '' && is_numeric($decrypted))
    {
        return (int) $decrypted;
    }

    $site = get_site_data_by_site_id();
    return !empty($site->id) ? (int) $site->id : 0;
}

function mgv_media_page_limit($limit, $default = 24)
{
    $limit = (int) $limit;
    if ($limit < 1)
    {
        $limit = (int) $default;
    }
    if ($limit > 40)
    {
        $limit = 40;
    }
    return $limit;
}

function mgv_media_page_start($start)
{
    $start = (int) $start;
    return ($start > 0) ? $start : 0;
}

function mgv_media_site_subdomain($site)
{
    if (!empty($site->m_sub_domain))
    {
        return $site->m_sub_domain;
    }
    return defined('DEFAULT_QM_SUBDOMAIN') ? DEFAULT_QM_SUBDOMAIN : 'qm';
}

function mgv_render_image_attachment($image, $site_folder)
{
    $id = (int) $image->id;
    $title = !empty($image->title) ? $image->title : (!empty($image->image_name) ? $image->image_name : '');
    $filename = !empty($image->image_name) ? $image->image_name : $title;
    $url = (!empty($image->img_source) && $image->img_source === 'EXTERNAL' && !empty($image->upload_path))
        ? $image->upload_path
        : getImageUrlByImageId($id, $site_folder);
    $date = !empty($image->created_at) ? date('F j, Y', strtotime($image->created_at)) : '';
    $width = !empty($image->img_width) ? $image->img_width : '';
    $height = !empty($image->img_height) ? $image->img_height : '';
    $caption = !empty($image->caption) ? $image->caption : '';
    $description = !empty($image->description) ? $image->description : '';

    return mgv_render_media_attachment(array(
        'id' => $id,
        'title' => $title,
        'filename' => $filename,
        'url' => $url,
        'thumb' => $url,
        'date' => $date,
        'width' => $width,
        'height' => $height,
        'caption' => $caption,
        'description' => $description,
        'kind' => 'image',
    ));
}

function mgv_render_video_attachment($video, $site_folder)
{
    $id = (int) $video->id;
    $title = !empty($video->title) ? $video->title : (!empty($video->video_name) ? $video->video_name : '');
    $filename = !empty($video->video_name) ? $video->video_name : $title;
    $thumb = getVideoThumbnailByVideoId($id, $site_folder);
    $url = function_exists('getVideoByVideoId') ? getVideoByVideoId($id, $site_folder) : $thumb;
    $date = !empty($video->created_at) ? date('F j, Y', strtotime($video->created_at)) : '';

    return mgv_render_media_attachment(array(
        'id' => $id,
        'title' => $title,
        'filename' => $filename,
        'url' => $url,
        'thumb' => $thumb,
        'date' => $date,
        'width' => '',
        'height' => '',
        'caption' => '',
        'description' => !empty($video->description) ? $video->description : '',
        'kind' => 'video',
    ));
}

function mgv_render_doc_attachment($doc)
{
    $id = (int) $doc->id;
    $title = !empty($doc->document_name) ? $doc->document_name : 'Document';
    $url = !empty($doc->upload_path) ? base_url($doc->upload_path) : '';
    $thumb = base_url('assets/admin/global/img/default-docs.webp');
    $date = !empty($doc->created_at) ? date('F j, Y', strtotime($doc->created_at)) : '';

    return mgv_render_media_attachment(array(
        'id' => $id,
        'title' => $title,
        'filename' => $title,
        'url' => $url,
        'thumb' => $thumb,
        'date' => $date,
        'width' => '',
        'height' => '',
        'caption' => '',
        'description' => !empty($doc->document_type) ? strtoupper($doc->document_type) : '',
        'kind' => 'doc',
    ));
}

function mgv_render_media_attachment($item)
{
    $id = (int) $item['id'];
    $title = htmlspecialchars((string) $item['title'], ENT_QUOTES, 'UTF-8');
    $filename = htmlspecialchars((string) $item['filename'], ENT_QUOTES, 'UTF-8');
    $url = htmlspecialchars((string) $item['url'], ENT_QUOTES, 'UTF-8');
    $thumb = htmlspecialchars((string) $item['thumb'], ENT_QUOTES, 'UTF-8');
    $date = htmlspecialchars((string) $item['date'], ENT_QUOTES, 'UTF-8');
    $width = htmlspecialchars((string) $item['width'], ENT_QUOTES, 'UTF-8');
    $height = htmlspecialchars((string) $item['height'], ENT_QUOTES, 'UTF-8');
    $caption = htmlspecialchars((string) $item['caption'], ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars((string) $item['description'], ENT_QUOTES, 'UTF-8');
    $kind = htmlspecialchars((string) $item['kind'], ENT_QUOTES, 'UTF-8');

    return '<li class="mgv-attachment" role="checkbox" tabindex="0" aria-checked="false"'
        .' data-id="'.$id.'"'
        .' data-url="'.$url.'"'
        .' data-thumb="'.$thumb.'"'
        .' data-title="'.$title.'"'
        .' data-filename="'.$filename.'"'
        .' data-date="'.$date.'"'
        .' data-width="'.$width.'"'
        .' data-height="'.$height.'"'
        .' data-caption="'.$caption.'"'
        .' data-description="'.$description.'"'
        .' data-kind="'.$kind.'">'
        .'<div class="mgv-attachment-preview">'
        .'<div class="mgv-thumbnail">'
        .'<div class="mgv-centered">'
        .'<img class="mgv-lazy-thumb" data-src="'.$thumb.'" alt="'.$title.'" decoding="async">'
        .'</div></div></div>'
        .'<button type="button" class="mgv-check" tabindex="-1" aria-hidden="true"><span class="mgv-media-modal-icon"></span></button>'
        .'</li>';
}
