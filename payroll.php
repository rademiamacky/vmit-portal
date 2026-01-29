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
              	<h4 class="page-title">Process Payroll</h4>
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
                            <li>By processing the payroll, you must generate first the Time Record for the cut-off who will process.</li>
                            <li>Employee Applications like filed Overtime and Loans must already be approved.</li>
                            <li>By clicking the 'Generate' button multiple times, be aware that it will only overwrite the existing records with 'OPEN' status.</li>
                        </ul>
                    </div>
                    <form id="form_payroll">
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
                        <div class="col-lg-12">
                            <input type='button' id="btn_gen" name="btn_gen" value="Generate" class="btn btn-flat btn-info" />
                            <input type='button' id="btn_view" name="btn_view" value="View" class="btn btn-flat btn-info" />
                            <input type='button' id="btn_delete" name="btn_delete" value="Delete" class="btn btn-flat btn-danger" />
                            <input type='button' id="btn_post" name="btn_post" value="Post this Payroll" class="btn btn-flat btn-success" />
                            <input type='button' id="btn_lock" name="btn_lock" value="Lock this Payroll" class="btn btn-flat btn-warning" />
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
<div class="row">
  <div id="payrollModal" class="modal">
    <!-- Modal content -->
    <div class="modal-content">
          <span class="close">&times;</span>
          <form id="form_payroll_update" method='post' action='' enctype="multipart/form-data">
          <input type="hidden" id="payroll_id" name="payroll_id" />
          <div class="col-lg-12"><h3>Payroll Details</h3></div>
          <div class="row">
              <div class="col-md-12">
                  <label>Employee Name</label>
                  <input type="text" id="full_name" name="full_name" class="form-control" readonly />
              </div>
              <div class="col-md-4">
                  <label>Basic Pay</label>
                  <input type="number" id="basic_pay" name="basic_pay" class="form-control" readonly />
              </div>
              <div class="col-md-12"><hr/><h3>Incomes</h3></div>
              <div class="col-md-4">
                  <label>Reg. Holiday Pay</label>
                  <input type="number" id="reg_hol_pay" name="reg_hol_pay" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Special Holiday Pay</label>
                  <input type="number" id="spc_hol_pay" name="spc_hol_pay" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Leaves Pay</label>
                  <input type="number" id="leave_pay" name="leave_pay" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Overtime Pay</label>
                  <input type="number" id="ot_pay" name="ot_pay" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Allowance</label>
                  <input type="number" id="allowance" name="allowance" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Other Income</label>
                  <input type="number" id="other_income" name="other_income" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>13th Month Pay</label>
                  <input type="number" id="pay_13th" name="pay_13th" class="form-control" />
              </div>
              <div class="col-md-12"><hr/><h3>Deductions</h3></div>
              <div class="col-md-4">
                  <label>Late Deductions</label>
                  <input type="number" id="late_ded" name="late_ded" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Undertime Deductions</label>
                  <input type="number" id="ut_ded" name="ut_ded" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Absences</label>
                  <input type="number" id="absences_ded" name="absences_ded" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Loan</label>
                  <input type="number" id="loans_ded" name="loans_ded" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>SSS</label>
                  <input type="number" id="sss_ee" name="sss_ee" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>ECC</label>
                  <input type="number" id="sss_ec_ee" name="sss_ec_ee" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>WISP</label>
                  <input type="number" id="sss_wisp_ee" name="sss_wisp_ee" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>PHIC</label>
                  <input type="number" id="phic_ee" name="phic_ee" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>HDMF</label>
                  <input type="number" id="hdmf_ee" name="hdmf_ee" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>WTAX</label>
                  <input type="number" id="wtax" name="wtax" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Other Deductions</label>
                  <input type="number" id="other_ded" name="other_ded" class="form-control" />
              </div>
              <div class="col-md-4">
                  <label>Post this Payroll</label>
                  <select class="form-control" id="posted" name="posted">
                        <option value = ""></option>
                        <option value = "Y">Yes</option>
                        <option value = "N">No</option>
                  </select>
              </div>
              <div class="row">
                  <div class="col-md-12"><br/>
                      <input type="button" id="btn_close_payroll" name="btn_close_payroll" class="btn btn-info" value="Close" />
                      <input type="button" id="btn_update_payroll" name="btn_update_payroll" class="btn btn-info" value="Save" />
                  </div>
              </div>

          </div>
          </form>
          <!-- Preview -->
          <div id='preview'></div>
    </div>
  </div>
