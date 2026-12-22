<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="main-content">
<section class="section">
	<div class="section-header"><h1>Support</h1></div>
	<div class="section-body">
		<?php include dirname(__FILE__).'/_flash.php'; ?>
		<div class="card" id="connect-account">
			<div class="card-body">
				<p>Tickets belong to your <?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?> account. This site keeps working if Madhuma Global is unavailable.</p>
				<p class="mb-0">
					<a class="btn btn-primary" href="<?= htmlspecialchars($vendor['login_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Sign in with <?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?></a>
					<a class="btn btn-outline-primary" href="<?= htmlspecialchars($vendor['tickets_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Open my tickets</a>
				</p>
			</div>
		</div>
		<?php include dirname(__FILE__).'/support_services.php'; ?>
	</div>
</section>
</div>
