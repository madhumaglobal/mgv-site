<style>
    td {
      width: 200px;
      height: 200px;
    }
</style>
<?php   
    $component_setup_value = 'comp_meta_value_'.$selected_language; 
   
    $component_meta_value = json_decode($component_data->{$component_setup_value},true);
    
    if (!empty($component_meta_value)) 
    {
     
        if (!empty($check_child)) 
        {
            $table_data = json_decode($component_meta_value[$check_child]['table_data'][1]);
        }
        else
        {
            $table_data = json_decode($component_meta_value['table_data']);
        }

   
        if (!empty($check_child)) 
        {
            $table_class = $component_meta_value[$check_child]['table_class'];
        }
        else
        {
            $table_class = $component_meta_value['table_class'];
        }
       
    
            if (!empty($table_data)) 
            {
                $Rows = count($table_data);
                $row = 1;
                foreach ($table_data as $key => $table_row) 
                {
                    if (!empty($table_row)) 
                    {
                        $Columns =  count((array)$table_row);
                    }
                    $row++;
                }

            }
    }


?>

<!--start - Create Table modal -->
<div class="modal-dialog modal-lg"style="width: 1500px;">
    <div class="modal-content">
        <div class="modal-header">
            <h4>
                <?php echo lang('cms_content_action_create_table_title'); ?> 
            </h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">  
            <div class="row">
                <div class="form-group col-md-8">
                </div>
                <div class="form-group col-md-4">
                    <label for="inputtable_class1"><?= lang('cms_nav_create_table_field_table_class') ?></label>
                    <select class="form-control" name="table_class" id="table_class">
                        <option value="table" <?= (!empty($table_class) && ($table_class == 'table') ? 'selected' : '' ) ?>><?php echo lang('cms_content_basic_table'); ?></option>
                        <option value="table-striped" <?= (!empty($table_class) && ($table_class == 'table-striped') ? 'selected' : '' ) ?>><?php echo lang('cms_content_striped_table'); ?></option>
                        <option value="table-bordered" <?= (!empty($table_class) && ($table_class == 'table-bordered') ? 'selected' : '' ) ?>><?php echo lang('cms_content_bordered_table'); ?></option>
                        <option value="table-hover" <?= (!empty($table_class) && ($table_class == 'table-hover') ? 'selected' : '' ) ?>><?php echo lang('cms_content_hover_table'); ?></option>
                        <option value="table-condensed" <?= (!empty($table_class) && ($table_class == 'table-condensed') ? 'selected' : '' ) ?>><?php echo lang('cms_content_condensed_table'); ?></option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12" style="overflow-y: scroll; height:400px;"> 
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="inputRows1"><?= lang('cms_nav_create_table_field_rows_name') ?></label>
                            <input type="number" class="form-control" id="row" placeholder="<?= lang('cms_nav_create_table_field_rows_name') ?>" value="<?= (!empty($Rows) ? $Rows : '' ); ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="inputColumns4"><?= lang('cms_nav_create_table_field_columns_name') ?> </label>
                            <input type="number" class="form-control" id="col" placeholder="<?= lang('cms_nav_create_table_field_columns_name') ?>" value="<?= (!empty($Columns) ? $Columns : '' ); ?>" placeholder="Columns">
                        </div>
                        <div class="form-group col-md-2" style="margin-top: 4%;">
                            <button  onclick="go()" class="btn btn-primary"> <?= lang('qmcore_create_table_btn') ?>   </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="mainTable" class="table <?= (!empty($table_class) ? $table_class : '');  ?>">
                        </table>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <button type="button"  data-dismiss="modal" aria-label="Close" onclick="create_table('<?= (!empty($table_hidden_id)  ? $table_hidden_id : '' ); ?>','<?=  (!empty($site_folder)  ? $site_folder : '' ); ?>');"  class="btn btn-primary mr-1" ><?= lang('qmcore_insert_btn') ?></button>
            </div>
        </div>
    </div>
