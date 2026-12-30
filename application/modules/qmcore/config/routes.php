<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$langs = '^(inter|en-in|fr-fr|hi-in|af-za|sq-al|am-et|ar-dz|ar-bh|ar-eg|ar-iq|ar-il|ar-jo|ar-kw|ar-lb|ar-mr|ar-ma|ar-om|ar-qa|ar-sa|ar-ps|ar-tn|ar-ae|ar-ye|hy-am|az-az|eu-es|bn-bd|bn-in|bs-ba|bg-bg|my-mm|ca-es|yue-hant-hk|zh-cn|zh-tw|hr-hr|cs-cz|da-dk|nl-be|nl-nl|en-au|en-ca|en-gh|en-hk|en-us|en-ie|en-ke|en-nz|en-ng|en-pk|en-ph|en-sg|en-za|en-tz|en-gb|et-ee|fil-ph|fi-fi|fr-be|fr-ca|fr-ch|gl-es|ka-ge|de-at|de-de|de-ch|el-gr|gu-in|iw-il|hu-hu|is-is|id-id|it-it|it-ch|ja-jp|jv-id|kn-in|kk-kz|km-kh|ko-kr|lo-la|lv-lv|lt-lt|mk-mk|ms-my|ml-in|mr-in|mn-mn|ne-np|no-no|fa-ir|pl-pl|pt-br|pt-pt|pa-in|ro-ro|ru-ru|rw-rw|sr-rs|si-lk|sk-sk|sl-si|ss-za|st-za|es-ar|es-bo|es-cl|es-co|es-cr|es-do|es-ec|es-sv|es-gt|es-hn|es-mx|es-ni|es-pa|es-py|es-pe|es-pr|es-es|es-us|es-uy|es-ve|su-id|sw-ke|sw-tz|sv-se|ta-in|ta-my|ta-sg|ta-lk|te-in|th-th|tn-za|tr-tr|ts-za|uk-ua|ur-in|ur-pk|uz-uz|ve-za|vi-vn|xh-za|zu-za)';

/* Dashbord site wise module start */
$route[$langs.'/qm/sites'] = 'qmcore/home';
$route[$langs.'/qm/to-do/add'] = 'qmcore/home/add_to_do';
$route[$langs.'/qm/site/(:any)/dashboard'] = 'qmcore/dashboard/index/$2';
$route[$langs.'/qm/site/(:any)/dashboard/quick-draft'] = 'qmcore/dashboard/quick_draft/$2';
/* Dashbord site wise module end */

/* Error Monitor module start */
$route[$langs.'/qm/site/(:any)/error-url-logs'] = 'qmcore/error_monitor/list/$2';
$route[$langs.'/qm/site/(:any)/error-url-logs/(:any)'] = 'qmcore/error_monitor/list/$2/$3';
/* Error Monitor module end */


/* Error Monitor module start */
$route[$langs.'/qm/site/(:any)/error-url-hits'] = 'qmcore/error_monitor/url_hits_list/$2';
$route[$langs.'/qm/site/(:any)/error-url-hits/(:any)'] = 'qmcore/error_monitor/url_hits_list/$2/$3';
$route[$langs.'/qm/site/(:any)/error-url-delete/(:any)'] = 'qmcore/error_monitor/url_hits_delete/$2/$3';
/* Error Monitor module end */
$route[$langs.'/qm/site/(:any)/setting/email-settings'] =  'qmcore/setting/email_setting/$2';
$route[$langs.'/qm/site/(:any)/setting/permalinks'] = 'qmcore/setting/siteSettingView/$2/permalinks';
$route[$langs.'/qm/site/(:any)/setting/update-permalinks'] = 'qmcore/setting/update_permalinks/$2';
$route[$langs.'/qm/site/(:any)/setting/update-site-settings'] = 'qmcore/setting/update_site_settings/$2';
$route[$langs.'/qm/site/(:any)/setting/clear-cache'] = 'qmcore/setting/clear_cache/$2';
$route[$langs.'/qm/site/(:any)/setting/update-settings'] = 'qmcore/setting/update_settings';
$route[$langs.'/qm/site/(:any)/global-settings'] = 'qmcore/setting/view/$2';
$route[$langs.'/qm/site/(:any)/settings'] = 'qmcore/setting/siteSettingView/$2/site-settings';
$route[$langs.'/qm/site/(:any)/general-settings'] = 'qmcore/setting/siteSettingView/$2/general_settings';
$route[$langs.'/qm/site/(:any)/setting/(:any)'] = 'qmcore/setting/siteSettingView/$2/$3';
//$route[$langs.'/qm/site/(:any)/settings'] = 'qmcore/setting/site_view/$2';
$route[$langs.'/qm/site/(:any)/qmcore/language/set-primary/(:any)'] = 'qmcore/setting/set_primary/$2/language/$3';
$route[$langs.'/qm/site/(:any)/qmcore/country/set-primary/(:any)'] = 'qmcore/setting/set_primary/$2/country_code/$3';
$route[$langs.'/qm/site/(:any)/qmcore/email-configration/add-update/(:any)'] = 'qmcore/setting/email_configration/$2/$3';


/* Site module start */
$route[$langs.'/qm/site/add'] = 'qmcore/site/add';
$route[$langs.'/qm/site/(:any)/qmcore/site-edit/(:any)'] = 'qmcore/site/edit/$2/$3';
/*$route[$langs.'/qm/site/delete/(:any)'] = 'qmcore/site/delete/$2';*/
/* Site module end */

