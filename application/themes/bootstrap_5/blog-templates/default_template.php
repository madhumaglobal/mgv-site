

<?php
if (empty($title_column) && !empty($page_details->title_column)) {
	$title_column = $page_details->title_column;
}
if (empty($title_column)) {
	$title_column = 'title_inter';
}
?>
<div class="row">
	<div class="col-lg-12">
		<section id="image_banner_106" class="blog_image_banner px-4 py-5 text-center" style="background-image: url('<?= (!empty($upload_path) ? getImageUrlByImageId($featured_img,get_site_folder()) :''); ?>');  background-color: <?= (!empty($featured_img_bg_color) ? $featured_img_bg_color : '' ) ?>;" >
			<div class="py-5">
				<?php
				if (!empty($page_details->show_breadcrumbs)) 
				{
				?>
    			<div class="mb-2">
					<ul class="breadcrumb_list">
					<li><a href="<?= base_url((!empty($language_code['language_code']) ? $language_code['language_code'] : '' )) ?>">Home</a>  </li>
					<li><a href="<?= base_url((!empty($language_code['language_code']) ? $language_code['language_code'].'/' : '' ). strtolower($content_type_key)) ?>"><?= lang($content_type_key) ?></a></li>
					
						
					<?php 
					if (!empty($get_content_taxonomy_list)) 
					{
						echo '<li>';
				
						foreach ($get_content_taxonomy_list as $key => $get_content_taxonomy)
						{
						
							if ($key!='0') 
							{
								echo ' ,';
							}
							echo '<a href="'.htmlspecialchars(mgv_taxonomy_permalink($get_content_taxonomy, 'category')).'">'.(!empty($get_content_taxonomy->taxonomy_content) ?$get_content_taxonomy->taxonomy_content : '' ).'</a>';
			
						}

						echo '</li>';
					}
					?>
					
					</ul>
				</div>
				<?php
				}
				?>
      			<h1 class="display-5 fw-bold"><?= (!empty($page_details->{$title_column}) ? $page_details->{$title_column} : '' ); ?></h1>
    		</div>
  		</section>
	</div>
</div>


<div class="row">
<?php 
	$get_template_system_js_files = $this->web_template_system_model->get_template_system_js_files($page_details);
	$site_template_system = $this->web_setting_model->getSiteWiseSetting('SITE_TEMPLATE_SYSTEM');
	$get_content_components = array();
	$this->load->model('web/web_template_system_model');
	$this->load->model('web/web_component_model');
	$component_setup_value_column = $this->web_setting_model->getComponentValueColumn();
	$component_setup_value_default_column = $this->web_setting_model->getComponentValueDefaultColumn();

