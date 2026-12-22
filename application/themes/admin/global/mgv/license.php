<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="main-content">
<section class="section">
	<div class="section-header">
		<h1>Pro license</h1>
	</div>
	<div class="section-body">
		<?php include dirname(__FILE__).'/_flash.php'; ?>
		<div class="card">
			<div class="card-header">
				<h4>Activate a Pro license for this site. Free MGV Site features stay available either way.</h4>
			</div>
			<div class="card-body">
				<?php if ($is_pro): ?>
					<p>This site is on MGV Site Pro<?= $prefix !== '' ? ' · '.htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8') : '' ?>.</p>
					<?php if (is_string($expires_at) && $expires_at !== ''): ?>
						<p class="text-muted">License valid until <?= htmlspecialchars($expires_at, ENT_QUOTES, 'UTF-8') ?>.</p>
					<?php endif; ?>
					<form method="post" action="<?= mgv_admin_url($m_subdomain, 'license/remove') ?>">
						<button type="submit" class="btn btn-outline-secondary">Remove license from this site</button>
					</form>
				<?php else: ?>
					<p>Ask for Pro on <?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?>, then paste the license key here.</p>
					<p><a href="<?= htmlspecialchars($vendor['pro_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Open the MGV Site product page</a></p>
					<?php if ( ! $can_encrypt): ?>
						<div class="alert alert-warning">Set an encryption key before storing a license key.</div>
					<?php endif; ?>
					<form method="post" action="<?= mgv_admin_url($m_subdomain, 'license/activate') ?>">
						<div class="form-group">
							<label for="license-key">Pro license key</label>
							<input class="form-control" id="license-key" name="license_key" maxlength="191" required autocomplete="off">
						</div>
						<button type="submit" class="btn btn-primary"<?= $can_encrypt ? '' : ' disabled' ?>>Activate Pro</button>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
</div>
