<?php 
$this->load->helper('captcha');
$captcha = create_captcha(array(
    'img_path'      => 'captcha/',
    'img_url'       => base_url('/captcha/'),
    'font_path'     => 'captcha/fonts/captcha.ttf',
    'img_width'     => 230,
    'img_height'    => 64,
    'expiration'    => 600, //5 min
    'word_length'   => 4,
    'font_size'     => 16,
    'img_id'        => 'captcha_image_id',
    'pool'          => '0123456789abcdefghijklmnopqrstuvwxyz',
    'colors'        => array(
            'background' => array(255, 255, 255),
            'border' => array(228, 229, 231),
            'text' => array(49, 141, 1),
            'grid' => array(240, 240, 240)
    )
));

$captcha_image = $captcha['image'];
$this->session->set_userdata('captcha', $captcha['word']);


if (!empty($page_details->allow_related_content)) 
{   
    $getRelatedContents = $this->web_home_model->getRelatedContent($page_details->content_type_key,$page_details->number_of_content);
    $url_suffix=$this->config->item('url_suffix');
    if (!empty($getRelatedContents))
    {
?>
<div class="container" id="related_articles">

    <div class="px-4 py-4 text-center">
        <h2 class="display-6 fw-bold"><?= (!empty($page_details->related_content_title) ? $page_details->related_content_title : ''); ?></h2>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-<?= (!empty($page_details->related_articles_in_one_row) ? $page_details->related_articles_in_one_row : '4'); ?> g-3 related-contents">
           <?php
                foreach ($getRelatedContents as $getRelatedContent) 
                {
                    if(!empty($page_details->related_article_img_positon) && ($page_details->related_article_img_positon == 'Left'))
                    {
                    ?>
                    <div class="col mt-4 mb-4 multi-column-item">
                        <div class="card shadow-sm">
                            <div class="row g-0">
                                <div class="col-md-4 multi-column-left-img">
                                <?php 
                                    if (!empty($getRelatedContent->upload_path)) 
                                    { 
                                    ?>
                                        <img src="<?php echo getImageUrlByImageUrl($getRelatedContent->upload_path,$site_folder); ?>" class="bd-placeholder-img card-img-top" alt="<?php echo (!empty($getRelatedContent->{$page_details->title_column}) ?  $getRelatedContent->{$page_details->title_column} : ''); ?>" width="100%" height="100%">
                                    <?php
                                    } 
                                    else 
                                    {
                                    ?>
                                        <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MGV Site" preserveAspectRatio="xMidYMid slice" focusable="false"><title>MGV Site</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                                    <?php 
                                    }

                                ?>
                                </div>
                                <div class="col-md-8 multi-column-text">
                                    <div class="card-body">
                                        <a href="<?php echo mgv_content_permalink($getRelatedContent); ?>">
                                            <h3 class="card-title"><?php echo (!empty($getRelatedContent->{$page_details->title_column}) ?  $getRelatedContent->{$page_details->title_column} : ''); ?></h3>
                                        </a>
                                        <?= (!empty($getRelatedContent->{$page_details->short_description_column}) ? $getRelatedContent->{$page_details->short_description_column}  : ''); ?>
                                        <p class="card-text"><?= (!empty($getRelatedContent->created_at) ? date_format(date_create($getRelatedContent->created_at),"jS F Y") : ''); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    }
                    else if (!empty($page_details->related_article_img_positon) && ($page_details->related_article_img_positon == 'Right'))
                    {
                    ?>
                    <div class="col mt-4 mb-4 multi-column-item">
                        <div class="card shadow-sm">
                            <div class="row g-0">
                                <div class="col-md-8 multi-column-text">
                                    <div class="card-body">
                                        <a href="<?php echo mgv_content_permalink($getRelatedContent); ?>">
                                            <h3 class="card-title"><?php echo (!empty($getRelatedContent->{$page_details->title_column}) ?  $getRelatedContent->{$page_details->title_column} : ''); ?></h3>
                                        </a>
                                        <?= (!empty($getRelatedContent->{$page_details->short_description_column}) ? $getRelatedContent->{$page_details->short_description_column}  : ''); ?>
                                        <p class="card-text"><?= (!empty($getRelatedContent->created_at) ? date_format(date_create($getRelatedContent->created_at),"jS F Y") : ''); ?></p>
                                    </div>
                                </div>
                                <div class="col-md-4 multi-column-left-img">
                                <?php 
                                    if (!empty($getRelatedContent->upload_path)) 
                                    { 
                                    ?>
                                        <img src="<?php echo getImageUrlByImageUrl($getRelatedContent->upload_path,$site_folder); ?>" class="bd-placeholder-img card-img-top" alt="<?php echo (!empty($getRelatedContent->{$page_details->title_column}) ?  $getRelatedContent->{$page_details->title_column} : ''); ?>" width="100%" height="100%">
                                    <?php
                                    } 
                                    else 
                                    {
                                    ?>
                                        <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MGV Site" preserveAspectRatio="xMidYMid slice" focusable="false"><title>MGV Site</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                                    <?php 
                                    }

                                ?>
                                </div>
                                
                            </div>
                        </div>
                    </div>

                    <?php
                    }
                    else
                    {
    
           ?>
                <div class="col mt-4 mb-4">
                    <div class="card shadow-sm">
                        <?php 
                            if (!empty($getRelatedContent->upload_path)) 
                            { 
                            ?>
                                <img src="<?php echo getImageUrlByImageUrl($getRelatedContent->upload_path,$site_folder); ?>" class="bd-placeholder-img card-img-top" alt="<?php echo (!empty($getRelatedContent->{$page_details->title_column}) ?  $getRelatedContent->{$page_details->title_column} : ''); ?>" width="100%" height="100%">
                            <?php
                            } 
                            else 
                            {
                            ?>
                                <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MGV Site" preserveAspectRatio="xMidYMid slice" focusable="false"><title>MGV Site</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                            <?php 
                            }

                        ?>
               
                        <div class="card-body">
                            <a href="<?php echo mgv_content_permalink($getRelatedContent); ?>">
                            <h3 class="card-title"><?php echo (!empty($getRelatedContent->{$page_details->title_column}) ?  $getRelatedContent->{$page_details->title_column} : ''); ?></h3>
                            </a>
                            <?= (!empty($getRelatedContent->{$page_details->short_description_column}) ? $getRelatedContent->{$page_details->short_description_column}  : ''); ?>
                            <p class="card-text"><?= (!empty($getRelatedContent->created_at) ?  date_format(date_create($getRelatedContent->created_at),"jS F Y") : ''); ?></p>
                        </div>
                    </div>
                </div>
            <?php 
                    }
                }
            ?>
            
        </div>
    </div>

<?php 
}
}
/*
if (!empty($page_details->allow_helpful_flag_check)) 
{
?>
<div class=" mt-5 mb-5">
    <div class="card-body">
        <div class="row">
            <h3 class="fw-bold text-center">Was this article helpful?</h3>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <a href="#" class="btn btn-outline-dark pl-5 pr-5">Yes</a>
                <a href="#" class="btn btn-outline-dark pl-5 pr-5">No</a>
            </div>
        </div>
    </div>
</div>
<?php 
} */
?>

