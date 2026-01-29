<?php
	require('./include/header.inc');
?>
<?php
    if (is_logged()){
    include('./include/menu.php');
?>
<script type="text/javascript" src="emp_leave_type_cred.js"></script>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
      <div class="row">
         	<div class="col-12 d-flex no-block align-items-center">
              	<h4 class="page-title">Employee Leave Credits</h4>
            </div>

       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">

      		<!-- Tabs -->
            <div class="card">
                <div class="col-12 alert alert-danger" style="margin-top:10px">
                    
                    <b>NOTICE:</b>
Effective July 20, 2025, vacation and sick leaves will be pro-rated. Annual Vacation Leave (VL) and Sick Leave (SL) credits will automatically accrue starting from the employee’s date of regularization. Therefore, manual entry of VL and SL credits is no longer required.
                </div>
                <!-- Nav tabs -->
                <ul class="nav nav-tabs" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#tab_1" role="tab">
                    	<span class="hidden-sm-up"></span>
                      	<span class="hidden-xs-down">Records</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#tab_2" role="tab"><span class="hidden-sm-up"></span>
                      <span class="hidden-xs-down">Details</span></a>
                  </li>
                </ul>
                <!-- Tab panes -->
                <div class="tab-content tabcontent-border">
                  <div class="tab-pane active" id="tab_1" role="tabpanel">
                    <div class="p-20">
                      	<?php include("emp_leave_type_cred_search.html");?>
                    </div>
                  </div>
                  <div class="tab-pane p-20" id="tab_2" role="tabpanel">
                    <div class="p-20">
                      <?php include("emp_leave_type_cred_form.html");?>
                    </div>
                  </div>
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