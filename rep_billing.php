<?php
	require('./include/header.inc');
?>
<?php
    if (is_logged() && is_emp()){
    include('./include/menu.php');
?>

<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
      <div class="row">
         	<div class="col-12 d-flex no-block align-items-center">
              	<h4 class="page-title">Billing Summary Report</h4>
            </div>
       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">
      		<!-- Tabs -->
              <div class="card">
                <div class="card-body">
                  <form id="form_rep">
                    <div class="row">
                      <div class="col-lg-4">
                        <label>Date From <span style="color:red">*</span></label>
                        <input type="date" id="date_from" name="date_from" class="form-control" />
                      </div>
                      <div class="col-lg-4">
                        <label>Date To <span style="color:red">*</span></label>
                        <input type="date" id="date_to" name="date_to" class="form-control" />
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-lg-4">
                        <label>Subsidiary</label>
                        <select class="form-control" id="subsidiary_id" name="subsidiary_id">
                          <option value=""></option>
                          <?php 
                            $query = "SELECT * FROM subsidiary ORDER BY name_subsidiary";
                            $res = $conn->query($query);
                            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                              echo "<option value='".$row['id']."'>".$row['name_subsidiary']."</option>";
                            }
                          ?>
                        </select>
                      </div>
                      <div class="col-lg-4">
                        <label>Client</label>
                        <select class="form-control" id="client_id" name="client_id">
                          <option value=""></option>
                        </select>
                      </div>
                      
                    </div>
                    <div class="row">
                      <div class="col-lg-4"><br/>
                        <input type="button" id="btn_gen" name="btn_gen" value="Generate" class="btn btn-info" />
                        <input type="button" id="btn_clear" name="btn_clear" value="Clear" class="btn btn-info" />
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-lg-12 table-responsive" id="result"></div>
                    </div>
                </form>
                </div>
              </div>
      	</div>
    </div><!--- END CONTAINER-FLUID -->

<?php 
  include("./include/footer_logged.inc");
?>
<?php
	}else{
		echo "<br/><h2 align='center'>You have no administrative right to access this page. <br/>Please <a href='index.php'>log in</a> to access this page.</h2>";
	}
?>
<?php
	include("./include/footer.inc");
?>
<script type="text/javascript">
  $("#btn_gen").click(on_generate);

  $("#btn_clear").click(function(){
    $("#result").html("");
  });

  $("#subsidiary_id").on("change", subsidiary_onchange);
  function on_generate(){
    if($("#date_from").val() == ""){
      alert("Date From is required.");
      return false;
    }
    if($("#date_to").val() == ""){
      alert("Date To is required.");
      return false;
    }
    $("#result").html("<img src= '../assets/img/loading.gif' style='width:100px' />");
    var params = $("#form_rep").serialize();

    $.ajax({
      type: 'POST',
      url: 'rep_billing_gen.php',
      data: params,
      success: function(data){
          $("#result").html(data);
      }
    });
  }

  function subsidiary_onchange(){
    $("#client_id").html("");
    
    var params = "subsidiary_id=" + $("#subsidiary_id").val();
    $.ajax({
      type: 'POST',
      url: 'get_clients.php',
      data: params,
      success: function(data){
        data = JSON.parse(data);
        if(data.success){
          $("#client_id").html(data.client_ids);
        }else{
          alert(data.message);
        }
      }
    });
  }
</script>