if (!empty($page_details->left_sidebar_id)) 
{
	$get_content_rows_left_sidebar = $this->web_component_model->get_content_row_header_footer_data($page_details->left_sidebar_id,'LEFT_SIDEBAR');
	
?>
<div <?= (!empty($page_details->left_sidebar_id) ? 'class="col-lg-3"' : '' ) ?>>
<?php 
        
	foreach ($get_content_rows_left_sidebar as  $get_content_row_left_sidebar) 
	{
		$row_start = '';
		$row_end = '';
		$col_start = '';
		$main_row_start =  ''  ;
		$main_col_start = '';

		$get_content_component_left_sidebar = $this->web_component_model->get_component_header_footer_data($page_details->left_sidebar_id,'LEFT_SIDEBAR',$get_content_row_left_sidebar->id);
	
		if (!empty($get_content_component_left_sidebar)) 
		{
			$total_component_left_sidebar = 1;
			$left_sidebar_num_of_colum = 1;
			
			foreach ($get_content_component_left_sidebar as $content_component_left_sidebar) 
			{
				if ($get_content_row_left_sidebar->no_of_columns < $left_sidebar_num_of_colum) 
				{
					$left_sidebar_num_of_colum = 1;
				}

				
				$row_start = (($left_sidebar_num_of_colum == 1) ? 'div class="row">' : '')  ;
				$row_end = (($left_sidebar_num_of_colum == $get_content_row_left_sidebar->no_of_columns) ? '/div>' : ((count($get_content_component_left_sidebar) == $total_component_left_sidebar) ? '/div>' : ''));
				$left_sidebar_colum = 'col_'.$left_sidebar_num_of_colum;
				$col_class = $get_content_row_left_sidebar->{$left_sidebar_colum};
				$content_component_left_sidebar->row_start = $row_start;
				$content_component_left_sidebar->row_end = $row_end;
				$content_component_left_sidebar->main_row_start = ($total_component_left_sidebar == '1' ? $main_row_start : ''); 
				$content_component_left_sidebar->main_col_start = ($total_component_left_sidebar == '1' ? $main_col_start : ''); 
				$content_component_left_sidebar->main_row_end = '';
				$content_component_left_sidebar->main_col_end = ((count($get_content_component_left_sidebar) == $total_component_left_sidebar) ? '' : '');

				$content_component_left_sidebar->col_class = $col_class;

				$get_content_components[] = (!empty($content_component_left_sidebar) ? $content_component_left_sidebar : '' );
			
				$total_component_left_sidebar++;
				$left_sidebar_num_of_colum++;
			}

		}

	}

	if (!empty($get_content_components)) 
	{
		$content_component_array = array();
		$content_component_all_data_array = array();
		
		$check_comment_view_load = '';
		foreach ($get_content_components as $key => $get_content_component) 
		{
			
			$component_key = strtolower(trim($get_content_component->component_key));

			$content_component_setups = $this->web_component_model->get_component_meta_data($get_content_component->id,$component_setup_value_column,$component_setup_value_default_column);
			$content_component_data['content_component'] = $get_content_component;


			$content_component_setup_data = array();
			foreach ($content_component_setups as $content_component_setup) {

				$content_component_setup_data[$content_component_setup->component_setup_key]= $content_component_setup;
			
			}
			$content_component_data['language_code'] = $language_code;
			$content_component_data['content_component_setup'] = $content_component_setup_data;
			$content_component_data['site_folder'] = $this->web_setting_model->getSiteFolder($_SESSION['site_id']);
			$content_component_data['component_colors'] = array();

			if ($get_content_component->content_type_key == 'LEFT_SIDEBAR') {
				$content_component_data['left_sidebar_content_data'] = $this->web_component_model->get_content_data($get_content_component->content_id);
			}
		
		

			if (!in_array($component_key, $content_component_array))
			{
				
				$this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/header');
			
			}

			$this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/content',$content_component_data);
		
			
			$content_component_array[$key] = $component_key;

			$content_component_all_data_array[$component_key] = $content_component_setup_data;

		}


		$getColorSchemeData = array();
		if (!empty($content_component_array)) 
		{
		$getColorSchemeData = $this->web_component_model->getColorSchemeData($content_component_array);
		}
		$footer_data['get_color_scheme_data'] = $getColorSchemeData;
		$footer_data['get_template_system_js_files'] = $get_template_system_js_files;
		$this->load->view(strtolower($site_template_system).'/layout/footer', $footer_data);
		if (!empty($content_component_array)) 
		{
			foreach (array_unique($content_component_array) as $component_key) 
			{
				
				$content_footer_component_data['content_component_setup'] = $content_component_all_data_array[$component_key];
				$this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/footer',$content_footer_component_data);
			}
			
		}

	}
}
	//echo (!empty($page_details->main_col_start) ? '<'.$page_details->main_col_start : '' );
?>

