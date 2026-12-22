<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$request_href = function ($slug) use ($signed_in, $m_subdomain) {
	if (empty($signed_in))
	{
		return mgv_admin_url($m_subdomain, 'support').'#connect-account';
	}

	return mgv_admin_url($m_subdomain, 'support/tickets/new').'?service='.rawurlencode($slug);
};
?>
<div class="card">
	<div class="card-header"><h4>MGV Site plans</h4></div>
	<div class="card-body">
		<?php foreach ($plans as $plan): ?>
			<?php
			$href = $plan['slug'] === 'upgrade-pro' ? $plan['href'] : $request_href($plan['slug']);
			$external = $plan['slug'] === 'upgrade-pro';
			?>
			<div class="mb-3">
				<?php if ($plan['slug'] === 'upgrade-pro' && ! empty($is_pro)): ?>
					<strong><?= htmlspecialchars($plan['name'], ENT_QUOTES, 'UTF-8') ?></strong>
					<div class="text-muted">Pro is already active on this site.</div>
					<a href="<?= mgv_admin_url($m_subdomain, 'license') ?>">View license</a>
				<?php else: ?>
					<a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"<?= $external ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
						<strong><?= htmlspecialchars($plan['name'], ENT_QUOTES, 'UTF-8') ?></strong>
					</a>
					<div class="text-muted"><?= htmlspecialchars($plan['summary'], ENT_QUOTES, 'UTF-8') ?></div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
<div class="card">
	<div class="card-header"><h4>Service requests</h4></div>
	<div class="card-body">
		<p class="text-muted">Choose a service to start a ticket. Madhuma Global will reply on that ticket.</p>
		<?php foreach ($services as $item): ?>
			<?php if (in_array($item['slug'], array('managed-setup', 'custom-quote'), TRUE)) continue; ?>
			<div class="mb-3">
				<a href="<?= htmlspecialchars($request_href($item['slug']), ENT_QUOTES, 'UTF-8') ?>"><strong><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></strong></a>
				<div class="text-muted"><?= htmlspecialchars($item['summary'], ENT_QUOTES, 'UTF-8') ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