/* Domain module start */
$route[$langs.'/qm/domain/add'] = 'qmcore/domain/add';
$route[$langs.'/qm/domain/edit/(:any)'] = 'qmcore/domain/edit/$2';
$route[$langs.'/qm/domain/delete/(:any)'] = 'qmcore/domain/delete/$2';
/* Domain module end */

/* Color schemes site wise module start */
$route[$langs.'/qm/site/(:any)/qmcore/color-scheme/edit/(:any)'] = 'qmcore/color_scheme/edit_color_scheme/$2/$3';
/* Color schemes site wise module end */


/* Applications are not available in the free version. */
$route[$langs.'/qm/site/(:any)/qmcore/applications'] = 'qmcore/application/removed/$2';
$route[$langs.'/qm/site/(:any)/qmcore/applications/(:any)'] = 'qmcore/application/removed/$2';
$route[$langs.'/qm/site/(:any)/qmcore/application/(:any)'] = 'qmcore/application/removed/$2';
$route[$langs.'/qm/site/(:any)/qmcore/application/(:any)/(:any)'] = 'qmcore/application/removed/$2';
$route[$langs.'/qm/site/(:any)/qmcore/application/(:any)/(:any)/(:any)'] = 'qmcore/application/removed/$2';

/* Removed custom field routes now return to site settings. */
$route[$langs.'/qm/site/(:any)/qmcore/customfields'] = 'qmcore/setting/removed_feature/$2';
$route[$langs.'/qm/site/(:any)/qmcore/customfield/add-new'] = 'qmcore/setting/removed_feature/$2';
$route[$langs.'/qm/site/(:any)/qmcore/customfield/edit/(:any)'] = 'qmcore/setting/removed_feature/$2';
$route[$langs.'/qm/site/(:any)/qmcore/customfield/delete/(:any)'] = 'qmcore/setting/removed_feature/$2';

/* Dataupdater start */
$route[$langs.'/qm/site/(:any)/qmcore/data-updater'] =  'qmcore/data_updater/index/$2';
$route[$langs.'/qm/site/(:any)/qmcore/processing-update-dataupdater'] =  'qmcore/data_updater/processing_update_dataupdater/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-countries-data'] =  'qmcore/data_updater/update_qmcore_countries/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-currencies-data'] =  'qmcore/data_updater/update_qmcore_currencies/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-languages-data'] =  'qmcore/data_updater/update_qmcore_languages/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-modules-data'] =  'qmcore/data_updater/update_qmcore_modules/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-setting-global-groups-data'] =  'qmcore/data_updater/update_qmcore_setting_global_groups/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-setting-site-groups-data'] =  'qmcore/data_updater/update_qmcore_setting_site_groups/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-system-permissions-data'] =  'qmcore/data_updater/update_qmcore_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-lang-translations-data'] =  'qmcore/data_updater/update_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-users-global-user-type-data'] =  'qmcore/data_updater/update_users_global_user_type_data/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-system-permissions-data'] =  'qmcore/data_updater/update_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-users-lang-translations-data'] =  'qmcore/data_updater/update_users_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-global-content-types'] =  'qmcore/data_updater/update_cms_global_content_types/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-template-sys'] =  'qmcore/data_updater/update_cms_template_sys/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-admin-themes'] =  'qmcore/data_updater/update_cms_admin_themes/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-content-templates'] =  'qmcore/data_updater/update_cms_content_templates/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-system-permissions'] =  'qmcore/data_updater/update_cms_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-lang-translations'] =  'qmcore/data_updater/update_cms_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-taxonomy'] =  'qmcore/data_updater/update_cms_taxonomy/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-color-schemes'] =  'qmcore/data_updater/update_cms_color_schemes/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-mailers'] =  'qmcore/data_updater/update_qmcore_mailers/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-translations'] =  'qmcore/data_updater/update_qmcore_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-components'] =  'qmcore/data_updater/update_cms_components_data/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-cms-component-setup'] =  'qmcore/data_updater/update_cms_component_setup_data/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmcore-setting-data'] =  'qmcore/data_updater/update_qmcore_setting_data/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-crm-system-permissions'] =  'qmcore/data_updater/update_crm_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-crm-lang-translations'] =  'qmcore/data_updater/update_crm_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-web-system-permissions'] =  'qmcore/data_updater/update_web_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-web-lang-translations'] =  'qmcore/data_updater/update_web_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmforms-system-permissions'] =  'qmcore/data_updater/update_qmforms_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmforms-lang-translations'] =  'qmcore/data_updater/update_qmforms_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-qmforms-form-styles'] =  'qmcore/data_updater/update_qmforms_form_styles/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-analytics-system-permissions'] =  'qmcore/data_updater/update_analytics_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-analytics-lang-translations'] =  'qmcore/data_updater/update_analytics_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update-caching-system-permissions'] =  'qmcore/data_updater/update_caching_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update_caching_lang_translations'] =  'qmcore/data_updater/update_caching_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update_notification_system_permissions'] =  'qmcore/data_updater/update_notification_system_permissions/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update_notification_notification_events'] =  'qmcore/data_updater/update_notification_events/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update_notification_notifications'] =  'qmcore/data_updater/update_notifications/$2';
$route[$langs.'/qm/site/(:any)/qmcore/update_notification_lang_translations'] =  'qmcore/data_updater/update_notification_lang_translations/$2';
$route[$langs.'/qm/site/(:any)/qmcore/translation-updates'] =  'qmcore/data_updater/translation_update/$2';
$route[$langs.'/qm/site/(:any)/qmcore/run-translation-updates/(:any)'] =  'qmcore/data_updater/run_translation_update/$2/$3';
/* Dataupdater module end */
