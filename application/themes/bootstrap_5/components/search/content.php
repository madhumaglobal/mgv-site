<style>
    .searchTerm {
    border: 1px solid #F4F4F4;
    background: #FFF;
    border-right: none;
    padding: 5px;
    height: 36px;
    border-radius: 5px 0 0 5px;
    outline: none
    }
    .searchButton {
    width: 40px;
    height: 36px;
    border: 1px solid #F4F4F4;
    background: #F4F4F4;
    text-align: center;
    color: #000;
    border-radius: 0 5px 5px 0;
    cursor: pointer;
    font-size: 20px
}
</style>
<?php 
$content_types_data = $this->web_setting_model->getContentTypes($page_details->site_id);
?>
<select class="form-control" name="globalsearch_content_type_key" id="globalsearch_content_type_key">
    <?php 
        if (!empty($content_types_data)) {
        foreach ($content_types_data as $content_type_data) 
        { ?>
            <option value="<?= $content_type_data->content_type_key; ?>"><?php echo (!empty($content_type_data->content_type) ? lang($content_type_data->content_type) : '' ); ?></option>
    <?php }
        } ?>
</select>
<form autocomplete="off" id="globalsearchform" method="post" action="<?=base_url()?>sell/camera">   
    <div class="search">
        <input type="text" class="searchTerm width500 bg-gray paddingleft15" id="globalsearchDevice" name="globalsearchDevice" autocomplete="off" placeholder="Search For Content...">
        <button type="submit" class="searchButton" disabled>
        <i class="mdi mdi-magnify weight500"></i>
        </button>
    </div>
</form>
    

