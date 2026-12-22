<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (empty($m_subdomain) || ! function_exists('mgv_release_notice'))
{
	return;
}

mgv_report_installation();

$available_update = mgv_release_notice();
if (is_array($available_update)):
?>
<div class="alert alert-warning mgv-admin-banner" role="status">
	<div class="mgv-admin-banner-copy"><?= htmlspecialchars(PRODUCT_NAME.' '.$available_update['version'].' is ready to install. This site is currently on version '.PRODUCT_VERSION.'.', ENT_QUOTES, 'UTF-8') ?></div>
	<div class="mgv-admin-banner-actions">
		<a href="<?= mgv_admin_url($m_subdomain, 'updates') ?>" class="btn btn-primary btn-sm">Review update</a>
	</div>
</div>
<?php
endif;

try
{
	$CI =& get_instance();
	$CI->load->library(array('product_pro_license', 'vendor_offer_catalog'));
	if ( ! $CI->product_pro_license->is_pro())
	{
		$vendor = $CI->vendor_offer_catalog->vendor();
		?>
<div class="alert alert-info mgv-admin-banner" role="status">
	<div class="mgv-admin-banner-copy">This site is on the free MGV Site edition. Core features stay available.</div>
	<div class="mgv-admin-banner-actions">
		<a href="<?= htmlspecialchars($vendor['pro_url'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener noreferrer">Upgrade to Pro</a>
		<a href="<?= mgv_admin_url($m_subdomain, 'support/tickets/new') ?>?service=managed-setup" class="btn btn-outline-primary btn-sm">Request Setup</a>
		<a href="<?= mgv_admin_url($m_subdomain, 'support/tickets/new') ?>?service=custom-quote" class="btn btn-outline-primary btn-sm">Request Quote</a>
		<a href="<?= mgv_admin_url($m_subdomain, 'license') ?>" class="btn btn-outline-secondary btn-sm">I have a license</a>
	</div>
</div>
		<?php
	}
}
catch (Exception $e)
{
	// Admin pages keep working if Pro status cannot be checked.
}
