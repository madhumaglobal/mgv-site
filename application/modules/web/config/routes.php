<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$langs = '^(inter|en-in|en|fr-fr|fr|hi-in|hi|af-za|sq-al|am-et|ar-dz|ar-bh|ar-eg|ar-iq|ar-il|ar-jo|ar-kw|ar-lb|ar-mr|ar-ma|ar-om|ar-qa|ar-sa|ar-ps|ar-tn|ar-ae|ar-ye|hy-am|az-az|eu-es|bn-bd|bn-in|bs-ba|bg-bg|my-mm|ca-es|yue-hant-hk|zh-cn|zh-tw|hr-hr|cs-cz|da-dk|nl-be|nl-nl|en-au|en-ca|en-gh|en-hk|en-us|en-ie|en-ke|en-nz|en-ng|en-pk|en-ph|en-sg|en-za|en-tz|en-gb|et-ee|fil-ph|fi-fi|fr-be|fr-ca|fr-ch|gl-es|ka-ge|de-at|de-de|de-ch|el-gr|gu-in|iw-il|hu-hu|is-is|id-id|it-it|it-ch|ja-jp|jv-id|kn-in|kk-kz|km-kh|ko-kr|lo-la|lv-lv|lt-lt|mk-mk|ms-my|ml-in|mr-in|mn-mn|ne-np|no-no|fa-ir|pl-pl|pt-br|pt-pt|pa-in|ro-ro|ru-ru|rw-rw|sr-rs|si-lk|sk-sk|sl-si|ss-za|st-za|es-ar|es-bo|es-cl|es-co|es-cr|es-do|es-ec|es-sv|es-gt|es-hn|es-mx|es-ni|es-pa|es-py|es-pe|es-pr|es-es|es-us|es-uy|es-ve|su-id|sw-ke|sw-tz|sv-se|ta-in|ta-my|ta-sg|ta-lk|te-in|th-th|tn-za|tr-tr|ts-za|uk-ua|ur-in|ur-pk|uz-uz|ve-za|vi-vn|xh-za|zu-za)';

$route['sitemap_index.xml'] = 'web/content/sitemap_index_lang';
$route['sitemap/(:any)/(:any).xml'] = 'web/content/sitemap/$1/$2';
$route[$langs.'/sitemap/(:any)/(:any).xml'] = 'web/content/sitemap/$2/$3';


$route[$langs.'/contact-from-submit'] = 'qmforms/public_form/submit';
$route['contact-from-submit'] = 'qmforms/public_form/submit';
$route[$langs.'/contact-form-submit'] = 'qmforms/public_form/submit';
$route['contact-form-submit'] = 'qmforms/public_form/submit';

$route['robots.txt'] = 'web/content/robots_index';
$route['main-sitemap.xsl'] = 'web/content/main_sitemap';
$route[$langs.'/main-sitemap.xsl'] = 'web/content/main_sitemap';


$route[$langs.'/(:any)'] = 'web/content/page/$2';
$route[$langs.'/(:any)/(:any)'] = 'web/content/page/$2/$3';
$route[$langs.'/(:any)/(:any)/(:any)'] = 'web/content/page/$2/$3/$4';
$route[$langs.'/(:any)/(:any)/(:any)/(:any)'] = 'web/content/page/$2/$3/$4/$5';
$route[$langs.'/(:any)/(:any)(:any)'] = 'web/content/page/$2/$3/$4';
/* Keep HMVC module URLs (qmcore/cms/users/...) from being treated as public page slugs. */
$mgv_not_module = '(?!(?:analytics|caching|cms|docs|mgv|notifications|qmcore|qmforms|seo|users|web)(?:/|$))';
$route[$mgv_not_module.'([^/]+)/?'] = 'web/content/page/$1';
$route[$mgv_not_module.'([^/]+)/?/([^/]+)/?'] = 'web/content/page/$1/$2';
$route[$mgv_not_module.'([^/]+)/?/([^/]+)/?/([^/]+)/?'] = 'web/content/page/$1/$2/$3';
$route[$mgv_not_module.'([^/]+)/?/([^/]+)/?/([^/]+)/?/([^/]+)/?'] = 'web/content/page/$1/$2/$3/$4';
$route[$langs.'/(.+)$'] = "$2";
