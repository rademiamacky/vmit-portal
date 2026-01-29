<?php
	require('./include/header.inc');
?>
<?php
    if (is_logged()){
    include('./include/menu.php');
?>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
      <div class="row">
         	<div class="col-12 d-flex no-block align-items-center">
              	<h4 class="page-title">Time Records</h4>
            </div>
       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">
      		<!-- Tabs -->
              <div class="card">
                <div class='card-body'>
                    <div class="col-lg-12 alert alert-warning">
                        NOTES:
                        <ul>
                            <li>By generating the Time Records for the current payroll cut-off, make sure that Pay Period is already available.</li>
                            <li>Employee DTR must be up-to-date to accurately capture each employee's time records summary.</li>
                            <li>Employee Applications like filed leaves, O.B. and overtimes must already be approved.</li>
                            <li>By clicking the 'Generate' button multiple times, be aware that it will only overwrite the existing records.</li>
                        </ul>
                    </div>
                    <form id="form_time_record">
                        <div class="row"></div>
                        <div class="col-lg-4">
                            <label>Pay Period <span style="color: red;">*</span></label>
                            <select class="form-control" id="pay_period_id" name="pay_period_id">
                                <option value=""></option>
                                <?php 
                                    $query = "SELECT * FROM pay_period ORDER BY payroll_date DESC";
                                    $res = $conn->query($query);
                                    while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                        $freq = "First of the Month";
                                        if($row['freq'] == "2"){
                                            $freq = "Second of the Month";
                                        }else if($row['freq'] == "3"){
                                            $freq = "Weekly";
                                        }
                                        echo "<option value='".$row['id']."'>".format_date($row['payroll_from']) . " - " .format_date($row['payroll_to']) . "(".$freq.")" . "</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="row"></div>
                        <div class="col-lg-4"><br/>
                            <label>Pay Groups <span style="color: red;">*</span></label>
                            <?php 
                                $query = "SELECT * FROM pay_group ORDER BY name_pay_group ASC";
                                $res = $conn->query($query);
                                while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                    echo "
                                    <div class='row'></div>
                                    <label>
                                        <input type='checkbox' id='".$row['id']."' name='".$row['id']."' />
                                        ".$row['name_pay_group']."
                                    </label>";    
                                    
                                }
                            ?>
                        </div>
                        <div class="row"><hr/></div>
                        <div class="col-lg-4">
                            <input type='button' id="btn_gen" name="btn_gen" value="Generate" class="btn btn-flat btn-info" />
                            <input type='button' id="btn_view" name="btn_view" value="View" class="btn btn-flat btn-info" />
                            <input type='button' id="btn_delete" name="btn_delete" value="Delete" class="btn btn-flat btn-danger" />
                            <input type='button' id="btn_clear" name="btn_clear" value="Clear" class="btn btn-flat btn-info" />
                        </div>
                    </form>
                    <div class="table-responsive" id="div_result"></div>
                </div>
              </div>
      	</div>
    </div><!--- END CONTAINER-FLUID -->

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

<script>
    $("#btn_gen").click(generate);
    $("#btn_view").click(view);
    $("#btn_clear").click(function(){
        $("#div_result").html("");
        $("#pay_period_id").val("");
        $('#form_time_record' + ' input').prop('checked',false);
        $('#form_time_record' + ' input:text').val('');
    });
    $("#btn_delete").click(on_delete);


    function generate(){
        if($("#pay_period_id").val() == ""){
            alert("Pay Period is required.");
            return;
        }
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");
        var params = $("#form_time_record").serialize();
        $.ajax({
            type: 'POST',
            url: 'time_record_gen.php',
            data: params,
            success: function(data){
                view();
            }
        });
    }

    function view(){
        if($("#pay_period_id").val() == ""){
            alert("Pay Period is required.");
            return;
        }
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");
        var params = $("#form_time_record").serialize();
        
        $.ajax({
            type: 'POST',
            url: 'time_record_view.php',
            data: params,
            success: function(data){
                $("#div_result").html(data);
            }
        });
    }

    function on_delete(){
        if (!confirm("Are you sure you want to delete this/these record/s?")) return;
        var params = $("#form_time_record").serialize();
        $.ajax({
            type: 'POST',
            url: 'time_record_delete.php',
            data: params,
            success: function(data){
                
                $("#div_result").html("");
            }
        });
    }
</script>