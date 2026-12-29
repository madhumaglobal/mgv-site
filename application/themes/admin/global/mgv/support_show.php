<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$messages = isset($ticket['messages']) && is_array($ticket['messages']) ? $ticket['messages'] : array();
?>
<div class="main-content">
<section class="section">
	<div class="section-header">
		<h1><?= htmlspecialchars((string) (isset($ticket['subject']) ? $ticket['subject'] : 'Ticket'), ENT_QUOTES, 'UTF-8') ?></h1>
		<div class="section-header-button">
			<a class="btn btn-outline-secondary" href="<?= mgv_admin_url($m_subdomain, 'support') ?>">Back to tickets</a>
		</div>
	</div>
	<div class="section-body">
		<?php include dirname(__FILE__).'/_flash.php'; ?>
		<p class="text-muted"><?= htmlspecialchars((string) (isset($ticket['reference']) ? $ticket['reference'] : ''), ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars(str_replace('_', ' ', (string) (isset($ticket['status']) ? $ticket['status'] : 'open')), ENT_QUOTES, 'UTF-8') ?></p>
		<div class="card">
			<div class="card-header"><h4>Conversation</h4></div>
			<div class="card-body">
				<?php if ($messages === array()): ?>
					<p class="mb-0"><?= nl2br(htmlspecialchars((string) (isset($ticket['body']) ? $ticket['body'] : ''), ENT_QUOTES, 'UTF-8')) ?></p>
				<?php else: ?>
					<?php foreach ($messages as $message): if ( ! is_array($message)) continue; ?>
						<div class="mb-3">
							<?php $author = (string) (isset($message['author_name']) ? $message['author_name'] : ''); ?>
							<?php if ($author === '' OR mgv_is_vendor_name($author)): ?>
								<?= mgv_vendor_logo(24) ?>
							<?php else: ?>
								<strong><?= htmlspecialchars($author, ENT_QUOTES, 'UTF-8') ?></strong>
							<?php endif; ?>
							<div><?= nl2br(htmlspecialchars((string) (isset($message['body']) ? $message['body'] : ''), ENT_QUOTES, 'UTF-8')) ?></div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
		<?php if ((isset($ticket['status']) ? $ticket['status'] : '') !== 'closed'): ?>
		<div class="card">
			<div class="card-header"><h4>Reply</h4></div>
			<div class="card-body">
				<form method="post" action="<?= mgv_admin_url($m_subdomain, 'support/tickets/'.rawurlencode((string) (isset($ticket['id']) ? $ticket['id'] : '')).'/reply') ?>">
					<textarea class="form-control mb-3" name="body" rows="4" required minlength="2"></textarea>
					<button type="submit" class="btn btn-primary">Send reply</button>
				</form>
			</div>
		</div>
		<?php endif; ?>
	</div>
</section>
</div>