<div <?= (!empty($page_details->left_sidebar_id) && !empty($page_details->right_sidebar_id) ? 'class="col-lg-6"' : ((!empty($page_details->right_sidebar_id) ? 'class="col-lg-9"' : (!empty($page_details->left_sidebar_id) ? 'class="col-lg-9"' : '' )))) ?>>
<section class="py-4">
	<div class="container">
		<div class="row d-flex justify-content-center">
			<div class="col-md-12 col-lg-10 col-xl-8 mb-3">
				<?php 
				if (!empty($page_details->display_content_meta_values)) 
				{
				?>
		        <p class="blog-post-meta">
		        	<span class="blog-post-meta-title">
		        		<img src="<?php echo base_url() ?>assets/icons/calendar-icon.png" class="blog-post-meta-icon" alt="Calendar Icon"> Published:</span> <?= date_format(date_create($created_at),"jS F Y"); ?> By  <a href="#"> <img width="50" height="50" src="<?= (!empty($user_details->upload_path) ? getImageUrlByImageId($user_details->image_id,get_site_folder()) : base_url('assets/admin/global/img/default-user.jpg')); ?>" class="blog_author_avtar_small_img" alt="Author Avtar"><?= (!empty($user_details->first_name) ? $user_details->first_name : '' ).' '.(!empty($user_details->last_name) ? $user_details->last_name : '' ) ?></a>

		        		<img loading="lazy" src="<?php echo base_url() ?>assets/icons/clock-icon.png" alt="Clock Icon" class="blog-post-meta-icon" style="margin-left: 50px"><span id="time_to_read"></span>
		        </p>
				<?php 
				}
				?>
			</div>
			<div class="col-md-12 col-lg-10 col-xl-8" id="full_content">
				<?= (!empty($page_details->{$description_column}) ? $page_details->{$description_column} : '' ); ?>
			</div>
			<?php 
			if (!empty($page_details->allow_social_share)) 
			{
			?>
			<div class="col-md-12 col-lg-10 col-xl-8 row">
				<hr>
				<?php 
				if (!empty($page_details->social_share_title)) 
				{
				?>
					<p class="share-article-text text-center"><?= (!empty($page_details->social_share_title) ? $page_details->social_share_title : '' ) ?></p>
				<?php 
				$current_page_url = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'] : "http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
				}
				?>
				<div class="share-buttons-container">
					
					  <div class="share-list row text-center">

					    <!-- FACEBOOK -->
					    <a class="fb-h" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $current_page_url ?>" target="_blank">
					      <img src="<?php echo base_url() ?>assets/icons/facebook-f.png" alt="Share on Facebook">
					    </a>

					   <!--  <a class="in-h" onclick="return tbs_click()"  target="_blank">
					      <img src="https://img.icons8.com/forma-thin/24/instagram-new.png" alt="Share on Instagram">
					    </a> -->

					    <!-- TWITTER -->
					    <a class="tw-h" href="https://twitter.com/intent/tweet?url=<?php echo $current_page_url ?>&text=<?= (!empty($page_details->{$title_column}) ? $page_details->{$title_column} : '' ); ?>"  target="_blank">
					      <img src="<?php echo base_url() ?>assets/icons/twitterx.png" alt="Share on Twitter/X">
					    </a>


					    <!-- LINKEDIN -->
					    <a class="li-h" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $current_page_url ?>&title=<?= (!empty($page_details->{$title_column}) ? $page_details->{$title_column} : '' ); ?>"  target="_blank">
					      <img src="<?php echo base_url() ?>assets/icons/linkedin.png" alt="Share on Linkedin">
					    </a>

					    <!-- REDDIT -->
					    <a class="re-h" href="https://www.reddit.com/submit?url=<?php echo $current_page_url ?>&title=<?= (!empty($page_details->{$title_column}) ? $page_details->{$title_column} : '' ); ?>" target="_blank">
					      <img src="<?php echo base_url() ?>assets/icons/reddit.png" alt="Share on Reddit">
					    </a>

					    <!-- PINTEREST -->
					    <a href="https://pinterest.com/pin/create/button/?url=<?php echo $current_page_url ?>&media=<?= (!empty($upload_path) ? getImageUrlByImageId($featured_img,get_site_folder()) :''); ?>&description=<?= (!empty($page_details->{$title_column}) ? $page_details->{$title_column} : '' ); ?>" class="pi-h" target="_blank">
					      <img src="<?php echo base_url() ?>assets/icons/pinterest.png" alt="Share on Pinterest">
					    </a>

					    <!-- Whatsapp -->
					    <a data-pin-do="buttonPin" href="https://api.whatsapp.com/send?text=<?= (!empty($page_details->{$title_column}) ? $page_details->{$title_column} : '' ); ?> <?php echo $current_page_url ?>" data-pin-config="none" class="wa-h" target="_blank">
					      <img src="<?php echo base_url() ?>assets/icons/whatsapp--v2.png" alt="Share on Whatsapp">
					    </a>
					  </div>
					</div>
			</div>
			<?php 
			}
			?>
		<?php 
			if (!empty($page_details->display_author_bio)) 
			{
		?>
			<div class="col-md-12 col-lg-10 col-xl-8 mt-5">
				<div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative blog_author">
					<div class="col-auto d-none d-lg-block blog_author_avtar">
			          <img src="<?= (!empty($user_details->upload_path) ? getImageUrlByImageId($user_details->image_id,get_site_folder()) : base_url('assets/admin/global/img/default-user.jpg')); ?>"  alt="Author Avtar">
			        </div>
			        <div class="col p-4 d-flex flex-column position-static">
			          <h3 class=""><?= (!empty($user_details->first_name) ? $user_details->first_name : '' ) ?> <?= (!empty($user_details->last_name) ? $user_details->last_name : '' ) ?></h3>
			          <div class="mb-3 text-body-secondary"><?= (!empty($user_details->designation) ? $user_details->designation : '' ); ?></div>
					  	<p class="card-text mb-auto"><?= (!empty($user_details->bio) ? $user_details->bio : '' ) ?></p>
			        </div>
			    </div>
			</div>	
			<?php 
			}
			?>
		</div>
	</div>