</div>
<script>
    // Get the modal
    var modal = document.getElementById("payrollModal");
    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];
    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    } 
    $("#btn_close_payroll").click(function(){
        modal.style.display = "none";
    });
    $("#btn_gen").click(generate);
    $("#btn_view").click(view);
    $("#btn_post").click(post);
    $("#btn_clear").click(function(){
        $("#div_result").html("");
        $("#pay_period_id").val("");
        $('#form_payroll' + ' input').prop('checked',false);
        $('#form_payroll' + ' input:text').val('');
    });
    $("#btn_delete").click(on_delete);
    $("#btn_update_payroll").click(payroll_update);
    $("#btn_lock").click(lock_payroll);

    function generate(){
        if($("#pay_period_id").val() == ""){
            alert("Pay Period is required.");
            return;
        }
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");
        var params = $("#form_payroll").serialize();
        $.ajax({
            type: 'POST',
            url: 'payroll_gen.php',
            data: params,
            success: function(data){
                //$("#div_result").html(data);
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
        var params = $("#form_payroll").serialize();
        
        $.ajax({
            type: 'POST',
            url: 'payroll_view.php',
            data: params,
            success: function(data){
                $("#div_result").html(data);
            }
        });
    }

    function post(){
        if (!confirm("Are you sure you want to post this payroll? It will now become visible to employees.")) return;

        if($("#pay_period_id").val() == ""){
            alert("Pay Period is required.");
            return;
        }
        
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");
        var params = $("#form_payroll").serialize();
        
        $.ajax({
            type: 'POST',
            url: 'payroll_post.php',
            data: params,
            success: function(data){
                view();
            }
        });
    }

    function lock_payroll(){
        if($("#pay_period_id").val() == ""){
            alert("Pay Period is required.");
            return;
        }
        if (!confirm("Are you sure you want to lock this payroll?")) return;
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");
        var params = $("#form_payroll").serialize();
        $.ajax({
            type: 'POST',
            url: 'payroll_lock.php',
            data: params,
            success: function(data){
                alert(data);
                view();
            }
        });
    }

    function on_delete(){
        if (!confirm("Are you sure you want to delete this/these record/s?")) return;
        var params = $("#form_payroll").serialize();
        $.ajax({
            type: 'POST',
            url: 'payroll_delete.php',
            data: params,
            success: function(data){
                
                $("#div_result").html("");
            }
        });
    }

    function payroll_select(id){
        var params = "id="+id + "&table=payroll";
        $.ajax({
            type: 'POST',
            url: 'php/select.php',
            data: params,
            success: function(data){
                data  = JSON.parse(data);
                $("#payroll_id").val(data.id);
                $("#basic_pay").val(data.basic_pay);
                $("#reg_hol_pay").val(data.reg_hol_pay);
                $("#spc_hol_pay").val(data.spc_hol_pay);
                $("#leave_pay").val(data.leave_pay);
                $("#ot_pay").val(data.ot_pay);
                $("#allowance").val(data.allowance);
                $("#other_income").val(data.other_income);
                $("#pay_13th").val(data.pay_13th);
                $("#late_ded").val(data.late_ded);
                $("#ut_ded").val(data.ut_ded);
                $("#absences_ded").val(data.absences_ded);
                $("#loans_ded").val(data.loans_ded);
                $("#other_ded").val(data.other_ded);
                $("#sss_ee").val(data.sss_ee);
                $("#sss_ec_ee").val(data.sss_ec_ee);
                $("#sss_wisp_ee").val(data.sss_wisp_ee);
                $("#phic_ee").val(data.phic_ee);
                $("#hdmf_ee").val(data.hdmf_ee);
                $("#wtax").val(data.wtax);
                $("#posted").val(data.posted);

                emp_select(data.emp_id);
                modal.style.display = "block";
            }
        });
    }

    function emp_select(id){
        var params = "id="+id + "&table=emp";
        $.ajax({
            type: 'POST',
            url: 'php/select.php',
            data: params,
            success: function(data){
                data  = JSON.parse(data);
                $("#full_name").val(data.lname + ", " + data.fname + " " + data.mname);
            }
        });
    }

    function payroll_update(){
        var params = $("#form_payroll_update").serialize();
        $.ajax({
            type: 'POST',
            url: 'payroll_update.php',
            data: params,
            success: function(data){
                alert(data);
                modal.style.display = "none";
                $("#btn_view").click();
            }
        });
    }
</script>