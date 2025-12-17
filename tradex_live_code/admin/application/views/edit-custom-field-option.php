
<!-- Container fluid  -->
<div class="page-content container-fluid">
<form class="form-horizontal r-separator" id="custom-fields" method="post" action="<?php echo SITE_URL;?>update-custom-fields-option" enctype="multipart/form-data">
    <div class="col-md-12 single-note-item all-category">
        <div class="response"></div>
        <div class="card card-body">
            <span class="side-stick"></span><!--
            <h4 class="note-title text-center" data-noteHeading="Custom Field Option">Custom Field Option</h4><br/>
            -->
            <div class="note-content">
                           <?php  //print_r($field); die; ?>
                                <div class="">
                                    <div class="form-group row align-items-center mb-0">
                                        <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Category</label>
                                        <div class="col-9 border-left pb-2 pt-2">
                                            <select class="form-control" id="selCategory" name="selCategory1" required>
                                                <option value="">Select Option</option>
                                                <?php $checked = ($field->is_required == 'Yes')?'checked':'';
                                                    $sql = "SELECT * FROM category";
                                                    $res = $this->db->query($sql);
                                                    $data['category'] = $res->result_array();
                                                    $category = $data['category'];

                                                    foreach($category as $row1)
                                                    {
                                                        $category_id = $row1["category_id"];
                                                        $category_name = $row1["name"];
                                                        $selected = ($field->category_id == $category_id)?'selected':'';
                                                        echo "<option value='$category_id' $selected>$category_name</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-0">
                                        <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Sub Category</label>
                                        <div class="col-9 border-left pb-2 pt-2">
                                            <select class="form-control" id="selSubCategory" name="selSubCategory1" required>
                                                <option value="">Select Sub-category</option>	
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-0">
                                        <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Field Name</label>
                                        <div class="col-9 border-left pb-2 pt-2">
                                            <input type="text" class="form-control" id="texFieldName" value="<?php echo $field->name; ?>" name="texFieldName1" value="<?=set_value('texFieldName1');?>" placeholder="Field Name" required>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-0">
                                        <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Required</label>
                                        <div class="col-9 border-left pb-2 pt-2">
                                            <label class="btn btn-info">
                                                <div class="custom-control custom-checkbox mr-sm-2">
                                                    <input type="checkbox" class="custom-control-input" id="checkbox1" <?=$checked;?> value="Yes" name="cheRequest">
                                                    <label class="custom-control-label" for="checkbox1" >Yes/No</label>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-0">
                                        <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Order</label>
                                        <div class="col-9 border-left pb-2 pt-2">
                                            <input type="number" class="form-control" id="field_order" name="field_order1" placeholder="Order" max="99999" value="<?=($field->field_order)?$field->field_order:1; ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-0">
                                        <label for="selType" class="col-3 text-right control-label col-form-label">Type</label>
                                        <div class="col-9 border-left pb-2 pt-2">
                                            <select class="form-control" id="selType" name="selType" required>
                                                <option value="text" <?=($field->field_type == "text")?'selected':'';?> >Text</option>
                                                <!--<option value="textarea" <?=($field->field_type == "textarea")?'selected':'';?> >Textarea</option>-->
                                                <option value="number" <?=($field->field_type == "number")?'selected':'';?> >Number</option>
                                                <option value="checkbox" <?=($field->field_type == "checkbox")?'selected':'';?> >Checkbox</option>
                                                <option value="radio" <?=($field->field_type == "radio")?'selected':'';?> >Radio Button</option>
                                                <option value="dropdown" <?=($field->field_type == "dropdown")?'selected':'';?> >Drop Down</option>
                                                <option value="date" <?=($field->field_type == "date")?'selected':'';?> >Date</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center mb-0">
                                        <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Dependency Field</label>
                                        <div class="col-9 border-left pb-2 pt-2">
                                            <select class="form-control" id="dependency_id" name="parent_id">
                                                <option value="0">None</option>
                                                <?php
                                                $custom_dropdowns = $this->Common_model->get_data('custom_fields', ['field_type' => 'dropdown', 'status' => 1], ['field_id', 'name']);
                                                foreach($custom_dropdowns as $row)
                                                {
                                                    $selected = ($row['field_id'] == $field->parent_id)?'selected':'';
                                                    echo '<option value="'.$row['field_id'].'" '.$selected.' > '.$row['name'].' </option>';
                                                }?>
                                            </select>
                                               <input type="hidden" class="form-control" id="hidId"  name="hidId1" value="<?php echo $field->field_id; ?>">
                                        </div>
                                    </div>
                                </div> 
            </div>

        </div>
    </div>
    <div class="row fieldType">
    <?php  if ($field->field_type == "checkbox" || $field->field_type == "radio" || $field->field_type == "dropdown"): ?>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-center">Options</h4>
                        <input type="hidden" class="form-control" id="hidId"  name="hidId1" value="<?php echo $field->field_id; ?>">
                        <div class="">
                            <div class="box" style="border-top-color:#00a65a;">
                                <div class="table-responsive">

                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="form-group" id="dependency-show">
                                        <label>Select Dependency Option</label>
                                        <select class="form-control" id="dependency_options" name="dependency_parent_id" >
                                            <option value="0">Dependency Option</option>
                                            <?php if($field_options){
                                                foreach($field_options as $row)
                                                {
                                                    $id = $row["id"];
                                                    $option_name = $row["field_option"];
                                                    $selected = ($id == $custom_fields_option[0]['parent_id'])?'selected':'';
                                                    echo '<option value="'.$id.'" '.$selected.'>'.$option_name.'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                <table class="table table-bordered table-hover option-table" style="border:1px solid #85908b;">
                                    <thead>
                                        <tr>
                                            <th><label>Add Options</label></th>

                                           <th>Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if($custom_fields_option){ foreach($custom_fields_option as $field_option){ ?>
                                        <tr>
                                            <td>
                                                <input class="form-control" name="option[]" type="text" value="<?=$field_option['field_option'];?>" placeholder="Option" required />
                                            </td>
                                            <td>
                                                <input type="hidden" value="<?=$field_option['id'];?>" name="optionid[]">
                                                <button class="btn btn-danger btn-remove2" type="button">
                                                    <i class="ti-close"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php } } else{ ?>
                                        <tr>
                                            <td><input class="form-control" name="option[]" type="text" placeholder="Option" required /></td>
                                            <td>
                                                <button class="btn btn-danger btn-remove2" type="button">
                                                    <i class="ti-close"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>

                                <button class="btn btn-success btn-add2" type="button">
                                   <i class="glyphicon glyphicon-plus gs"></i> 
                                   <b> Add Option</b>
                                </button>

                                    </div>
                                    <!-- /.box-body -->
                                </div><br/>
                                  <!-- /.box -->
                            </div>
                        </div>
                </div>
            </div>
        </div>
    <?php endif; ?>	
    </div>
    <div class="row">
        <div class="col-md-12 mb-3">
            <div class="form-group">
                <button class="btn btn-success waves-effect waves-light pull-right custom-update" type="submit">Update</button>
            </div>
        </div>
    </div>
</form>
</div>
<script src="<?php echo assets_url(); ?>form-validation/category_by_subcategory.js"></script>
<script type='text/javascript' src="https://github.com/niklasvh/html2canvas/releases/download/0.4.1/html2canvas.js"></script>
<script>

$(document).ready(function() {
    var rowCount = $('.option-table >tbody:last >tr').length;
    if(rowCount == 1) {
        document.getElementsByClassName('btn-remove2')[0].disabled = true;
    }
    $(".btn-add2").click(function(e){
    //$(document).on('click', '.btn-add2', function(e) {
        e.preventDefault();
        var controlForm = $(this).closest('.box-body').find('.option-table');
        var currentEntry = $(this).closest('.box-body').find('.option-table>tbody>tr:last');
        var newEntry = $(currentEntry.clone()).appendTo(controlForm);
        newEntry.find('input').val(''); //Remove the Data - as it is cloned from the above
        var rowCount = $(this).closest('.box-body').find('.option-table >tbody:last >tr').length;
        if(rowCount > 1) {
            var removeButtons = document.getElementsByClassName('btn-remove2');
            for(var i = 0; i < removeButtons.length; i++) {
                removeButtons.item(i).disabled = false;
            }
        }
         
    });
    //$(".btn-remove2").click(function(e){
    $(document).on('click', '.btn-remove2', function(e){
        $(this).parents('tr:first').remove();
        var rowCount = $(this).closest('.box-body').find('.option-table >tbody:last >tr').length;
        if(rowCount == 1) {
            document.getElementsByClassName('btn-remove2')[0].disabled = true;
        }
        e.preventDefault();
        return false;
    }); 
});
    
$(document).ready(function() {
    var category_id = $('#selCategory').val();
    if(category_id != '')
    {
      $.ajax({
          url: SITE_URL + 'get_subcategorys_by_categoryid',
          method:"POST",
          data:{category_id:category_id},
          success:function(data)
          {	
              var subCategory = <?=$field->sub_category_id;?>;
              $('#selSubCategory').html(data);
              $('#selSubCategory').val(subCategory).attr('selected','selected');
          }
	   });
    }
});
$(document).ready(function() {
    var selType = $('#selType').val();
    if(selType != '' && (selType == 'checkbox' || selType == 'radio' || selType == 'dropdown'))
    {
        $('.fieldType').css('display','block');
    }
    else{
        $('.fieldType').css('display','none'); 
    }
});
$(document).on('change', '#selType', function() {
    var selType = $(this).val();
    if(selType != '' && (selType == 'checkbox' || selType == 'radio' || selType == 'dropdown'))
    {
        $('.fieldType').css('display','block');
    }
    else{
        $('.fieldType').css('display','none'); 
    }
});
$(document).ready(function() {
    $("#custom-fields").submit(function(event){
   	    event.preventDefault();
        var action = $(this).attr('action');
        //alert('ScriptFun'); 
        $.ajax({
            url: action,
            type:'POST',
            data: new FormData(this), 
            contentType: false,     
            cache: false,            
            processData:false, 
            beforeSend: function() {
                $(".custom-update").attr('disabled','disabled');
            },
            success:function(res)
            {
                if(res == 'success')
                    window.location.href='<?php echo SITE_URL;?>view_custom_fields';
                $('.response').html(res);
                $('.custom-update').removeAttr('disabled');
            },
            error: function(e,s) {
	           console.log(e.responseText);         
            }
        });
    });
});
$(document).ready(function(){
    $('#dependency_id').change(function(){
        var dependency_id = $(this).val();
        if(dependency_id != '0')
        {
	       $.ajax({
		      url: SITE_URL + 'get_dependencyoptions_by_dependency_id',
		      method:"POST",
		      data:{dependency_id:dependency_id},
		      success:function(data)
		      {
                  $('#dependency-show').css('display','block');
                  $('#dependency_options').html(data);
		      }
	       });
	    }
        else{
            $('#dependency-show').css('display','none');
        }

    });	
});
$(document).ready(function() {
    var dependency_id = $('#dependency_id').val();
    if(dependency_id != '0')
    {
        $('#dependency-show').css('display','block');
    }
    else{
        $('#dependency-show').css('display','none'); 
    }
});
</script>
<script src="<?php echo assets_url(); ?>form-validation/category_by_subcategory.js"></script>