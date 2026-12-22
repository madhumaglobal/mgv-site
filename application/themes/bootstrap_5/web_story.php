<!DOCTYPE html>
<html ⚡  lang="<?=getLangCode($_SESSION['site_id']) ?>">
<head>
    <meta charset="utf-8">
    <title><?php echo (!empty(!empty($meta_title)) ? $meta_title : (!empty($title) ? $title : '' )); ?></title>
    <link rel="canonical" href="<?= mgv_content_permalink((object) get_defined_vars()); ?>">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <meta name="description" content="<?php echo (!empty(!empty($meta_description)) ? strip_tags(substr($meta_description,0,160)) : (!empty($description) ? strip_tags(substr($description,0,160)) : '' )); ?>">
    <!-- Favicon -->
	<link rel="icon" type="image/png" sizes="64x64" href="<?php echo (!empty($favicon) ? base_url().getImageData($site_folder,$favicon) : base_url('assets/defaults/mg-favicon.png')) ?>"  alt="<?php echo (!empty($favicon) ? getImageData($site_folder,$favicon,'image_name') : 'MGV Site') ?>" >
	<meta name="keywords" content="<?= (!empty($page_details->focus_keywords) ? $page_details->focus_keywords : '' ) ?>">	
    <!-- AMP Core Script -->
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    
    <!-- AMP Story Script -->
    <script async custom-element="amp-story" src="https://cdn.ampproject.org/v0/amp-story-1.0.js"></script>
    <script async custom-element="amp-carousel" src="https://cdn.ampproject.org/v0/amp-carousel-0.1.js"></script>
   <?php /* 
    <!-- AMP Video -->
    <!-- <script async custom-element="amp-video" src="https://cdn.ampproject.org/v0/amp-video-0.1.js"></script> -->
    
    <!-- AMP Interactive Components -->
   <!--  <script async custom-element="amp-story-interactive-quiz" src="https://cdn.ampproject.org/v0/amp-story-interactive-quiz-0.1.js"></script>
    <script async custom-element="amp-story-interactive-poll" src="https://cdn.ampproject.org/v0/amp-story-interactive-poll-0.1.js"></script> -->
   */ ?>
    
    <!-- AMP Custom Styles -->
    <style amp-custom>
        body {
            font-family: Arial, sans-serif;
        }
        amp-story {
            color: #fff;
        }
        .centered {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            text-align: center;
        }
        h1, h2, p {
            text-align: center;
        }
        .quiz-options {
            color: #000;
        }
        .poll-options {
            color: #000;
        }
        <?php  
        if (!empty($ws_slides)) 
        {
            foreach ($ws_slides as $ws_slide)
            {
        ?>
        #ws_slide_title_<?= $ws_slide->id ?> {
            padding: 10px;
            <?php if(!empty($ws_slide->font_size_title)) { ?>
                font-size: <?= $ws_slide->font_size_title ?>px;
            <?php } ?>
            <?php if(!empty($ws_slide->color_title)) { ?>
                color: <?= $ws_slide->color_title ?>;
            <?php } ?>
            <?php if(!empty($ws_slide->bg_title)) { ?>
                background-color: <?= $ws_slide->bg_title ?>;
            <?php } ?>
        }
        #ws_slide_desc_<?= $ws_slide->id ?> {
            padding-top: 5px;
            padding-bottom: 5px;
            <?php if(!empty($ws_slide->font_size_desc)) { ?>
                font-size: <?= $ws_slide->font_size_desc ?>px;
            <?php } ?>
            <?php if(!empty($ws_slide->color_desc)) { ?>
                color: <?= $ws_slide->color_desc ?>;
            <?php } ?>
            <?php if(!empty($ws_slide->bg_desc)) { ?>
                background-color: <?= $ws_slide->bg_desc ?>;
            <?php } ?>
        }
    <?php } } ?>
    .align-end {
        align-content: end;
        text-align: left;
        padding: 0;
        background: -moz-linear-gradient(top,rgba(0,0,0,0) 50%,rgba(0,0,0,.9) 100%);
        background: -webkit-linear-gradient(top,rgba(0,0,0,0) 50%,rgba(0,0,0,.9) 100%);
        background: linear-gradient(to bottom,rgba(0,0,0,0) 50%,rgba(0,0,0,.9) 100%);
    }
    .inner-align-end {
        padding: 70px 20px;
        margin: 0;
        width: 100%;
    }
    </style>
    <style amp-boilerplate>body{-webkit-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-moz-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-ms-animation:-amp-start 8s steps(1,end) 0s 1 normal both;animation:-amp-start 8s steps(1,end) 0s 1 normal both}@-webkit-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-moz-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-ms-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-o-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}</style><noscript><style amp-boilerplate>body{-webkit-animation:none;-moz-animation:none;-ms-animation:none;animation:none}</style></noscript>
</head>
<body>

