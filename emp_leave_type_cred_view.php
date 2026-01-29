<?php
	require('./include/header.inc');
?>
<?php
    if (is_logged()){
    include('./include/menu.php');
?>
<div class="page-wrapper">
    <div class="page-breadcrumb">
      <div class="row">
         	<div class="col-12 d-flex no-block align-items-center">
              	<h4 class="page-title">Pro-Rated Leave Summary</h4>
            </div>
       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">
            <div class="card col-12">
                <div class="card-body">
                    <div class="col-12 alert alert-info">
                        <b>NOTE:</b> This page displays the pro-rated leave credits summary for VL (Vacation Leave) and SL (Sick Leave) based on the employee's date of regularization anniversary cycle.
                    </div>
                    
                    <form id="form_filter" class="form-horizontal">
                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label>Employee Name <span style="color: red;">*</span></label>
                                <input type="text" id="emp_lname" name="emp_lname" class="form-control" placeholder="Enter last name" />
                                <input type="hidden" id="emp_id" name="emp_id" />
                                <span id="emp_list"></span>
                            </div>
                            <div class="col-lg-3">
                                <label>Leave Type</label>
                                <select class="form-control" id="leave_type_id" name="leave_type_id">
                                    <option value="">-- All Leave Types --</option>
                                    <?php 
                                        $query = "SELECT * FROM leave_type ORDER BY name_leave_type";
                                        $res = $conn->query($query);
                                        while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                            echo "<option value='".$row['id']."'>".$row['name_leave_type']."</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-lg-2" style="padding-top: 25px;">
                                <input type="button" id="btn_view" name="btn_view" class="btn btn-success" value="View" />
                                <a href="emp_leave_type_cred.php" class="btn btn-secondary">Back</a>
                            </div>
                        </div>
                    </form>
                    
                    <hr/>
                    
                    <div id="result_container" style="display:none;">
                        <h4 id="emp_name_display" class="text-center mb-3"></h4>
                        <p id="reg_date_display" class="text-center text-muted"></p>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" id="leave_table">
                                <thead style="background-color: #11518c; text-align: center;">
                                    <tr>
                                        <th style="color:#ffffff;">Leave Type</th>
                                        <th style="color:#ffffff;">Cycle Period</th>
                                        <th style="color:#ffffff;">Credit</th>
                                        <th style="color:#ffffff;">Accum.</th>
                                        <th style="color:#ffffff;">Remaining</th>
                                    </tr>
                                </thead>
                                <tbody id="leave_result"></tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
            </div>
      	</div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Employee lookup autocomplete
    $("#emp_lname").on('keyup', function(){
        var lname = $(this).val();
        if(lname.length >= 2){
            $.ajax({
                type: 'POST',
                url: 'emp_lookup.php',
                data: {term: lname},
                success: function(data){
                    $("#emp_list").html(data);
                }
            });
        } else {
            $("#emp_list").html("");
        }
    });
    
    // View button click
    $("#btn_view").click(function(){
        if($("#emp_id").val() == ""){
            alert("Please select an employee first.");
            return false;
        }
        
        var emp_id = $("#emp_id").val();
        var leave_type_id = $("#leave_type_id").val();
        
        $.ajax({
            type: 'POST',
            url: 'emp_leave_type_cred_view_ajax.php',
            data: {emp_id: emp_id, leave_type_id: leave_type_id},
            success: function(data){
                data = JSON.parse(data);
                if(data.success){
                    $("#emp_name_display").html(data.emp_name);
                    $("#reg_date_display").html("Date of Regularization: " + data.date_reg);
                    $("#leave_result").html(data.table_rows);
                    $("#result_container").show();
                } else {
                    alert(data.message);
                }
            }
        });
    });
});

// Function to select employee from lookup
function emp_select(id, name){
    $("#emp_id").val(id);
    $("#emp_lname").val(name);
    $("#emp_list").html("");
    $("#result_container").hide();
}
</script>

<?php 
  include("./include/footer_logged.inc");
?>
<?php
	}else{
		echo "<h2>Please <a href='index.php'>log in</a> to access this page.</h2>";
	}
?>
<?php
	include("./include/footer.inc");
?>
