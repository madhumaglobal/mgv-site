<?php
  $is_new = empty($edit_data);
  $form_id = $is_new ? 0 : (int) $edit_data->id;
  $title = $is_new ? '' : $edit_data->title;
  $template = $is_new ? mgv_contact_form_default_template() : (!empty($edit_data->form_template) ? $edit_data->form_template : mgv_contact_form_default_template());
  $mail = mgv_contact_form_default_mail($title !== '' ? $title : 'Contact Form');
  $messages = $is_new ? mgv_contact_form_default_messages() : mgv_contact_form_messages($edit_data);
  $save_url = $is_new ? mgv_contact_form_admin_url($m_subdomain, 'form/add-new') : mgv_contact_form_admin_url($m_subdomain, 'form/edit/'.$form_id);
?>
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="mgv-cf7-admin">
        <div class="mgv-cf7-admin-head">
          <h1><?php echo $is_new ? 'Add New Contact Form' : 'Edit Contact Form'; ?></h1>
          <?php if (!$is_new) { ?>
            <p class="mgv-cf7-shortcode-box">
              Copy this shortcode and paste it into a page, post, or text widget:
              <input type="text" readonly value="<?php echo htmlspecialchars(mgv_contact_form_shortcode($edit_data)); ?>" onclick="this.select();">
            </p>
          <?php } ?>
        </div>

        <form method="post" action="<?php echo $save_url; ?>" id="mgv-cf7-admin-form">
          <p class="mgv-cf7-title-row">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($title); ?>" required>
          </p>

          <div class="mgv-cf7-tabs" role="tablist">
            <button type="button" class="active" data-tab="form">Form</button>
            <button type="button" data-tab="mail">Mail</button>
            <button type="button" data-tab="messages">Messages</button>
            <button type="button" data-tab="additional">Additional Settings</button>
          </div>

          <div class="mgv-cf7-panel active" id="tab-form">
            <div class="mgv-cf7-tag-buttons">
              <button type="button" data-tag="text">text</button>
              <button type="button" data-tag="email">email</button>
              <button type="button" data-tag="url">URL</button>
              <button type="button" data-tag="tel">tel</button>
              <button type="button" data-tag="number">number</button>
              <button type="button" data-tag="date">date</button>
              <button type="button" data-tag="textarea">text area</button>
              <button type="button" data-tag="select">drop-down menu</button>
              <button type="button" data-tag="checkbox">checkboxes</button>
              <button type="button" data-tag="radio">radio buttons</button>
              <button type="button" data-tag="acceptance">acceptance</button>
              <button type="button" data-tag="quiz">quiz</button>
              <button type="button" data-tag="file">file</button>
              <button type="button" data-tag="submit">submit</button>
            </div>
            <p>You can edit the form template here. Use form-tags like <code>[text* your-name]</code>. An asterisk marks a required field.</p>
            <textarea name="form_template" id="form_template" rows="16"><?php echo htmlspecialchars($template); ?></textarea>
          </div>

          <div class="mgv-cf7-panel" id="tab-mail">
            <table class="mgv-cf7-mail-table">
              <tr>
                <th><label for="email_id">To</label></th>
                <td><input type="text" name="email_id" id="email_id" value="<?php echo htmlspecialchars($is_new ? '' : (string) $edit_data->email_id); ?>" placeholder="admin@example.com"></td>
              </tr>
              <tr>
                <th><label for="mail_from">From</label></th>
                <td><input type="text" name="mail_from" id="mail_from" value="<?php echo htmlspecialchars($is_new ? $mail['mail_from'] : (string) $edit_data->mail_from); ?>"></td>
              </tr>
              <tr>
                <th><label for="email_subject">Subject</label></th>
                <td><input type="text" name="email_subject" id="email_subject" value="<?php echo htmlspecialchars($is_new ? $mail['email_subject'] : (string) $edit_data->email_subject); ?>"></td>
              </tr>
              <tr>
                <th><label for="cc_email">Cc</label></th>
                <td><input type="text" name="cc_email" id="cc_email" value="<?php echo htmlspecialchars($is_new ? '' : (string) $edit_data->cc_email); ?>"></td>
              </tr>
              <tr>
                <th><label for="bcc_email">Bcc</label></th>
                <td><input type="text" name="bcc_email" id="bcc_email" value="<?php echo htmlspecialchars($is_new ? '' : (string) $edit_data->bcc_email); ?>"></td>
              </tr>
              <tr>
                <th><label for="email_body">Message body</label></th>
                <td>
                  <textarea name="email_body" id="email_body" rows="12"><?php echo htmlspecialchars($is_new ? $mail['email_body'] : (string) $edit_data->email_body); ?></textarea>
                  <p class="description">Use mail-tags such as <code>[your-name]</code>, <code>[your-email]</code>, <code>[your-subject]</code>, <code>[your-message]</code>, <code>[_site_title]</code>.</p>
                </td>
              </tr>
            </table>
          </div>

          <div class="mgv-cf7-panel" id="tab-messages">
            <?php foreach ($messages as $key => $value) { ?>
              <p class="mgv-cf7-message-row">
                <label for="msg_<?php echo htmlspecialchars($key); ?>"><?php echo htmlspecialchars(str_replace('_', ' ', $key)); ?></label>
                <input type="text" name="messages[<?php echo htmlspecialchars($key); ?>]" id="msg_<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
              </p>
            <?php } ?>
          </div>

          <div class="mgv-cf7-panel" id="tab-additional">
            <p>You can add customization code here. Example: <code>skip_mail: on</code> stores the message without sending email.</p>
            <textarea name="additional_settings" rows="10"><?php echo htmlspecialchars($is_new ? '' : (string) $edit_data->additional_settings); ?></textarea>
          </div>

          <p class="mgv-cf7-save">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="<?php echo mgv_contact_form_admin_url($m_subdomain); ?>">Contact Forms</a>
          </p>
        </form>
      </div>
    </div>
  </section>
</div>
<script>
(function () {
  var tabs = document.querySelectorAll('.mgv-cf7-tabs button');
  var panels = document.querySelectorAll('.mgv-cf7-panel');
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      tabs.forEach(function (item) { item.classList.remove('active'); });
      panels.forEach(function (panel) { panel.classList.remove('active'); });
      tab.classList.add('active');
      document.getElementById('tab-' + tab.getAttribute('data-tab')).classList.add('active');
    });
  });

  var template = document.getElementById('form_template');
  document.querySelectorAll('.mgv-cf7-tag-buttons button').forEach(function (button) {
    button.addEventListener('click', function () {
      var type = button.getAttribute('data-tag');
      var snippet = '[' + type + ' ' + type.replace(/[^a-z]/g, '') + '-1]';
      if (type === 'submit') snippet = '[submit "Send"]';
      if (type === 'email') snippet = '[email* your-email]';
      if (type === 'textarea') snippet = '[textarea your-message]';
      if (type === 'select') snippet = '[select menu-1 "Option 1" "Option 2"]';
      if (type === 'checkbox') snippet = '[checkbox checkbox-1 "Option 1" "Option 2"]';
      if (type === 'radio') snippet = '[radio radio-1 "Option 1" "Option 2"]';
      if (type === 'acceptance') snippet = '[acceptance acceptance-1]';
      if (type === 'quiz') snippet = '[quiz quiz-1 "1 + 1 = ?|2"]';
      var start = template.selectionStart;
      var end = template.selectionEnd;
      template.value = template.value.slice(0, start) + snippet + template.value.slice(end);
      template.focus();
      template.selectionStart = template.selectionEnd = start + snippet.length;
    });
  });
})();
</script>
