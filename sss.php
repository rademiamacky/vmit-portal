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
              	<h4 class="page-title">SSS Tables</h4>&nbsp;&nbsp;<i>(Effective January 2023)</i>
            </div>
       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">
      		<!-- Tabs -->
              <div class="card">
                <div class="col-lg-3"><br/>
                    <input type="button" id="btn_new_dlg" name="btn_new_dlg" class = "btn btn-info" value="New Record" />	
                    
                </div>
                <!--- START TABLE --->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" >
                        <thead style="background-color: #11518c; text-align: center;">
                            <tr>
                                <th style="color:#ffffff; width: 50px " rowspan="2"></th>
                                <th style="color:#ffffff;vertical-align:middle " rowspan="2">SALARY FROM</th>
                                <th style="color:#ffffff;vertical-align:middle " rowspan="2">SALARY FROM</th>
                                <th style="color:#ffffff; " colspan="3">REGULAR SS</th>
                                <th style="color:#ffffff; " colspan="3">ECC</th>
                                <th style="color:#ffffff; " colspan="3">WISP</th>
                                <th style="color:#ffffff; " colspan="3">TOTAL</th>
                            </tr>
                            <tr>
                                <td style="color:#ffffff;">ER</td>
                                <td style="color:#ffffff; ">EE</td>
                                <td style="color:#ffffff; ">TOTAL</td>
                                <td style="color:#ffffff; ">ER</td>
                                <td style="color:#ffffff; ">EE</td>
                                <td style="color:#ffffff; ">TOTAL</td>
                                <td style="color:#ffffff; ">ER</td>
                                <td style="color:#ffffff; ">EE</td>
                                <td style="color:#ffffff; ">TOTAL</td>
                                <td style="color:#ffffff; ">ER</td>
                                <td style="color:#ffffff; ">EE</td>
                                <td style="color:#ffffff; ">TOTAL</td>
                            </tr>
                        </thead>
                        <tbody id="div_result"></tbody>
                    </table>
                </div>
                <!--- END TABLE ---->
              </div>
      	</div>
    </div><!--- END CONTAINER-FLUID -->
    <div class="row">
  <div id="myModal1" class="modal">
    <!-- Modal content -->
    <div class="modal-content">
        <span class="close">&times;</span>
        <form id="form_table" method='post' action='' enctype="multipart/form-data">
            <input type="hidden" id="id" name="id" />
            <div class="col-lg-12"><h3>Details</h3></div>
            <div class="col-lg-12" id="message"></div>
            <div class="row">
                <div class="col-md-6">
                  <label>Salary From *</label>
                  <input type="number" id="salary_from" name="salary_from" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>Salary To  *</label>
                  <input type="number" id="salary_to" name="salary_to" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>Regular SS ER *</label>
                  <input type="number" id="ss_er_cont" name="ss_er_cont" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>Regular SS EE *</label>
                  <input type="number" id="ss_ee_cont" name="ss_ee_cont" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>ECC ER</label>
                  <input type="number" id="ec_er_cont" name="ec_er_cont" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>ECC EE</label>
                  <input type="number" id="ec_ee_cont" name="ec_ee_cont" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>WISP ER</label>
                  <input type="number" id="wisp_er_cont" name="wisp_er_cont" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>WISP EE</label>
                  <input type="number" id="wisp_ee_cont" name="wisp_ee_cont" class="form-control" />
                </div>
                <div class="row">
                  <div class="col-md-12"><br/>
                      <input type="button" id="btn_new" name="btn_new" class="btn btn-info" value="Clear" />
                      <input type="button" id="btn_add" name="btn_add" class="btn btn-info" value="Save" />
                      <input type="button" id="btn_update" name="btn_update" class="btn btn-info" value="Save" />
                      <input type="button" id="btn_delete" name="btn_delete" class="btn btn-info" value="Delete" />
                  </div>
                </div>
            </div>
          </form>
          <!-- Preview -->
          <div id='preview'></div>
    </div>
  </div>
