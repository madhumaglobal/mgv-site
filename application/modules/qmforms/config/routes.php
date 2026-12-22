<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$langs = '^(inter|en-in|fr-fr|hi-in|af-za|sq-al|am-et|ar-dz|ar-bh|ar-eg|ar-iq|ar-il|ar-jo|ar-kw|ar-lb|ar-mr|ar-ma|ar-om|ar-qa|ar-sa|ar-ps|ar-tn|ar-ae|ar-ye|hy-am|az-az|eu-es|bn-bd|bn-in|bs-ba|bg-bg|my-mm|ca-es|yue-hant-hk|zh-cn|zh-tw|hr-hr|cs-cz|da-dk|nl-be|nl-nl|en-au|en-ca|en-gh|en-hk|en-us|en-ie|en-ke|en-nz|en-ng|en-pk|en-ph|en-sg|en-za|en-tz|en-gb|et-ee|fil-ph|fi-fi|fr-be|fr-ca|fr-ch|gl-es|ka-ge|de-at|de-de|de-ch|el-gr|gu-in|iw-il|hu-hu|is-is|id-id|it-it|it-ch|ja-jp|jv-id|kn-in|kk-kz|km-kh|ko-kr|lo-la|lv-lv|lt-lt|mk-mk|ms-my|ml-in|mr-in|mn-mn|ne-np|no-no|fa-ir|pl-pl|pt-br|pt-pt|pa-in|ro-ro|ru-ru|rw-rw|sr-rs|si-lk|sk-sk|sl-si|ss-za|st-za|es-ar|es-bo|es-cl|es-co|es-cr|es-do|es-ec|es-sv|es-gt|es-hn|es-mx|es-ni|es-pa|es-py|es-pe|es-pr|es-es|es-us|es-uy|es-ve|su-id|sw-ke|sw-tz|sv-se|ta-in|ta-my|ta-sg|ta-lk|te-in|th-th|tn-za|tr-tr|ts-za|uk-ua|ur-in|ur-pk|uz-uz|ve-za|vi-vn|xh-za|zu-za)';

/* Qm Forms module start */
$route[$langs.'/qm/site/(:any)/qmforms'] = 'qmforms/qm_form/list_qm_form/$2';
$route[$langs.'/qm/site/(:any)/qmforms/form/add-new'] = 'qmforms/qm_form/add_qm_form/$2';
$route[$langs.'/qm/site/(:any)/qmforms/form/edit/(:any)'] = 'qmforms/qm_form/edit_qm_form/$2/$3';
$route[$langs.'/qm/site/(:any)/qmforms/submissions'] = 'qmforms/qm_form/list_submissions/$2';
$route[$langs.'/qm/site/(:any)/qmforms/(:any)'] = 'qmforms/qm_form/list_qm_form/$2/$3';
/* Qm Forms module end */

/* Legacy form-element URLs now open the contact form editor. */
$route[$langs.'/qm/site/(:any)/qmforms/form/elements/(:any)'] = 'qmforms/qm_form/redirect_legacy_form_elements/$2/$3';
$route[$langs.'/qm/site/(:any)/qmforms/form/elements/(:any)/(:any)'] = 'qmforms/qm_form/redirect_legacy_form_elements/$2/$3';
$route[$langs.'/qm/site/(:any)/qmforms/form/element/add-new/(:any)'] = 'qmforms/qm_form/redirect_legacy_form_elements/$2/$3';
$route[$langs.'/qm/site/(:any)/qmforms/form/element/edit/(:any)/(:any)'] = 'qmforms/qm_form/redirect_legacy_form_elements/$2/$3';
$route[$langs.'/qm/site/(:any)/qmforms/form/element/delete/(:any)/(:any)'] = 'qmforms/qm_form/redirect_legacy_form_elements/$2/$3';
$route[$langs.'/qm/site/(:any)/qmforms/form/add-qmform-email/(:any)'] = 'qmforms/qm_form/redirect_legacy_form_elements/$2/$3';
