<?php 
  $all_document = $this->web_setting_model->getContentComponentByContentComponentType($content_type_key);
  $content_type_taxonomy_list = $this->web_home_model->getContentTypeTaxonomyListData($content_type_key);
  $url_suffix=$this->config->item('url_suffix');

?>
<link href="https://getbootstrap.com/docs/5.0/assets/css/docs.css" rel="stylesheet">
<div class="container-xxl my-md-4 bd-layout">
  <aside class="bd-sidebar">
      <nav class="collapse bd-links" id="bd-docs-nav" aria-label="Docs navigation"><ul class="list-unstyled mb-0 py-3 pt-md-1">
      <?php 
      if (!empty($content_type_taxonomy_list)) 
      {
        foreach ($content_type_taxonomy_list as $content_type_taxonomy) 
        {
      
          $content_taxonomies = $this->web_home_model->getContentTaxonomy($content_type_taxonomy->content_type_key,$content_type_taxonomy->taxonomy_key,$content_type_taxonomy->id);
        
          if(!empty($content_taxonomies))
          {

      ?>
          <li class="mb-1">
            <button class="btn d-inline-flex align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#<?= $content_type_taxonomy->taxonomy_key.$content_type_taxonomy->id ?>" aria-expanded="false">
              <?= $content_type_taxonomy->taxonomy_content ?>
            </button>
            <div class="collapse" id="<?= $content_type_taxonomy->taxonomy_key.$content_type_taxonomy->id ?>">
              <ul class="list-unstyled fw-normal pb-1 small">
            <?php
              foreach ($content_taxonomies as $content_taxonomy) 
              {
          
                $content_url  = parse_url(mgv_content_permalink($content_taxonomy), PHP_URL_PATH);
            ?>
                <li <?= (!empty($content_url) && ($_SERVER['REQUEST_URI'] == $content_url) ? 'class="active"' : '' ) ?>><a href="<?php echo mgv_content_permalink($content_taxonomy); ?>" class="d-inline-flex align-items-center rounded"><?= $content_taxonomy->{$title_column} ?></a></li>
            <?php 
              }
            ?>
              </ul>
            </div>
          </li>
      <?php 
          }
        }
      }
      ?>
  </ul>
</nav>

    </aside>
    <?php /*
    <aside class="bd-sidebar">
      <nav class="collapse bd-links" id="bd-docs-nav" aria-label="Docs navigation"><ul class="list-unstyled mb-0 py-3 pt-md-1">
      <li class="mb-1">
        <button class="btn d-inline-flex align-items-center rounded collapsed" data-bs-toggle="collapse" data-bs-target="#extend-collapse" aria-expanded="false">
          Extend
        </button>

        <div class="collapse" id="extend-collapse">
          <ul class="list-unstyled fw-normal pb-1 small">
              <li><a href="/docs/5.0/extend/approach/" class="d-inline-flex align-items-center rounded">Approach</a></li>
              <li><a href="/docs/5.0/extend/icons/" class="d-inline-flex align-items-center rounded">Icons</a></li>
          </ul>
        </div>
      </li>
	<?php 
	if (!empty($all_document)) 
	{
		foreach ($all_document as $document) 
		{
		
		
		?>
			<li>
				<a href="<?php echo mgv_content_permalink($document); ?>" class="d-inline-flex align-items-center rounded">
				<?= $document->title ?>
				</a>
			</li>
	  <?php 
		}
	}
	  ?>

  </ul>
</nav>

    </aside>
   */ ?>

    <main class="bd-main order-1">
      <div class="bd-intro ps-lg-4">
        <div class="">
          <h1 class="bd-title" id="content"> <?= (!empty($page_details->{$title_column}) ? $page_details->{$title_column} : '' ); ?></h1>
        </div>
      </div>
        <div class="bd-toc mt-4 mb-5 my-md-0 ps-xl-3 mb-lg-5 text-muted">
          <strong class="d-block h6 my-2 pb-2 border-bottom">On this page</strong>
          <nav id="TableOfContents">
  <ul id="TableOfContentsUL">
  </ul>
</nav>
        </div>


      <div class="bd-content ps-lg-4" id="content_body">
      <?= (!empty($page_details->{$description_column}) ? $page_details->{$description_column} : '' ); ?>
      </div>
    </main>
  </div>
  <style type="text/css">
    .btn {
      border: none !important ;
      font-size: 16px;
    }
  </style>
  <script>
document.addEventListener("DOMContentLoaded", function () {
    let tocList = document.getElementById("TableOfContentsUL");
    let contentDiv = document.getElementById("content_body"); // Only inside this div
    let headings = contentDiv.querySelectorAll("h1, h2, h3");
  //  let headings = document.querySelectorAll("h1, h2, h3");

    headings.forEach((heading, index) => {
        let id = "heading-" + index;
        heading.setAttribute("id", id);

        let li = document.createElement("li");
        li.classList.add("mb-1");

        if (heading.tagName === "H2") {
            li.classList.add("fw-bold"); // Bold for main sections
        } else if (heading.tagName === "H3") {
            li.classList.add("ms-3"); // Indentation for subsections
        }

        let a = document.createElement("a");
        a.href = "#" + id;
        a.innerText = heading.innerText;
        // a.classList.add("text-primary");

        li.appendChild(a);
        tocList.appendChild(li);
    });
});
</script>
