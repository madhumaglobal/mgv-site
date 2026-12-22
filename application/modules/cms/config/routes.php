<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$langs = '^(inter|en-in|fr-fr|hi-in|af-za|sq-al|am-et|ar-dz|ar-bh|ar-eg|ar-iq|ar-il|ar-jo|ar-kw|ar-lb|ar-mr|ar-ma|ar-om|ar-qa|ar-sa|ar-ps|ar-tn|ar-ae|ar-ye|hy-am|az-az|eu-es|bn-bd|bn-in|bs-ba|bg-bg|my-mm|ca-es|yue-hant-hk|zh-cn|zh-tw|hr-hr|cs-cz|da-dk|nl-be|nl-nl|en-au|en-ca|en-gh|en-hk|en-us|en-ie|en-ke|en-nz|en-ng|en-pk|en-ph|en-sg|en-za|en-tz|en-gb|et-ee|fil-ph|fi-fi|fr-be|fr-ca|fr-ch|gl-es|ka-ge|de-at|de-de|de-ch|el-gr|gu-in|iw-il|hu-hu|is-is|id-id|it-it|it-ch|ja-jp|jv-id|kn-in|kk-kz|km-kh|ko-kr|lo-la|lv-lv|lt-lt|mk-mk|ms-my|ml-in|mr-in|mn-mn|ne-np|no-no|fa-ir|pl-pl|pt-br|pt-pt|pa-in|ro-ro|ru-ru|rw-rw|sr-rs|si-lk|sk-sk|sl-si|ss-za|st-za|es-ar|es-bo|es-cl|es-co|es-cr|es-do|es-ec|es-sv|es-gt|es-hn|es-mx|es-ni|es-pa|es-py|es-pe|es-pr|es-es|es-us|es-uy|es-ve|su-id|sw-ke|sw-tz|sv-se|ta-in|ta-my|ta-sg|ta-lk|te-in|th-th|tn-za|tr-tr|ts-za|uk-ua|ur-in|ur-pk|uz-uz|ve-za|vi-vn|xh-za|zu-za)';

/* Comments Routes start */
$route[$langs.'/qm/site/(:any)/cms/comments'] = 'cms/comment/list_comment/$2';
/* Comments routes end */

$route[$langs.'/qm/site/(:any)/cms/redirect-url/add-new'] = 'cms/redirect_manager/add_redirect_url/$2';
$route[$langs.'/qm/site/(:any)/cms/redirect-manager'] = 'cms/redirect_manager/list_redirect_urls/$2';
$route[$langs.'/qm/site/(:any)/cms/redirect-manager/(:any)'] = 'cms/redirect_manager/list_redirect_urls/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/redirect-manager/delete/(:any)'] = 'cms/redirect_manager/delete/$2/$3';

/* Media library routes start */
$route[$langs.'/qm/site/(:any)/cms/media'] = 'cms/media/library/$2';
$route[$langs.'/qm/site/(:any)/cms/media/add-new'] = 'cms/media/add_new/$2';
$route[$langs.'/qm/site/(:any)/cms/media/(:any)'] = 'cms/media/library/$2/$3';
/* Media library routes end */

/* Image Routes start */
$route[$langs.'/qm/site/(:any)/cms/images'] = 'cms/image/library/$2';
$route[$langs.'/qm/site/(:any)/cms/images/(:any)'] = 'cms/image/library/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/image/add-new'] = 'cms/image/add_image/$2';
$route[$langs.'/qm/site/(:any)/cms/image/zip-images-download'] = 'cms/image/download_images_zip/$2';
$route[$langs.'/qm/site/(:any)/cms/image/upload'] = 'cms/image/upload/$2';
$route[$langs.'/qm/site/(:any)/cms/image/edit/(:any)'] = 'cms/image/edit/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/image/delete/(:any)'] = 'cms/image/delete/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/gallery/edit_image/(:any)/(:any)'] = 'cms/gallery/edit_image/$2/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/image/add_external_image'] = 'cms/image/add_external_image/$2';
/* Image routes end */

