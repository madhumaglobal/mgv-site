<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="main-content">
<section class="section">
	<div class="section-header">
		<h1>Updates</h1>
	</div>
	<div class="section-body">
		<?php include dirname(__FILE__).'/_flash.php'; ?>
		<div class="card">
			<div class="card-header">
				<h4><?= $available_update === NULL ? 'This site is running the latest release.' : htmlspecialchars(PRODUCT_NAME.' '.$available_update['version'].' is ready to install.', ENT_QUOTES, 'UTF-8') ?></h4>
			</div>
			<div class="card-body">
				<?php if ($available_update === NULL): ?>
					<p>Version <strong><?= htmlspecialchars($installed_version, ENT_QUOTES, 'UTF-8') ?></strong> is the latest known release.</p>
					<p class="text-muted mb-0">A check runs once a day. Use Check again to look now.</p>
				<?php else: ?>
					<p>Currently installed: <strong><?= htmlspecialchars($installed_version, ENT_QUOTES, 'UTF-8') ?></strong></p>
					<p>Update now saves a backup, installs <?= htmlspecialchars($available_update['version'], ENT_QUOTES, 'UTF-8') ?>, and runs the database updates. If the update does not finish, the backup is restored.</p>
					<?php if ($available_update['notes'] !== ''): ?>
						<p><?= htmlspecialchars($available_update['notes'], ENT_QUOTES, 'UTF-8') ?></p>
					<?php endif; ?>
					<p class="text-muted mb-0">Your database settings and uploaded files stay in place. Leave this page open until the update finishes.</p>
				<?php endif; ?>
			</div>
			<div class="card-footer text-right">
				<?php if ($available_update !== NULL): ?>
					<form method="post" action="<?= mgv_admin_url($m_subdomain, 'updates/install') ?>" class="d-inline" onsubmit="return confirm('Update this site now? A backup is saved first.');">
						<button type="submit" class="btn btn-primary">Update now</button>
					</form>
				<?php endif; ?>
				<form method="post" action="<?= mgv_admin_url($m_subdomain, 'updates/check') ?>" class="d-inline">
					<button type="submit" class="btn btn-outline-primary">Check again</button>
				</form>
			</div>
		</div>
	</div>
</section>
</div>
