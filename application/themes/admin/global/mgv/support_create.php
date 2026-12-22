<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="main-content">
<section class="section">
	<div class="section-header"><h1>New ticket</h1></div>
	<div class="section-body">
		<?php include dirname(__FILE__).'/_flash.php'; ?>
		<div class="card">
			<div class="card-body">
				<form method="post" action="<?= mgv_admin_url($m_subdomain, 'support/tickets') ?>">
					<?php if ( ! empty($service['slug'])): ?>
						<input type="hidden" name="service" value="<?= htmlspecialchars($service['slug'], ENT_QUOTES, 'UTF-8') ?>">
					<?php endif; ?>
					<div class="form-group">
						<label for="subject">Subject</label>
						<input class="form-control" id="subject" name="subject" required maxlength="150" value="<?= htmlspecialchars(isset($prefill_subject) ? $prefill_subject : '', ENT_QUOTES, 'UTF-8') ?>">
					</div>
					<div class="form-group">
						<label for="body">Message</label>
						<textarea class="form-control" id="body" name="body" rows="6" required minlength="10"><?= htmlspecialchars(isset($prefill_body) ? $prefill_body : '', ENT_QUOTES, 'UTF-8') ?></textarea>
					</div>
					<button type="submit" class="btn btn-primary">Create ticket</button>
					<a class="btn btn-outline-secondary" href="<?= mgv_admin_url($m_subdomain, 'support') ?>">Cancel</a>
				</form>
			</div>
		</div>
	</div>
</section>
</div>