</section>





	</div>



<?php 
	//echo (!empty($page_details->main_col_end) ? '<'.$page_details->main_col_end : '' );
?>












<div <?= (!empty($page_details->right_sidebar_id) ? 'class="col-lg-3"' : '') ?>>
<?php 

$get_content_components = array();

$get_content_rows_right_sidebar = $this->web_component_model->get_content_row_header_footer_data($page_details->right_sidebar_id,'RIGHT_SIDEBAR');
            
foreach ($get_content_rows_right_sidebar as  $get_content_row_right_sidebar) 
{
	$row_start = '';
	$row_end = '';
	$col_start = '';
	$main_row_start =  ''  ;
	$main_col_start = '';
	$get_content_component_right_sidebar = $this->web_component_model->get_component_header_footer_data($page_details->right_sidebar_id,'RIGHT_SIDEBAR',$get_content_row_right_sidebar->id);

	if (!empty($get_content_component_right_sidebar)) 
	{
		$total_component_right_sidebar = 1;
		$right_sidebar_num_of_colum = 1;
		foreach ($get_content_component_right_sidebar as $content_component_right_sidebar) 
		{
			if ($get_content_row_right_sidebar->no_of_columns < $right_sidebar_num_of_colum) 
			{
				$right_sidebar_num_of_colum = 1;
			}
			$row_start = (($right_sidebar_num_of_colum == 1) ? 'div class="row">' : '')  ;
			$row_end = (($right_sidebar_num_of_colum == $get_content_row_right_sidebar->no_of_columns) ? '/div>' : ((count($get_content_component_right_sidebar) == $total_component_right_sidebar) ? '/div>' : ''));
			$right_colum = 'col_'.$right_sidebar_num_of_colum;
			$col_class = $get_content_row_right_sidebar->{$right_colum};
			$content_component_right_sidebar->row_start = $row_start;
			$content_component_right_sidebar->row_end = $row_end;
			$content_component_right_sidebar->col_class = $col_class;
			$content_component_right_sidebar->main_row_start = ($total_component_right_sidebar == '1' ? $main_row_start : ''); 
			$content_component_right_sidebar->main_col_start = ($total_component_right_sidebar == '1' ? $main_col_start : ''); 
			$content_component_right_sidebar->main_row_end = ((count($get_content_component_right_sidebar) == $total_component_right_sidebar) ? '' : '');
			$content_component_right_sidebar->main_col_end = ((count($get_content_component_right_sidebar) == $total_component_right_sidebar) ? '' : '');

			$get_content_components[] = (!empty($content_component_right_sidebar) ? $content_component_right_sidebar : '' );
		
			$total_component_right_sidebar++;
			$right_sidebar_num_of_colum++;
		}

	}
}