</div>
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
    var modal = document.getElementById("myModal1");
    var btn = document.getElementById("btn_new_dlg");
    var span = document.getElementsByClassName("close")[0];
    $("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);
    // When the user clicks on the button, open the modal
    btn.onclick = function() {
        modal.style.display = "block";
        on_new();
    
    }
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
    get_sss();

    function get_sss(){
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

        $.ajax({
            type: 'POST',
            url: 'sss_list.php',
            data: null,
            success: function(data){
                $("#div_result").html(data);
            }
        });
    }

    function on_new(){
        on_clear();
        $.ajax({
            type: 'POST',
            url: 'php/new_id.php',
            data: null,
            success: function(data){
                $("#id").val(data);
                $("#btn_add").show();
                $("#btn_new").show();
                $("#btn_update").hide();
                $("#btn_delete").hide();

            }
        });
    }

    function on_clear(){
        $("#id").val("");
        $("#salary_from").val("0");
        $("#salary_to").val("0");
        $("#ss_er_cont").val("0");
        $("#ss_ee_cont").val("0");
        $("#ec_er_cont").val("0");
        $("#ec_ee_cont").val("0");
        $("#wisp_er_cont").val("0");
        $("#wisp_ee_cont").val("0");
        $("#messaage").html("");
    }

    function on_add(){
        if($("#salary_from").val() == "" || $("#salary_from").val() == "0"){
            alert("Salary From is required.");
            return false;
        }
        if($("#salary_to").val() == "" || $("#salary_to").val() == "0"){
            alert("Salary To is required.");
            return false;
        }
        if($("#ss_er_cont").val() == "" || $("#ss_er_cont").val() == "0"){
            alert("Regular SS ER is required.");
            return false;
        }
        if($("#ss_ee_cont").val() == "" || $("#ss_ee_cont").val() == "0"){
            alert("Regular SS EE is required.");
            return false;
        }
        

        var params = $("#form_table").serialize();
        $.ajax({
            type: 'POST',
            url: 'sss_add.php',
            data: params,
            success: function(data){
                data = JSON.parse(data);
                if(data.success){
                    $("#message").html("<div class='alert alert-success'>"+data.message+"</div>");
                    $("#btn_add").hide();
                    get_sss();
                }else{
                    $("#message").html("<div class='alert alert-danger'>"+data.message+"</div>");
                }
            }
        });
    }

    function details(id){
        $("#message").html("");
        var params = "id=" + id +
            "&table=sss";
        $.ajax({
            type: 'POST',
            url: 'php/select.php',
            data: params,
            success: function(data){
                data = JSON.parse(data);
                $("#id").val(data.id);
                $("#salary_from").val(data.salary_from);
                $("#salary_to").val(data.salary_to);
                $("#ss_er_cont").val(data.ss_er_cont);
                $("#ss_ee_cont").val(data.ss_ee_cont);
                $("#ec_er_cont").val(data.ec_er_cont);
                $("#ec_ee_cont").val(data.ec_ee_cont);
                $("#wisp_er_cont").val(data.wisp_er_cont);
                $("#wisp_ee_cont").val(data.wisp_ee_cont);
                $("#btn_add").hide();
                $("#btn_update").show();
                $("#btn_delete").show();
                modal.style.display = "block";
            }
        });
    }

    function on_update(){
        if($("#salary_from").val() == "" || $("#salary_from").val() == "0"){
            alert("Salary From is required.");
            return false;
        }
        if($("#salary_to").val() == "" || $("#salary_to").val() == "0"){
            alert("Salary To is required.");
            return false;
        }
        if($("#ss_er_cont").val() == "" || $("#ss_er_cont").val() == "0"){
            alert("Regular SS ER is required.");
            return false;
        }
        if($("#ss_ee_cont").val() == "" || $("#ss_ee_cont").val() == "0"){
            alert("Regular SS EE is required.");
            return false;
        }
        

        var params = $("#form_table").serialize();
        $.ajax({
            type: 'POST',
            url: 'sss_update.php',
            data: params,
            success: function(data){
                data = JSON.parse(data);
                if(data.success){
                    modal.style.display = "none";
                    get_sss();
                }else{
                    $("#message").html("<div class='alert alert-danger'>"+data.message+"</div>");
                }
            }
        });
    }

    function on_delete(){
        if (!confirm("Delete this record?")) return;
        var params = "id=" + $("#id").val() +
            "&table=sss";
        $.ajax({
            type: 'POST',
            url: 'php/delete.php',
            data: params,
            success: function(data){
                get_sss();
                on_new();
                $("#message").html("<div class='alert alert-success'>Record deleted successfully.</div>");
            }
        });
    }
    
</script>