$route[$langs.'/qm/site/(:any)/cms/file/delete/(:any)'] = 'docs/docs/delete_docs/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/file/add-new'] = 'docs/docs/add_doc/$2';
$route[$langs.'/qm/site/(:any)/cms/file/upload'] = 'docs/docs/upload/$2';
$route[$langs.'/qm/site/(:any)/cms/file/edit/(:any)'] = 'docs/docs/edit/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/files'] = 'docs/docs/list_docs/$2';
$route[$langs.'/qm/site/(:any)/cms/files/(:any)'] = 'docs/docs/list_docs/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/docs'] = 'docs/docs/list_docs/$2';
$route[$langs.'/qm/site/(:any)/cms/docs/(:any)'] = 'docs/docs/list_docs/$2/$3';

/* Videos Routes start */
$route[$langs.'/qm/site/(:any)/cms/videos'] = 'cms/video/video_library/$2';
$route[$langs.'/qm/site/(:any)/cms/videos/(:any)'] = 'cms/video/video_library/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/video/add-new'] = 'cms/video/add_video/$2';
$route[$langs.'/qm/site/(:any)/cms/video/zip-videos-download'] = 'cms/video/download_videos_zip/$2';
$route[$langs.'/qm/site/(:any)/cms/video/upload'] = 'cms/video/upload/$2';
$route[$langs.'/qm/site/(:any)/cms/video/edit/(:any)'] = 'cms/video/edit/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/video/delete/(:any)'] = 'cms/video/delete/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/video/view/(:any)'] = 'cms/video/view_video/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/video/add_youtube_video'] = 'cms/video/add_youtube_video/$2';
$route[$langs.'/qm/site/(:any)/cms/video/add_vimeo_video'] = 'cms/video/add_vimeo_video/$2';
/* Videos routes end */

/* Gallery Routes start */
$route[$langs.'/qm/site/(:any)/cms/gallery/image/add-new'] = 'cms/gallery/add_gallery_image/$2';
$route[$langs.'/qm/site/(:any)/cms/gallery/add-new'] = 'cms/gallery/add_gallery/$2';
$route[$langs.'/qm/site/(:any)/cms/gallery/add-to-gallery-model'] = 'cms/gallery/addToGalleryModel/$2';
$route[$langs.'/qm/site/(:any)/cms/gallery/edit-gallery-model'] = 'cms/gallery/editGalleryModel/$2';
$route[$langs.'/qm/site/(:any)/cms/gallery'] = 'cms/gallery/gallery_list/$2';
$route[$langs.'/qm/site/(:any)/cms/gallery/(:any)'] = 'cms/gallery/gallery_list/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/gallery-image/delete/(:any)/(:any)'] = 'cms/gallery/delete_image/$2/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/gallery/delete/(:any)'] = 'cms/gallery/delete/$2/$3';
/* Gallery routes end */


/* Content module start */
// $route[$langs.'/qm/content/add/(:any)/(:any)'] = 'cms/content/add/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/taxonomy-list/(:any)/(:any)/manage'] = 'cms/content/taxonomy_list/$2/cms/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/taxonomy-list/(:any)/(:any)/manage/(:any)'] = 'cms/content/taxonomy_list/$2/cms/$3/$4/$5';
$route[$langs.'/qm/site/(:any)/cms/taxonomy-list/(:any)/(:any)/(:any)/manage'] = 'cms/content/taxonomy_list/$2/cms/$3/$4/$5';
$route[$langs.'/qm/site/(:any)/cms/taxonomy-list/(:any)/(:any)/(:any)/manage/(:any)'] = 'cms/content/taxonomy_list/$2/cms/$3/$4/$5/$6';
$route[$langs.'/qm/site/(:any)/cms/taxonomy-list/(:any)/(:any)/add-new'] = 'cms/content/add_taxonomy_list/$2/cms/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/taxonomy-list/(:any)/(:any)/edit/(:any)'] = 'cms/content/edit_taxonomy_list/$2/cms/$3/$4/$5';
$route[$langs.'/qm/site/(:any)/cms/taxonomy-list/(:any)/(:any)/delete/(:any)'] = 'cms/content/delete_taxonomy_list/$2/cms/$3/$4/$5';
/* Content module end */

/* Content Types start */
$route[$langs.'/qm/site/(:any)/cms/content-types'] = 'cms/content/list_content_type/$2/cms';
$route[$langs.'/qm/site/(:any)/cms/content-type/add-new'] = 'cms/content/add_content_type/$2/cms';
$route[$langs.'/qm/site/(:any)/cms/content-type/edit/(:any)'] = 'cms/content/edit_content_type/$2/cms/$3';
$route[$langs.'/qm/site/(:any)/cms/content-type/delete/(:any)'] = 'cms/content/delete_content_type/$2/cms/$3';
/* Content Types end */

