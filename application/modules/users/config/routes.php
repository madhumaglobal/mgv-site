<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$langs = '^(inter|en-in|fr-fr|hi-in|af-za|sq-al|am-et|ar-dz|ar-bh|ar-eg|ar-iq|ar-il|ar-jo|ar-kw|ar-lb|ar-mr|ar-ma|ar-om|ar-qa|ar-sa|ar-ps|ar-tn|ar-ae|ar-ye|hy-am|az-az|eu-es|bn-bd|bn-in|bs-ba|bg-bg|my-mm|ca-es|yue-hant-hk|zh-cn|zh-tw|hr-hr|cs-cz|da-dk|nl-be|nl-nl|en-au|en-ca|en-gh|en-hk|en-us|en-ie|en-ke|en-nz|en-ng|en-pk|en-ph|en-sg|en-za|en-tz|en-gb|et-ee|fil-ph|fi-fi|fr-be|fr-ca|fr-ch|gl-es|ka-ge|de-at|de-de|de-ch|el-gr|gu-in|iw-il|hu-hu|is-is|id-id|it-it|it-ch|ja-jp|jv-id|kn-in|kk-kz|km-kh|ko-kr|lo-la|lv-lv|lt-lt|mk-mk|ms-my|ml-in|mr-in|mn-mn|ne-np|no-no|fa-ir|pl-pl|pt-br|pt-pt|pa-in|ro-ro|ru-ru|rw-rw|sr-rs|si-lk|sk-sk|sl-si|ss-za|st-za|es-ar|es-bo|es-cl|es-co|es-cr|es-do|es-ec|es-sv|es-gt|es-hn|es-mx|es-ni|es-pa|es-py|es-pe|es-pr|es-es|es-us|es-uy|es-ve|su-id|sw-ke|sw-tz|sv-se|ta-in|ta-my|ta-sg|ta-lk|te-in|th-th|tn-za|tr-tr|ts-za|uk-ua|ur-in|ur-pk|uz-uz|ve-za|vi-vn|xh-za|zu-za)';

/* Login start */
$route['auth'] = 'users/auth';
$route[$langs.'/auth'] = 'users/auth';
$route[$langs.'/auth/login'] = 'users/auth/login';
$route['auth/login'] = 'users/auth/login';
$route['users/auth/login'] = 'users/auth/login';
$route[$langs.'/auth/refreshcaptcha'] = 'users/auth/refresh_captcha';
$route['auth/refreshcaptcha'] = 'users/auth/refresh_captcha';
/* Login end */

/* Users start */
$route[$langs.'/qm/site/(:any)/users'] = 'users/user/list/$2';
$route[$langs.'/qm/site/(:any)/users/(:any)'] = 'users/user/list/$2/0/$3';
$route[$langs.'/qm/site/(:any)/user/add-new'] = 'users/user/add/$2';
$route[$langs.'/qm/site/(:any)/user/edit/(:any)'] = 'users/user/edit/$2/$3';
$route[$langs.'/qm/site/(:any)/user/delete/(:any)'] = 'users/user/delete/$2/$3';
$route[$langs.'/qm/site/(:any)/user/update-license-key'] = 'users/license/updateLicenseKeyDetails';
$route[$langs.'/qm/site/(:any)/user/add-license-key'] = 'users/license/addLicenseKeyDetails/$2';
$route[$langs.'/qm/site/(:any)/user/check-license-key-activation'] = 'users/license/checkLicenseKeyActivation/$2';
$route[$langs.'/qm/site/(:any)/user/add-new'] = 'users/user/add/$2';
/* Users end */

/*Roles module start */
$route[$langs.'/qm/site/(:any)/(:any)/roles'] = 'users/role/list/$2/$3';
$route[$langs.'/qm/site/(:any)/(:any)/roles/(:any)/(:any)'] = 'users/role/list/$2/$3/$4';
$route[$langs.'/qm/site/(:any)/role/(:any)/add-new'] = 'users/role/add/$2/$3';
$route[$langs.'/qm/site/(:any)/role/edit/(:any)/(:any)'] = 'users/role/edit/$2/$3/$4';
$route[$langs.'/qm/site/(:any)/role/delete/(:any)/(:any)'] = 'users/role/delete/$2/$3/$4';

 $route[$langs.'/qm/site/(:any)/permissions/(:any)'] = 'users/permission/view/$2/$3';
 $route[$langs.'/qm/site/(:any)/permissions/update-permission/(:any)'] = 'users/permission/update_permission/$2/$3';

 $route[$langs.'/qm/site/(:any)/user/assign-role/(:any)'] = 'users/user/assign_role/$2/$3';
/*Roles module end */


/* Companies module start */
$route[$langs.'/qm/companies'] = 'users/company/list';
$route[$langs.'/qm/companies/(:any)'] = 'users/company/list/$2';
$route[$langs.'/qm/company/add'] = 'users/company/add';
$route[$langs.'/qm/company/edit/(:any)'] = 'users/company/edit/$2';
$route[$langs.'/qm/company/delete/(:any)'] = 'users/company/delete/$2';
$route[$langs.'/qm/company/delete-logo/(:any)'] = 'users/company/delete_logo/$2';
$route[$langs.'/qm/company/view/(:any)'] = 'users/company/view/$2';
$route[$langs.'/qm/company/add-document/(:any)'] = 'users/company/add_document/$2';
$route[$langs.'/qm/company/document/delete/(:any)'] = 'users/company/document_delete/$2';
/* Companies module end */


/*User Types start */
$route[$langs.'/qm/site/(:any)/user-type/add-new'] = 'users/user_type/add/$2';
$route[$langs.'/qm/site/(:any)/user-type/edit/(:any)'] = 'users/user_type/edit/$2/$3';
$route[$langs.'/qm/site/(:any)/user-types'] = 'users/user_type/list/$2';
$route[$langs.'/qm/site/(:any)/user-types/(:any)'] = 'users/user_type/list/$2/$3';
/*User Types end */


$route[$langs.'/qm/site/(:any)/profile'] = 'users/user/edit/$2';
$route[$langs.'/qm/site/(:any)/change-password'] = 'users/user/change_password/$2';
