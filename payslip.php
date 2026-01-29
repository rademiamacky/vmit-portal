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
              	<h4 class="page-title">Payslips</h4>
            </div>
       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">
      		<!-- Tabs -->
              <div class="card">
                <div class='card-body'>
                    
                    <form id="form_payslip">
                        <div class="row"></div>
                        <div class="col-lg-4">
                            <label>Pay Period <span style="color: red;">*</span></label>
                            <select class="form-control" id="pay_period_id" name="pay_period_id">
                                <option value=""></option>
                                <?php 
                                    $query = "SELECT * FROM pay_period ORDER BY payroll_date DESC";
                                    $res = $conn->query($query);
                                    while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                        echo "<option value='".$row['id']."'>".format_date($row['payroll_from']) . " - " .format_date($row['payroll_to']) . "</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="row"></div>
                        <div class="col-lg-4">
                            <label>Pay Groups</label>
                            <select class="form-control" id="pay_group_id" name="pay_group_id">
                            <?php 
                                $query = "SELECT * FROM pay_group ORDER BY name_pay_group ASC";
                                $res = $conn->query($query);
                                echo "<option value=''></option>";
                                while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                    echo "<option value='".$row['id']."'>".$row['name_pay_group'] . "</option>";  
                                    
                                }
                            ?>
                            </select>
                        </div>
                        <div class="row"></div>
                        <div class="col-lg-4">
                            <label>Employee </label>
                            <select class="form-control" id="emp_id" name="emp_id">
                            <?php 
                                $query = "SELECT * FROM emp WHERE active = 'Y' ORDER BY lname ASC";
                                $res = $conn->query($query);
                                echo "<option value=''></option>";
                                while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                    echo "<option value='".$row['id']."'>".$row['lname'] . ", ". $row['fname'] . " " . $row['mname'] . "</option>";  
                                    
                                }
                            ?>
                            </select>
                            <br/>
                        </div>
                        <div class="row"><hr/></div>
                        <div class="col-lg-4">
                            <input type='button' id="btn_view" name="btn_view" value="View" class="btn btn-flat btn-info" />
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
    get_emp();
    $("#btn_view").click(view);
    $("#btn_print").click(print);
    $("#pay_group_id").on("change", get_emp);
    $("#pay_period_id").on("change", get_emp);
    $("#btn_clear").click(function(){
        $("#div_result").html("");
        $("#pay_period_id").val("");
        $("#pay_group_id").val("");
        get_emp();
    });
    
    function view(){
        if($("#pay_period_id").val() == ""){
            alert("Pay Period is required.");
            return;
        }
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");
        var params = $("#form_payslip").serialize();
        
        $.ajax({
            type: 'POST',
            url: 'payslip_view.php',
            data: params,
            success: function(data){
                $("#div_result").html("<br/>"+data);
            }
        });
    }

    function print(){
        if($("#pay_period_id").val() == ""){
            alert("Pay Period is required.");
            return;
        }
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");
        var params = $("#form_payslip").serialize();
        
        $.ajax({
            type: 'POST',
            url: 'payslip_print.php',
            data: params,
            success: function(data){
                $("#div_result").html("<br/>"+data);
            }
        });
    }

    function get_emp(){
        var params = $("#form_payslip").serialize();
        
        $.ajax({
            type: 'POST',
            url: 'get_emp.php',
            data: params,
            success: function(data){
                $("#emp_id").html(data);
            }
        });
    }

    function print(){
        var params = $("#form_payslip").serialize();
        
        $.ajax({
            type: 'POST',
            url: 'payslip_print.php',
            data: params,
            success: function(data){
                $("#div_result").html(data);
            }
        });
    }
</script>