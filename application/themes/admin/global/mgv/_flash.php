<?php
$flash = $this->session->flashdata('mgv_flash');
if (is_array($flash) && ! empty($flash['message'])):
	$type = ! empty($flash['type']) ? $flash['type'] : 'info';
?>
<div class="alert alert-<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
