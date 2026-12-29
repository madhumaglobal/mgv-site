<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="main-content">
<section class="section">
	<div class="section-header">
		<h1>Support</h1>
		<div class="section-header-button">
			<a class="btn btn-primary" href="<?= mgv_admin_url($m_subdomain, 'support/tickets/new') ?>">New ticket</a>
		</div>
	</div>
	<div class="section-body">
		<?php include dirname(__FILE__).'/_flash.php'; ?>
		<div class="card">
			<div class="card-body d-flex justify-content-between align-items-center">
				<div class="d-flex align-items-center">
					<span class="mr-3 d-inline-flex"><?= mgv_vendor_logo() ?></span>
					<div>
						<div class="text-muted">Signed in as</div>
						<strong><?= htmlspecialchars($account['name'], ENT_QUOTES, 'UTF-8') ?></strong>
						<?php if ( ! empty($account['email'])): ?><div class="text-muted"><?= htmlspecialchars($account['email'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
					</div>
				</div>
				<form method="post" action="<?= mgv_admin_url($m_subdomain, 'support/logout') ?>">
					<button type="submit" class="btn btn-outline-secondary btn-sm">Sign out</button>
				</form>
			</div>
		</div>
		<?php include dirname(__FILE__).'/support_services.php'; ?>
		<?php if (is_string($load_error) && $load_error !== ''): ?>
			<div class="alert alert-warning"><?= htmlspecialchars($load_error, ENT_QUOTES, 'UTF-8') ?></div>
		<?php endif; ?>
		<div class="card">
			<div class="card-header"><h4>Your tickets</h4></div>
			<div class="card-body p-0">
				<?php if ($tickets === array()): ?>
					<p class="p-3 mb-0 text-muted">No tickets yet. Create one to get help for this site.</p>
				<?php else: ?>
					<div class="table-responsive">
						<table class="table mb-0">
							<thead><tr><th>Ticket</th><th>Status</th></tr></thead>
							<tbody>
							<?php foreach ($tickets as $ticket): ?>
								<tr>
									<td>
										<a href="<?= mgv_admin_url($m_subdomain, 'support/tickets/'.rawurlencode((string) (isset($ticket['id']) ? $ticket['id'] : ''))) ?>"><?= htmlspecialchars((string) (isset($ticket['subject']) ? $ticket['subject'] : 'Ticket'), ENT_QUOTES, 'UTF-8') ?></a>
										<div class="text-muted"><?= htmlspecialchars((string) (isset($ticket['reference']) ? $ticket['reference'] : ''), ENT_QUOTES, 'UTF-8') ?></div>
									</td>
									<td><?= htmlspecialchars(str_replace('_', ' ', (string) (isset($ticket['status']) ? $ticket['status'] : 'open')), ENT_QUOTES, 'UTF-8') ?></td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
</div>