if (!empty($get_content_components)) 
{
	$content_component_array = array();
	$content_component_all_data_array = array();
	
	$check_comment_view_load = '';
	foreach ($get_content_components as $key => $get_content_component) 
	{

		   
		$component_key = strtolower(trim($get_content_component->component_key));

		$content_component_setups = $this->web_component_model->get_component_meta_data($get_content_component->id,$component_setup_value_column,$component_setup_value_default_column);
		$content_component_data['content_component'] = $get_content_component;


		$content_component_setup_data = array();
		foreach ($content_component_setups as $content_component_setup) {

			$content_component_setup_data[$content_component_setup->component_setup_key]= $content_component_setup;
		
		}
		$content_component_data['language_code'] = $language_code;
		$content_component_data['content_component_setup'] = $content_component_setup_data;
		$content_component_data['site_folder'] = $this->web_setting_model->getSiteFolder($_SESSION['site_id']);
		$content_component_data['component_colors'] = array();
		if ($get_content_component->content_type_key == 'RIGHT_SIDEBAR') {
			$content_component_data['right_sidebar_content_data'] = $this->web_component_model->get_content_data($get_content_component->content_id);
		}
		if (!empty($get_content_component->color_scheme_id)) 
		{
			$content_component_data['component_colors'] = $this->web_component_model->get_component_color_scheme_data($get_content_component->color_scheme_id);
		}
		if((!empty($page_details->display_featured_img) || !empty($page_details->display_description_on_single_content) || !empty($page_details->display_title_on_single_content)) && $get_content_component->content_type_key != 'HEADER' && empty($allow_display_featured_img_description))
		{
			$allow_display_featured_img_description = '1';
			$this->load->view(strtolower($site_template_system).'/content',$page_details);
		
		}

		if (!in_array($component_key, $content_component_array))
		{
			
			$this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/header');
		
		}

		$this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/content',$content_component_data);
	
		
		$content_component_array[$key] = $component_key;

		$content_component_all_data_array[$component_key] = $content_component_setup_data;

	}
	$getColorSchemeData = array();
	if (!empty($content_component_array)) 
	{
	$getColorSchemeData = $this->web_component_model->getColorSchemeData($content_component_array);
	}
	$footer_data['get_color_scheme_data'] = $getColorSchemeData;
	$footer_data['get_template_system_js_files'] = $get_template_system_js_files;
	$this->load->view(strtolower($site_template_system).'/layout/footer', $footer_data);

	if (!empty($content_component_array)) 
	{
		foreach (array_unique($content_component_array) as $component_key) 
		{
			
			$content_footer_component_data['content_component_setup'] = $content_component_all_data_array[$component_key];
			$this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/footer',$content_footer_component_data);
		}
		
	}
}
?>

</div>


</div>

</div>




<script type="text/javascript">

	  	function getReadingTime()
	  	{
	        // Get the content
	        let content = $('#full_content').text();

	        // Calculate words
	        let words = content.match(/\b\S+\b/g) || [];
	        let wordCount = words.length;

	        // Calculate reading time (200 words per minute)
	        let readingTimeMinutes = Math.ceil(wordCount / 200);

	        // Update the DOM
	        $("#time_to_read").text(`${' '+readingTimeMinutes} min. read`);	  		
	  	}

	  	document.addEventListener("DOMContentLoaded", () => {
		  getReadingTime();
		});
</script>




