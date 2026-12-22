<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Contact Form Submissions</h4>
            </div>
            <div class="card-body p-2">
              <table class="table table-bordered wp-list-table widefat striped">
                <thead>
                  <tr>
                    <th>Form</th>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Mail</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                <?php if (!empty($submissions)) { foreach ($submissions as $submission) {
                  $data = json_decode($submission->submitted_data, true);
                  if (!is_array($data)) { $data = array(); }
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars(!empty($form_titles[$submission->form_id]) ? $form_titles[$submission->form_id] : 'Contact Form'); ?></td>
                    <td><?php echo htmlspecialchars(!empty($data['your-email']) ? $data['your-email'] : (!empty($data['your-name']) ? $data['your-name'] : '')); ?></td>
                    <td><?php echo htmlspecialchars(!empty($data['your-subject']) ? $data['your-subject'] : ''); ?></td>
                    <td><?php echo htmlspecialchars($submission->mail_status); ?></td>
                    <td><?php echo htmlspecialchars($submission->created_at); ?></td>
                  </tr>
                  <tr>
                    <td colspan="5"><pre class="mgv-cf7-submission-body"><?php
                      $lines = array();
                      foreach ($data as $field => $value) {
                        $lines[] = $field.': '.$value;
                      }
                      echo htmlspecialchars(!empty($lines) ? implode("\n", $lines) : '');
                    ?></pre></td>
                  </tr>
                <?php } } else { ?>
                  <tr class="no-items"><td colspan="5">No submissions yet.</td></tr>
                <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