/* Taxonomy start */
$route[$langs.'/qm/site/(:any)/cms/taxonomy/(:any)/manage'] = 'cms/taxonomy/list_taxonomy/$2/cms/$3';
$route[$langs.'/qm/site/(:any)/cms/taxonomy/(:any)/manage/(:any)'] = 'cms/taxonomy/list_taxonomy/$2/cms/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/taxonomy/(:any)/add-new'] = 'cms/taxonomy/add_taxonomy/$2/cms/$3';
$route[$langs.'/qm/site/(:any)/cms/taxonomy/(:any)/edit/(:any)'] = 'cms/taxonomy/edit_taxonomy/$2/cms/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/taxonomy/(:any)/delete/(:any)'] = 'cms/taxonomy/delete_taxonomy/$2/cms/$3/$4';
/* Taxonomy end */

/* Menu module start */
$route[$langs.'/qm/site/(:any)/cms/menus'] = 'cms/menu/list/$2';
$route[$langs.'/qm/site/(:any)/cms/menus/(:any)'] = 'cms/menu/list/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/menu/add-new'] = 'cms/menu/add/$2';
$route[$langs.'/qm/site/(:any)/cms/menu/edit/(:any)'] = 'cms/menu/edit/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/menu/save/(:any)'] = 'cms/menu/save/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/menu/change-level/(:any)'] = 'cms/menu/changeMenuLevel/$3';
$route[$langs.'/qm/site/(:any)/cms/menu/delete/(:any)'] = 'cms/menu/delete/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/theme-menus'] = 'cms/menu/menu_theme/$2';
$route[$langs.'/qm/site/(:any)/cms/theme-menus/(:any)'] = 'cms/menu/menu_theme/$3';
$route[$langs.'/qm/site/(:any)/cms/menu-item/sync/(:any)'] = 'cms/menu/sync_menu_component/$2/$3';
/* Menu module end */



$route[$langs.'/qm/site/(:any)/cms/view-edit-menu/(:any)'] = 'cms/menu/viewEditMenuDetails/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/view-edit-menu-get-method/(:any)'] = 'cms/menu/viewEditMenuGetMethodDetails/$2/$3';
/* Menu module end */
/* Menu Item module start */
$route[$langs.'/qm/site/(:any)/cms/menu-items/(:any)'] = 'cms/menu_item/list/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/menu-items/(:any)/(:any)'] = 'cms/menu_item/list/$2/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/menu-item/add-new/(:any)'] = 'cms/menu_item/add/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/menu-item/add-new-menu-item-content-type/(:any)'] = 'cms/menu_item/add_menu_item_content_type/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/menu-item/add-new-menu-item-taxonomy/(:any)'] = 'cms/menu_item/add_menu_item_taxonomy/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/menu-item/edit/(:any)/(:any)'] = 'cms/menu_item/edit/$2/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/menu-item/delete/(:any)/(:any)'] = 'cms/menu_item/delete/$2/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/menu/translate/(:any)/(:any)'] = 'cms/menu/translate/$2/$3';
/* Menu Item module end */

/* Custom CSS module start */
$route[$langs.'/qm/cms/themes/(:any)/(:any)'] = 'cms/theme/cms_theme/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/template/custom-css'] = 'cms/content/create_custom_css/$2';
/* Custom CSS module end */

/* Content module start */
$route[$langs.'/qm/site/(:any)/cms/(:any)/add-new'] = 'cms/content/add/$2/cms/$3';
$route[$langs.'/qm/site/(:any)/cms/(:any)/delete/(:any)'] = 'cms/content/delete/$2/cms/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/(:any)/manage/(:any)'] = 'cms/content/manage/$2/cms/$3/$4';
$route[$langs.'/qm/site/(:any)/cms/create-combine-css/(:any)'] = 'cms/content/create_combine_css/$2/$3';
$route[$langs.'/qm/site/(:any)/cms/(:any)'] = 'cms/content/list/$2/cms/$3';
$route[$langs.'/qm/site/(:any)/cms/(:any)/(:any)'] = 'cms/content/list/$2/cms/$3/$4';
/* Content module end */