</div>
<!--end - Create Table Modal -->
<script>
function f(x, y) {
  var rows = x,
    rowButtonNumber = y;
   
  var table = document.getElementById("mainTable");
  table.innerHTML = "";

  for (var i = 0; i < rows; i++) {
  
    // if(i == '0')
    // {  var thead = document.createElement("thead");
    //     table.appendChild(thead);
    //     var tr = document.createElement("tr");
    //     thead.appendChild(tr);
    // }
    // else
    // {
        var tbody = document.createElement("tbody");
        table.appendChild(tbody);
        var tr = document.createElement("tr");
        tbody.appendChild(tr);
    //}
   
    for (var j = 0; j < rowButtonNumber; j++) {
       
        // if(i == '0')
        // {  
        //     var td = document.createElement("th");
        //     td.innerHTML = "Col" + (j + 1);
        //     td.setAttribute("data-id","col_" + (i + 1) + (j + 1));
        //     var input = document.createElement("input");
        //     input.setAttribute("name", "" + (i + 1) + (j + 1));
        //     input.setAttribute("id", "" + (i + 1) +"_"+(j + 1));

        //    <?php 
        //     if (!empty($Rows) && !empty($Columns)) 
        //     {
        //    ?>
        //     var id= "" + (i + 1) + (j + 1);
        //     $.ajax({
        //         url: "<?php echo base_url(); ?>cms/content/table_colum_data",
        //         type:'post',
        //         dataType: 'JSON',
        //         data:{data_id : (i + 1) +"_"+(j + 1), content_component_id : '<?= $content_component_id ?>',selected_language : '<?= $selected_language ?>' , check_child : '<?= $check_child ?>'},
        //         success: function(result) 
        //         {
            
        //             $('#'+result.data_id).val(result.table_col_data);
        //         }
        //     });
        //     <?php 
        //     }
        //     ?>

        // td.appendChild(input);
           
        // }
        // else
        // {
            var td = document.createElement("td");
            td.setAttribute("data-id","col_" + (i + 1) + (j + 1));
            td.setAttribute("class","col_" + (i + 1) +"_"+(j + 1));
            if(i == '0')
            {  
                td.setAttribute("style","font-weight: 900;");
            }
            <?php 
            if (!empty($Rows) && !empty($Columns)) 
            {
           ?>
            $.ajax({
                url: "<?php echo base_url(); ?>cms/content/table_colum_data",
                type:'post',
                dataType: 'JSON',
                data:{data_id : (i + 1) +"_"+(j + 1), content_component_id : '<?= $content_component_id ?>',selected_language : '<?= $selected_language ?>' , check_child : '<?= $check_child ?>'},
                success: function(result) 
                {   
            
                    $('.col_'+result.data_id).text(result.table_col_data);
                }
            });
            <?php 
            }
            ?>
            

       // }

        tr.appendChild(td);
    }

  }

}

function go() {
  var row = document.getElementById("row").value;
  var col = document.getElementById("col").value;
  f(row, col);
  $('#mainTable').editableTableWidget();
}    



function create_table(table_hidden_id='',site_folder='')
  {

    if(table_hidden_id != ''){
        var table_id = $('#'+table_hidden_id).val();

        var arrData=[];
         
        $("#mainTable tr").each(function(index){
          
            row_number  = (index + 1);
            
                var currentRow=$(this);
                var currentRowCollength =$(this).find("td").length;

                if(currentRowCollength != 0 && currentRowCollength != '')
                {
                    var obj={};
                    for(var col_number = 1; col_number <= currentRowCollength; col_number++) 
                    {   
                        col_number_index = (col_number - 1)
                        obj[col_number] = currentRow.find("td:eq("+col_number_index+")").text();
                    
                    }
                    arrData.push(obj);
                }
                           
        });
        
        $.ajax({
            url: "<?php echo base_url(); ?>cms/content/preview_create_table/"+site_folder,
            type:'post',
            data:{table_data:JSON.stringify(arrData)},
            success: function(result) {
                $('#'+table_hidden_id).val(result);
                var table_class = $('#table_class').val();
                $('#table_class_'+table_hidden_id).val(table_class);
                
            }
        });

    }
     
  }

$(document).on('change', '#table_class', function()
{
    var table_class = $(this).val();
    $("#mainTable").removeClass();
    $("#mainTable").addClass(table_class);
    
});

</script>