<section>
  <div class="container my-5 py-5">
    <div class="row d-flex justify-content-center">
      <div class="col-md-12 col-lg-10 col-xl-8">
        <div class="card">
          <div class="card-body">

            <?php $getContentComments = $this->web_home_model->getContentComments($page_details->id); ?>
            <?php if (!empty($getContentComments)) { ?>
                <div class="col-sm-12 mb-5">
                    <h2><?php echo count($getContentComments) ?> Comments</h2>
                </div>
                <?php foreach ($getContentComments as $comment) { ?>
                    <?php $gravatar_url = "http://www.gravatar.com/avatar/" . md5(strtolower(trim((!empty($comment->email) ? $comment->email : '')))) . "?d=" . urlencode("") . "&s=200"; ?>
                <div class="d-flex flex-start align-items-center">
                  <img class="rounded-circle shadow-1-strong me-3"
                    src="<?= (!empty($gravatar_url) ? $gravatar_url : '' );  ?>" alt="avatar" width="60"
                    height="60" />
                  <div>
                    <h3 class="fw-bold text-primary mb-1"><?= (!empty($comment->name) ? ucfirst($comment->name) : ''); ?></h3>
                    <p class="text-muted small mb-0">
                      Shared Publicly - <?= (!empty($comment->created_at) ?  date('d-M-Y', strtotime($comment->created_at)) : ''); ?>

                    </p>
                  </div>
                </div>

                <p class="mt-3 mb-4 pb-2">
                  <?= (!empty($comment->comment) ? $comment->comment : ''); ?>
                </p>

                <hr>
            <?php } ?>
        <?php } ?>

          </div>
          <div class="card-footer py-3 border-0" style="background-color: #FFFFFF;">
            <div class="">
            <?php /*
              <img class="rounded-circle shadow-1-strong me-3"
                src="https://mdbcdn.b-cdn.net/img/Photos/Avatars/img%20(19).webp" alt="avatar" width="40"
                height="40" />
              <div data-mdb-input-init class="form-outline w-100">
                <textarea class="form-control" id="textAreaExample" rows="4"
                  style="background: #fff;"></textarea>
                <label class="form-label" for="textAreaExample">Message</label>
              </div>
             */ ?>

              <form class="needs-validation novalidate" id="qm_comment_data">

                <div class="row g-3 col-lg-8 mx-auto">
                    <div class="col-sm-12 text-center mb-4 ">
                        <h2>LEAVE A REPLY</h2>
                    </div>
                    <div class="col-sm-6">
                        <input class="form-control form-control" type="hidden" value="<?= $content_id ?>" name="content_id" placeholder="Content" required="">
                        <input class="form-control form-control" type="text" name="name" placeholder="Name" required="">
                    </div>
                    <div class="col-sm-6">
                        <input class="form-control form-control" type="email_id" placeholder="Email ID" name="email" required="">
                    </div>
                    <div class="col-sm-6">
                        <input class="form-control form-control" type="number" placeholder="Contact No" name="contact_no">
                    </div>
                    <div class="col-sm-6">
                        <input class="form-control form-control" type="text" placeholder="Website" name="website">
                    </div>
                    <input type="hidden" class="form-control form-control" type="text" value="<?php echo $captcha['word']; ?>" placeholder="captcha" name="captcha" required="">
                    <div class="col-sm-12">
                        <textarea class="form-control form-control" placeholder="Comment" name="comment" required=""></textarea>
                    </div>
                    <div class="col-sm-12 col-xs-12">
                        <div class="single-input">
                            <div id="captcha_img_div">
                                <?= $captcha_image ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-xs-12">
                            <div class="single-input">
                                <div class="input-group" style="max-width: 300px">
                                    <input type="text" name="captcha_value" placeholder="Enter Captcha" id="cap_sum" class="form-control form-control" required="">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 mx-auto">
                            <?php
                                $url =  base_url('web/content/add_comments/'.$content_id);
                                $captcha_refresh_url = base_url('qmforms/qm_form/refresh_captcha'); 
                            ?>
                            <button type="button" onclick="submitFormDetails('qm_comment_data','<?= $url ?>','<?= $captcha_refresh_url ?>')" class="btn btn-primary btn-sm px-4">Post Comment
                            </button>
                        </div>
                    </div>
                </form>

            </div>
            
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
	function submitFormDetails(form_id, url,refresh_captcha_url='')
	{
		rquired_check();
		var data = new FormData(document.getElementById(form_id));
		$.ajax({
			url: url,
			type: 'POST',
			processData: false,
			contentType: false,
			dataType: 'JSON',
			data: data,
			success: function (data)
			{
				if (data.status == 400)
				{
					$("#qm_form_message_div").html('');
					$("#qm_form_message_div").html(data.msg);

					if(refresh_captcha_url != '')
					{
						refresh_captcha('captcha_img_div', refresh_captcha_url);
					}
					
				}

				if (data.status == 402)
				{
					$("#cap_sum").css('border-color','#dc3545');
					$("#cap_sum").css('background-image','#dc3545');
					refresh_captcha('captcha_img_div', refresh_captcha_url);


				}

				if (data.status == 401)
				{
					var r_url = data.url;
					refresh_captcha('captcha_img_div', refresh_captcha_url);
					window.location.href = r_url;
				}
				if (data.status == 200)
				{
					$("#qm_form_message_div").html('');
					$("#qm_form_message_div").html(data.msg);
					refresh_captcha('captcha_img_div', refresh_captcha_url);
				}
				if (data.status == 201)
				{
					var r_url = data.url;
					window.location.href = r_url;
					if(refresh_captcha_url != '')
					{
						refresh_captcha('captcha_img_div', refresh_captcha_url);
					}
				}

			}
		});
	}

    function rquired_check()
	{
		$('form#qm_form_data').find('.form-control').each(function(){
			if(!$(this).is(':required'))
			{
				$('#'+this.id).css("border-color", "#a6afaa");
				$('#'+this.id).css("background-image", "none");

				
			} 
		})
	}

    
	function refresh_captcha(img_div_id, url)
	{
	/*  $('.form-post-btn').prop('disabled', true);*/
		$.ajax({
			url: url,
			type: 'POST',
			success: function (data)
			{
				$('#'+img_div_id).html(data);
				$('#cap_sum').val('');
			}
		});    
	}
</script>
