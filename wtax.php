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
              	<h4 class="page-title">WTax Tables</h4>&nbsp;&nbsp;<i>(Effective January 2023)</i>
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
                                <th style="color:#ffffff;">FREQUENCY</th>
                                <th style="color:#ffffff;vertical-align:middle">COLUMN</th>
                                <th style="color:#ffffff;vertical-align:middle ">FROM</th>
                                <th style="color:#ffffff; ">TO</th>
                                <th style="color:#ffffff; ">FIX TAX</th>
                                <th style="color:#ffffff; ">RATE ON EXCESS</th>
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
                  <label>Frequency *</label>
                  <select class="form-control" id="freq" name="freq">
                    <option value=""></option>
                    <option value="Daily">Daily</option>
                    <option value="Weekly">Weekly</option>
                    <option value="Semi-Monthly">Semi-Monthly</option>
                    <option value="Monthly">Monthly</option>
                  </select>
                </div>
                <div class="row"></div>
                <div class="col-md-6">
                  <label>Txable Income From *</label>
                  <input type="number" id="tax_amount_from" name="tax_amount_from" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>Txable Income To  *</label>
                  <input type="number" id="tax_amount_to" name="tax_amount_to" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>Fix Tax</label>
                  <input type="number" id="fix_tax" name="fix_tax" class="form-control" />
                </div>
                <div class="col-md-6">
                  <label>Rate on Excess</label>
                  <input type="number" id="rate_excess" name="rate_excess" class="form-control" />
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
    get_wtax();

    function get_wtax(){
        $("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

        $.ajax({
            type: 'POST',
            url: 'wtax_list.php',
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
        $("#freq").val("");
        $("#tax_amount_from").val("0");
        $("#tax_amount_to").val("0");
        $("#fix_tax").val("0");
        $("#rate_excess").val("0");
        $("#messaage").html("");
    }

    function on_add(){
        if($("#freq").val() == ""){
            alert("Frequency is required.");
            return false;
        }
        if($("#tax_amount_from").val() == ""){
            alert("Taxable Income From is required.");
            return false;
        }
        if($("#tax_amount_to").val() == "" || $("#tax_amount_to").val() == "0"){
            alert("Taxable Income To is required.");
            return false;
        }
        if($("#fix_tax").val() == ""){
            alert("Fix Tax is required.");
            return false;
        }
        if($("#rate_excess").val() == ""){
            alert("Rate on Excess is required.");
            return false;
        }
        

        var params = $("#form_table").serialize();
        $.ajax({
            type: 'POST',
            url: 'wtax_add.php',
            data: params,
            success: function(data){
                data = JSON.parse(data);
                if(data.success){
                    $("#message").html("<div class='alert alert-success'>"+data.message+"</div>");
                    $("#btn_add").hide();
                    get_wtax();
                }else{
                    $("#message").html("<div class='alert alert-danger'>"+data.message+"</div>");
                }
            }
        });
    }

    function details(id){
        $("#message").html("");
        var params = "id=" + id +
            "&table=wtax";
        $.ajax({
            type: 'POST',
            url: 'php/select.php',
            data: params,
            success: function(data){
                data = JSON.parse(data);
                $("#id").val(data.id);
                $("#freq").val(data.freq);
                $("#tax_amount_from").val(data.tax_amount_from);
                $("#tax_amount_to").val(data.tax_amount_to);
                $("#fix_tax").val(data.fix_tax);
                $("#rate_excess").val(data.rate_excess);
                $("#btn_add").hide();
                $("#btn_update").show();
                $("#btn_delete").show();
                modal.style.display = "block";
            }
        });
    }

    function on_update(){
        if($("#freq").val() == ""){
            alert("Frequency is required.");
            return false;
        }
        if($("#tax_amount_from").val() == ""){
            alert("Taxable Income From is required.");
            return false;
        }
        if($("#tax_amount_to").val() == "" || $("#tax_amount_to").val() == "0"){
            alert("Taxable Income To is required.");
            return false;
        }
        if($("#fix_tax").val() == ""){
            alert("Fix Tax is required.");
            return false;
        }
        if($("#rate_excess").val() == ""){
            alert("Rate on Excess is required.");
            return false;
        }
        

        var params = $("#form_table").serialize();
        $.ajax({
            type: 'POST',
            url: 'wtax_update.php',
            data: params,
            success: function(data){
                data = JSON.parse(data);
                if(data.success){
                    alert(data.message);
                    modal.style.display = "none";
                    get_wtax();
                }else{
                    $("#message").html("<div class='alert alert-danger'>"+data.message+"</div>");
                }
            }
        });
    }

    function on_delete(){
        if (!confirm("Delete this record?")) return;
        var params = "id=" + $("#id").val() +
            "&table=wtax";
        $.ajax({
            type: 'POST',
            url: 'php/delete.php',
            data: params,
            success: function(data){
                get_wtax();
                on_new();
                $("#message").html("<div class='alert alert-success'>Record deleted successfully.</div>");
            }
        });
    }
    
</script>