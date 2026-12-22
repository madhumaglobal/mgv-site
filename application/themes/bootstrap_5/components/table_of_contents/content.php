<?php
if (!empty($content_component_setup['TABLE_OF_CONTENTS_TITLE']->component_setup_value)) 
{
	$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
	$data_table_of_contents_title = json_decode($content_component_setup['TABLE_OF_CONTENTS_TITLE']->component_setup_value,true);
?>

<style>
.group {
    background: yellow;
    width: 200px;
    height: 500px;
}
.group .subgroup {
    background: orange;
    width: 150px;
    height: 200px;
}
.fixed {
    position: fixed;
}

/* sidebar */
.bs-docs-sidebar {
    padding-left: 20px;
    margin-top: 20px;
    margin-bottom: 20px;
}

/* all links */
.bs-docs-sidebar .nav>li>a {
    color: #999;
    border-left: 2px solid transparent;
    padding: 4px 20px;
    font-size: 13px;
    font-weight: 400;
}

/* nested links */
.bs-docs-sidebar .nav .nav>li>a {
    padding-top: 1px;
    padding-bottom: 1px;
    padding-left: 30px;
    font-size: 12px;
}

/* active & hover links */
.bs-docs-sidebar .nav>.active>a, 
.bs-docs-sidebar .nav>li>a:hover, 
.bs-docs-sidebar .nav>li>a:focus {
    color: #563d7c;                 
    text-decoration: none;          
    background-color: transparent;  
    border-left-color: #563d7c; 
}
/* all active links */
.bs-docs-sidebar .nav>.active>a, 
.bs-docs-sidebar .nav>.active:hover>a,
.bs-docs-sidebar .nav>.active:focus>a {
    font-weight: 700;
}
/* nested active links */
.bs-docs-sidebar .nav .nav>.active>a, 
.bs-docs-sidebar .nav .nav>.active:hover>a,
.bs-docs-sidebar .nav .nav>.active:focus>a {
    font-weight: 500;
}

/* hide inactive nested list */
.bs-docs-sidebar .nav ul.nav {
    display: none;           
}
/* show active nested list */
.bs-docs-sidebar .nav>.active>ul.nav {
    display: block;           
}
</style>






<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="album <?= strtolower($content_component->component_key) ?> py-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
	<div class="container" >
		<div class="px-4 py-4 text-center">
			<?= (!empty($content_component_setup['TABLE_OF_CONTENTS_TITLE']->title_heading_type) ? '<h'.$content_component_setup['TABLE_OF_CONTENTS_TITLE']->title_heading_type.'>' : '<h1 class="display-5 fw-bold">' ); ?><?php echo $data_table_of_contents_title ?><?= (!empty($content_component_setup['TABLE_OF_CONTENTS_TITLE']->component_setup_value) ? '</h'.$content_component_setup['TABLE_OF_CONTENTS_TITLE']->title_heading_type.'>' : '</h1>' ); ?>
		</div>
		<div class="row ">
			<div class="row">
				<nav class="col-xs-3 bs-docs-sidebar">
					<?php
						echo get_table_of_content($page_details->id,$page_details->content_type_key);
					?>
				</nav>
			</div>
		</div>
	</div>
</section>
<?php
} 
?>
<script type="text/javascript">
    function searchText(text,tag,i) 
	{

		$('html, body').animate({
			scrollTop: $("h"+tag).eq((1)).offset().top
		}, 2000);
    }

</script>