<amp-story 
    standalone 
    title="<?= (!empty($title) ? $title : '' ) ?>" 
    publisher="<?= $web_story_publisher_name ?>" 
    publisher-logo-src="<?php echo (!empty($web_story_logo) ? getImageUrlByImageId($web_story_logo,get_site_folder()) :''); ?>" 
    poster-portrait-src="<?php echo (!empty($ws_slides[0]->ws_image) ? getImageUrlByImageId($ws_slides[0]->ws_image,get_site_folder()) :''); ?>">

    <!-- Cover Page -->
    <?php  
    if (!empty($ws_slides)) 
    {
        foreach ($ws_slides as $slide_key => $ws_slide)
        {
    ?>
    <amp-story-page id="qm_web_story_<?php echo $ws_slide->id ?>" auto-advance-after="10s">
        <amp-story-grid-layer template="fill">
            <amp-img src="<?= (!empty($ws_slide->ws_image) ? getImageUrlByImageId($ws_slide->ws_image,get_site_folder()) :''); ?>" width="720" height="1280" layout="responsive" alt="<?= $ws_slide->title ?>"></amp-img>
        </amp-story-grid-layer>
        <amp-story-grid-layer template="vertical"  class="align-end">
            <div class="inner-align-end">
                <?php if(empty($slide_key)) { ?>
                <h1 id="ws_slide_title_<?= $ws_slide->id ?>"><?= $ws_slide->title ?></h1>
            <?php } else { ?>
                <h2 id="ws_slide_title_<?= $ws_slide->id ?>"><?= $ws_slide->title ?></h2>
            <?php } ?>
                <p id="ws_slide_desc_<?= $ws_slide->id ?>" animate-in-delay=".2s" animate-in-duration="1s" animate-in="fade-in"><?= $ws_slide->description ?></p>
            </div>
            
        </amp-story-grid-layer>
    </amp-story-page>
    <?php
        }
    }
    /*
    ?>
    <!-- Image Page -->
    <!-- <amp-story-page id="image-page">
        <amp-story-grid-layer template="fill">
            <amp-img src="https://static.india.com/wp-content/uploads/2025/01/8-58.png" width="720" height="1280" layout="responsive" alt="Image Page"></amp-img>
        </amp-story-grid-layer>
        <amp-story-grid-layer template="vertical">
            <h2>Stunning Visuals</h2>
            <p>Use high-quality images to make your story engaging.</p>
        </amp-story-grid-layer>
    </amp-story-page> -->

    <!-- Video Page -->
    <!-- <amp-story-page id="video-page">
        <amp-story-grid-layer template="fill">
            <amp-video autoplay loop width="720" height="1280" layout="responsive" poster="https://example.com/video-poster.jpg">
                <source src="https://example.com/video.mp4" type="video/mp4">
            </amp-video>
        </amp-story-grid-layer>
        <amp-story-grid-layer template="vertical">
            <h2>Interactive Videos</h2>
            <p>Add videos to create a dynamic experience.</p>
        </amp-story-grid-layer>
    </amp-story-page> -->

    <!-- Quiz Page -->
    <!-- <amp-story-page id="quiz-page">
        <amp-story-grid-layer template="fill">
            <amp-img src="https://example.com/quiz-background.jpg" width="720" height="1280" layout="responsive" alt="Quiz Background"></amp-img>
        </amp-story-grid-layer>
        <amp-story-grid-layer template="vertical">
            <h2>Take a Quiz</h2>
            <amp-story-interactive-quiz>
                <h3>Which is the largest planet in our solar system?</h3>
                <option correct> Jupiter </option>
                <option> Saturn </option>
                <option> Earth </option>
                <option> Mars </option>
            </amp-story-interactive-quiz>
        </amp-story-grid-layer>
    </amp-story-page> -->

    <!-- Poll Page -->
    <!-- <amp-story-page id="poll-page">
        <amp-story-grid-layer template="fill">
            <amp-img src="https://example.com/poll-background.jpg" width="720" height="1280" layout="responsive" alt="Poll Background"></amp-img>
        </amp-story-grid-layer>
        <amp-story-grid-layer template="vertical">
            <h2>Interactive Poll</h2>
            <amp-story-interactive-poll>
                <h3>Which type of content do you prefer?</h3>
                <option> Videos </option>
                <option> Images </option>
                <option> Articles </option>
                <option> Podcasts </option>
            </amp-story-interactive-poll>
        </amp-story-grid-layer>
    </amp-story-page> -->

    <!-- Animation Page -->
    <!-- <amp-story-page id="animation-page">
        <amp-story-grid-layer template="fill">
            <amp-img src="https://example.com/animation-background.jpg" width="720" height="1280" layout="responsive" alt="Animation Background"></amp-img>
        </amp-story-grid-layer>
        <amp-story-grid-layer template="vertical">
            <h2>AMP Animations</h2>
            <p>Discover smooth animations powered by AMP.</p>
        </amp-story-grid-layer>
    </amp-story-page> -->

    <!-- Closing Page -->
    <!-- <amp-story-page id="closing">
        <amp-story-grid-layer template="fill">
            <amp-img src="https://example.com/closing-background.jpg" width="720" height="1280" layout="responsive" alt="Closing Background"></amp-img>
        </amp-story-grid-layer>
        <amp-story-grid-layer template="vertical">
            <h1>Thank You!</h1>
            <p>Create your own AMP stories and engage your audience effectively.</p>
        </amp-story-grid-layer>
    </amp-story-page> -->
   */ ?>

</amp-story>

</body>
</html>
