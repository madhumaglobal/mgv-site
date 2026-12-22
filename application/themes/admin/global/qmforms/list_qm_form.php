<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Contact Forms
                <a href="<?php echo mgv_contact_form_admin_url($m_subdomain, 'form/add-new'); ?>" class="page-title-action">Add New</a>
              </h4>
            </div>
            <div class="card-body p-2">
              <div class="tablenav top">
                <form method="post" action="<?php echo mgv_contact_form_admin_url($m_subdomain); ?>" class="search-box">
                  <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="Search Contact Forms">
                  <button class="button" type="submit">Search Contact Forms</button>
                </form>
              </div>
              <table class="table table-bordered wp-list-table widefat striped">
                <thead>
                  <tr>
                    <th class="column-title">Title</th>
                    <th class="column-shortcode">Shortcode</th>
                    <th class="column-date">Date</th>
                  </tr>
                </thead>
                <tbody>
                <?php if (!empty($qm_forms_data)) { foreach ($qm_forms_data as $qm_form_data) { ?>
                  <tr>
                    <td class="column-title">
                      <strong>
                        <a class="row-title" href="<?php echo mgv_contact_form_admin_url($m_subdomain, 'form/edit/'.$qm_form_data->id); ?>">
                          <?php echo htmlspecialchars(!empty($qm_form_data->title) ? $qm_form_data->title : '(no title)'); ?>
                        </a>
                      </strong>
                      <div class="table-links row-actions">
                        <span class="edit"><a href="<?php echo mgv_contact_form_admin_url($m_subdomain, 'form/edit/'.$qm_form_data->id); ?>">Edit</a></span>
                      </div>
                    </td>
                    <td class="column-shortcode">
                      <code class="mgv-cf7-shortcode" title="Click to copy"><?php echo htmlspecialchars(mgv_contact_form_shortcode($qm_form_data)); ?></code>
                    </td>
                    <td class="column-date">
                      <?php echo !empty($qm_form_data->created_at) ? htmlspecialchars($qm_form_data->created_at) : ''; ?>
                    </td>
                  </tr>
                <?php } } else { ?>
                  <tr class="no-items">
                    <td colspan="3">No contact forms found.</td>
                  </tr>
                <?php } ?>
                </tbody>
              </table>
              <div class="tablenav bottom">
                <div class="tablenav-pages"><?php echo $links; ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<script>
document.querySelectorAll('.mgv-cf7-shortcode').forEach(function (el) {
  el.addEventListener('click', function () {
    var text = el.textContent;
    if (navigator.clipboard) {
      navigator.clipboard.writeText(text);
    }
    el.setAttribute('title', 'Copied');
  });
});
</script>
