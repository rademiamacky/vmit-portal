<?php
	require('./include/header.inc');
?>
<?php
    if (is_logged()){
    include('./include/menu.php');
?>
<script type="text/javascript" src="emp.js"></script>
<style type="text/css">
   /* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content/Box */
.modal-content {
  background-color: #fefefe;
  margin: 15% auto; /* 15% from the top and centered */
  padding: 20px;
  border: 1px solid #888;
  width: 50%; /* Could be more or less, depending on screen size */
}

/* The Close Button */
.close {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
} 
</style>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
      <div class="row">
         	<div class="col-12 d-flex no-block align-items-center">
              	<h4 class="page-title">Employee Database</h4>
            </div>
       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">
      		<!-- Tabs -->
              <div class="card">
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
                      	<?php include("emp_search.html");?>
                    </div>
                  </div>
                  <div class="tab-pane p-20" id="tab_2" role="tabpanel">
                    <div class="p-20">
                      <?php include("emp_form.html");?>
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