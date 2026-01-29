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
              	<h4 class="page-title">Employee DTR Report</h4>
            </div>
       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">
      		<!-- Tabs -->
              <div class="card" style="padding: 10px;">
                <form id="form_rep">
                    <div class="row" >
                            <div class="col-lg-4">
                                <label>Date From <span style='color:red'>*</span></label>
                                <input type="date" id="date_from" name="date_from" class="form-control" />
                            </div>
                            <div class="col-lg-4">
                                <label>Date To <span style='color:red'>*</span></label>
                                <input type="date" id="date_to" name="date_to" class="form-control" />
                            </div>
                        </div>
                        <div class="row"></div>
                        <div class="col-lg-4">
                                <label>Pay Group</label>
                                <select class="form-control" id="pay_group_id" name="pay_group_id">
                                    <option value=""></option>
                                    <?php 
                                        $query = "SELECT * FROM pay_group ORDER BY name_pay_group";
                                        $res = $conn->query($query);
                                        while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                            echo "<option value='".$row['id']."'>".$row['name_pay_group']."</option>";
                                        }
                                    ?>
                                </select>
                        </div>
                        <div class="col-lg-4">
                                <label>Employee</label>
                                <select class="form-control" id="emp_id" name="emp_id">
                                    <option value=""></option>
                                    <?php 
                                        $query = "SELECT * FROM emp WHERE active ='Y' ORDER BY lname";
                                        $res = $conn->query($query);
                                        while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                            echo "<option value='".$row['id']."'>".$row['lname'] .", ".$row['fname']. " ". $row['mname']."</option>";
                                        }
                                    ?>
                                </select>
                        </div>
                        <div class="row"></div>
                        <div class="col-lg-4"><br/>
                            <input type='button' class="btn btn-info" id="btn_gen" name="btn_gen" value="Generate" />
                        </div>
                </form>
                <div class="table-responsive" id="result_div"></div>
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
    $("#pay_group_id").on("change", pay_group_change);
    $("#btn_gen").click(generate);

    function pay_group_change(){
        var params = $("#form_rep").serialize();
        $.ajax({
            type: 'POST',
            url: 'pay_group_emp_select.php',
            data: params,
            success: function(data){
                $("#emp_id").html(data);
            }
        });
    }

    function generate(){
        if($("#date_from").val() == ""){
            alert("Date From is required.");
            return;
        }
        if($("#date_to").val() == ""){
            alert("Date To is required.");
            return;
        }
        $("#result_div").html("<img src='./assets/img/loading.gif' />");
        var params = $("#form_rep").serialize();
        $.ajax({
            type: 'POST',
            url: 'rep_dtr_gen.php',
            data: params,
            success: function(data){
                $("#result_div").html(data);
            }
        });
    }
</script>