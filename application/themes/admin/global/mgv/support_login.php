<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="main-content">
<section class="section">
	<div class="section-header"><h1>Support</h1></div>
	<div class="section-body">
		<?php include dirname(__FILE__).'/_flash.php'; ?>
		<div class="card" id="connect-account">
			<div class="card-header"><h4>Connect Madhuma Global</h4></div>
			<div class="card-body">
				<p>Tickets belong to your <?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?> account. After you sign in, you can request a service, open a ticket, and follow its progress here.</p>
				<form method="post" action="<?= mgv_admin_url($m_subdomain, 'support/connect') ?>" class="mb-4">
					<button type="submit" class="btn btn-primary">Sign in with <?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?></button>
				</form>
				<form method="post" action="<?= mgv_admin_url($m_subdomain, 'support/login') ?>">
					<div class="form-group">
						<label for="email">Madhuma Global login email</label>
						<input class="form-control" type="email" id="email" name="email" required maxlength="191">
					</div>
					<div class="form-group">
						<label for="password">Password</label>
						<input class="form-control" type="password" id="password" name="password" required maxlength="200">
					</div>
					<button type="submit" class="btn btn-outline-primary">Sign in</button>
				</form>
			</div>
		</div>
		<?php include dirname(__FILE__).'/support_services.php'; ?>
	</div>
</section>
</div>
