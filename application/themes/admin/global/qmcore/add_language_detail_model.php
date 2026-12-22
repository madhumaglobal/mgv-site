<div class="modal-dialog modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header">
          <h5 class="modal-title" id="languageModal"><?php echo lang('qmcore_languages_add_new_popup_title'); ?></h5>
          <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/setting/languages'); ?>">
          <span aria-hidden="true">&times;</span>
          </a>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
              <thead>
                  <tr>
                    <th style="width: 10%;" >#</th>
                    <th style="width: 35%;" ><?php echo lang('qmcore_languages_field_lang_code'); ?></th>
                    <th style="width: 55%;" ><?php echo lang('qmcore_languages_field_lang'); ?></th>
                  </tr>
              </thead>
              <tbody>
              <?php
              if (!empty($language_all_data)) {

         
                $x=1;
                foreach ($language_all_data as $language_data) {

                    $check_language = $this->db->where('site_id',$site_details->id)->where('language_code',$language_data['language_code'])->get('site_languages')->row();
                    ?>
                <tr>
                    <td>
                        <div class="pretty p-switch">
                            <input type="checkbox" name="status" <?php echo (!empty($check_language) ? 'checked' : ''); ?> onchange="add_remove_language('<?php echo $language_data['language_code'];  ?>');" data-language_name="<?= $language_data['language_name'];  ?>" data-country_code="<?= $language_data['country_code'];  ?>" id="language_status<?php echo $language_data['language_code'];  ?>"/>
                            <div class="state p-primary">
                            <label></label>
                            </div>
                        </div>
                    </td>
                    <td>
                      <?php echo $language_data['language_code']; ?>
                    </td>
                    <td>
                      <?php echo $language_data['language_name']; ?>
                    </td>
                </tr>
            <?php $x++; 
                } 
            } 
            ?>
            </tbody>
        </table>
      </div>
    </div>
  </div>


  <script type="text/javascript">
    function add_remove_language(language_code)
    {

            if(!$('input:checkbox#language_status'+language_code).is(':checked')){
            var status = 0;
            }else{
            var status = 1;
            }
            var language_name = $('input:checkbox#language_status'+language_code).data('language_name');
            var country_code = $('input:checkbox#language_status'+language_code).data('country_code');

            $.ajax({
                url: '<?php echo base_url().get_lang(); ?>/qmcore/language/add_language/'+ language_code +'/<?php echo $site_details->id; ?>/'+ status,
                type: 'post',
                dataType: 'JSON',
                data: { language_name:language_name,country_code:country_code},
                success: function (data)
                {

                    if (data.status == 400)
                    {
                        error_message(data.msg, data.msg_type, "");
                    }
                    if (data.status == 401)
                    {
                        error_message(data.msg, data.msg_type, data.url);
                    }
                    if (data.status == 200)
                    {
                        success_message(data.msg, data.msg_type);
                    }
                    if (data.status == 201)
                    {
                        var r_url = data.url;

                        success_message(data.msg, data.msg_type, 1, r_url);
                    }
                }
            });
        }
    </script>