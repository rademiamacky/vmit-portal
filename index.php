<?php
    include("./include/header.inc");
    error_reporting(E_ERROR | E_PARSE);
    date_default_timezone_set('Asia/Manila');
?>
 <?php
    if (isset($_POST['btn_login'])){
            log_in($conn, $_POST['login_name'], $_POST['login_pass']);
        }
        
        if (isset($_POST['btn_logout'])){
            log_out();
        }
      ?>

<?php
    if (!is_logged()){
?>
<body>
    <div class="main-wrapper">
      <!-- ============================================================== -->
      <!-- Preloader - style you can find in spinners.css -->
      <!-- ============================================================== -->
      <div class="preloader">
        <div class="lds-ripple">
          <div class="lds-pos"></div>
          <div class="lds-pos"></div>
        </div>
      </div>
      <!-- ============================================================== -->
      <!-- Preloader - style you can find in spinners.css -->
      <!-- ============================================================== -->
      <!-- ============================================================== -->
      <!-- Login box.scss -->
      <!-- ============================================================== -->
      <div class="auth-wrapper d-flex no-block justify-content-center align-items-center" style="margin-top: 100px">
        <div class="auth-box bg-dark border-top border-secondary" style="padding: 30px">
          <div id="loginform">
            <div class="text-center" style="color:#fff; font-size: 20px">
            	<?php if (isset($_POST['btn_login']) && !is_logged()){
					     echo "<div class='alert alert-danger' style='text-align:center;'>
                  	Username or password is not correct!
                	</div>";	
        		} ?>
              <span class="db">
              	<img src="../assets/img/vertex-holdings.png" alt="logo" width="150px" /><br/>
              	VERTEX ADMIN PORTAL
              </span>
            </div>
            <!-- Form -->
            <form class="form-horizontal mt-3" action="" method="post" id="login_form">
              <div class="row pb-4">
                <div class="col-12">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-info text-white h-100" id="basic-addon1"><i class="mdi mdi-account fs-4"></i
                      ></span>
                    </div>
                    <input type="text" id="login_name" name="login_name" class="form-control form-control-lg" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" required="" />
                  </div>
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-info text-white h-100" id="basic-addon2"><i class="mdi mdi-lock fs-4"></i></span>
                    </div>
                    <input type="password" id="login_pass" name="login_pass" class="form-control form-control-lg" placeholder="Password" aria-label="Password" aria-describedby="basic-addon1" required=""
                    />
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12" align="center">
                  <button class="btn btn-info btn-block text-white" id="btn_login" name="btn_login" type="submit" style="width: 100%">Login</button>
                  <a href="../index.php" style="color: white;margin-top: 10px">Back to Website</a>
                </div>
              </div>
            </form>
          </div>
          
        </div>
      </div>
      <!-- ============================================================== -->
      <!-- Login box.scss -->
      <!-- ============================================================== -->
      <!-- ============================================================== -->
      <!-- Page wrapper scss in scafholding.scss -->
      <!-- ============================================================== -->
      <!-- ============================================================== -->
      <!-- Page wrapper scss in scafholding.scss -->
      <!-- ============================================================== -->
      <!-- ============================================================== -->
      <!-- Right Sidebar -->
      <!-- ============================================================== -->
      <!-- ============================================================== -->
      <!-- Right Sidebar -->
      <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- All Required js -->
    <!-- ============================================================== -->
    
  </body>
<?php
  }else{
    include("./include/menu.php");
?> 
	<div class="page-wrapper">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="page-breadcrumb">
          <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
              <h4 class="page-title">Dashboard</h4>
              
            </div>
          </div>
        </div>

        <div class="container-fluid">
          <!-- ============================================================== -->
          <!-- Start Page Content -->
          <!-- ============================================================== -->
          <?php if($_SESSION['code_type'] == "Employee" && ($_SESSION['post_type'] == "HR" || $_SESSION['post_type'] == "APM")){ ?>

          <?php } else if ($_SESSION['post_type'] == "OM"){ ?>
            <!--- FOR ASSET MGT --->
            <div class="row">
              <div class="col-lg-3">
                <div style="background-color: #c2bf08" class="card-hover p-10 text-white text-center">
                  <i class="mdi mdi-file-document-alert fs-3 mb-1 font-16"></i>
                    <?php 
                      $cnt = 0; 
                      $from_date = date("Y-m-d");
                      $to_date = date("Y-m-d", strtotime("+30 days"));
                      echo "<input type='hidden' id='expiry_from' name='expiry_from' value='".$from_date."' />";
                      echo "<input type='hidden' id='expiry_to' name='expiry_to' value='".$to_date."' />";
                      $query = "SELECT id, asset_docs_id, fixed_asset_item_id, docs_expire FROM fixed_asset_item_docs WHERE (docs_expire BETWEEN '$from_date' AND '$to_date') AND fixed_asset_item_id IN (SELECT id FROM fixed_asset_item) AND renew_type != 'Not Applicable'";
                      
                      $res = $conn->query($query);
                      while($row = $res->fetch(PDO::FETCH_ASSOC)){
                        if($row['docs_expire'] > date("Y-m-d")){
                          //check if has future docs
                          $query_chk = "SELECT * FROM fixed_asset_item_docs WHERE fixed_asset_item_id = '".$row['fixed_asset_item_id']."' AND asset_docs_id = '".$row['asset_docs_id']."' AND docs_expire > '".$row['docs_expire']."'";
                          // echo "<br/><br/>".$query_chk;
                          $res_chk = $conn->query($query_chk);
                          if($res_chk->rowCount() == 0){
                            $cnt++;
                          }
                        }
                        
                      }
                    ?>
                    <h5 class="mb-0 mt-1" id='expiry_cnt'><?php echo $cnt;?></h5>
                    <small class="font-light"><a href='#' style='color:white' onclick="asset_click('expiring')">EXPIRING ASSET DOCS WITHIN 30 DAYS</a></small>
                </div>
              </div>
              <div class="col-lg-3">
                <div style="background-color: #9c2802" class="card-hover p-10 text-white text-center">
                  <i class="mdi mdi-file-document-remove fs-3 mb-1 font-16"></i>
                  <?php 
                    
                    $cnt = 0; 
                    $from_date = date("Y-m-d", strtotime("-30 days"));
                    $to_date = date("Y-m-d");
                    echo "<input type='hidden' id='expired_from' name='expiry_from' value='".$from_date."' />";
                    echo "<input type='hidden' id='expired_to' name='expiry_to' value='".$to_date."' />";
                    $query = "SELECT id, asset_docs_id, fixed_asset_item_id, docs_expire 
                      FROM fixed_asset_item_docs 
                      WHERE (docs_expire BETWEEN '$from_date' AND '$to_date') AND fixed_asset_item_id IN (SELECT id FROM fixed_asset_item) AND renew_type != 'Not Applicable'";
                    //echo $query . "<br/>";
                    $res = $conn->query($query);
                    while($row = $res->fetch(PDO::FETCH_ASSOC)){
                      //check if has future docs
                      $query_chk = "SELECT * FROM fixed_asset_item_docs WHERE fixed_asset_item_id = '".$row['fixed_asset_item_id']."' AND asset_docs_id = '".$row['asset_docs_id']."' AND docs_expire > '".$row['docs_expire']."'";
                      //echo $query_chk . "<br/>";
                      $res_chk = $conn->query($query_chk);
                      if($res_chk->rowCount() == 0){
                        $cnt++;
                      }
                    }
                  ?>
                  <h5 class="mb-0 mt-1" id='expired_cnt'><?php echo $cnt ;?></h5>
                  <small class="font-light"><a href='#' style='color:white' onclick="asset_click('expired')">EXPIRED ASSET DODUMENTS WITHIN 30 DAYS</a></small>
                </div>
              </div>
              <div class="col-lg-3">
                <div style="background-color: #046b40" class="card-hover p-10 text-white text-center">
                  <i class="mdi mdi-alarm fs-3 mb-1 font-16"></i>
                  <?php 
                    $cnt = 0; 
                  ?>
                  <h5 class="mb-0 mt-1" id='rfq_cnt'><?php echo $cnt; ?></h5>
                  <small class="font-light">Scheduled Maintenance this month</small>
                </div>
              </div>
              <div class="col-lg-3">
                <div style="background-color: #0d52a6" class="card-hover p-10 text-white text-center">
                  <i class="mdi mdi-playlist-plus fs-3 mb-1 font-16"></i>
                  <?php 
                    $cnt = 0; 
                  ?>
                  <h5 class="mb-0 mt-1" id='reorder_cnt'><?php echo $cnt;?></h5>
                  <small class="font-light">Office supplies for Reorder</small>
                </div>
              </div>
              
            </div>
          <?php } else { ?>
          <!--- FOR FINANCE --->
          <div class="row">
              <div class="col-lg-3">
                <div style="background-color: #2eb352" class="card-hover p-10 text-white text-center">
                            <i class="mdi mdi-cash-minus fs-3 mb-1 font-16"></i>
                            <?php 
                              $from_date = date("Y-m-01");
                              $to_date = date("Y-m-t");
                              $cnt = get_sum($conn, "cash_exp", "amount_due", " date_trans BETWEEN '$from_date' AND '$to_date' "); 
                              ?>
                            <h5 class="mb-0 mt-1" id='rfq_cnt'><?php echo number_format($cnt, 2);?></h5>
                            <small class="font-light">Cash Transactions this month</small>
                    </div>
              </div>
              <div class="col-lg-3">
                <div style="background-color: #2d75bd" class="card-hover p-10 text-white text-center">
                            <i class="mdi mdi-cash-fast fs-3 mb-1 font-16"></i>
                            <?php 
                              $from_date = date("Y-m-01");
                              $to_date = date("Y-m-t");
                              $cnt = get_sum($conn, "check_exp", "check_amount", " (check_date BETWEEN '$from_date' AND '$to_date') AND cancel = 'N' "); 
                              ?>
                            <h5 class="mb-0 mt-1" id='cnt_qtp'><?php echo number_format($cnt, 2);?></h5>
                            <small class="font-light">Check Transaction this month</small>
                          </div>
              </div>
              <div class="col-lg-3">
                <div style="background-color: #c7c11c" class="card-hover p-10 text-white text-center">
                            <i class="mdi mdi-cash-multiple fs-3 mb-1 font-16"></i>
                            <?php 
                              $from_date = date("Y-m-01");
                              $to_date = date("Y-m-t");
                              $cnt = 0; 
                              ?>
                            <h5 class="mb-0 mt-1" id="cnt_po"><?php echo number_format($cnt, 2);?></h5>
                            <small class="font-light">Receivables for this month</small>
                </div>
              </div>
              <div class="col-lg-3">
                <div style="background-color: #cf442d" class="card-hover p-10 text-white text-center">
                            <i class="mdi mdi-cash-plus fs-3 mb-1 font-16"></i>
                            <?php 
                              $from_date = date("Y-m-01");
                              $to_date = date("Y-m-t");
                              $cnt = 0; 
                              ?>
                            <h5 class="mb-0 mt-1" id="cnt_del"><?php echo number_format($cnt, 2);?></h5>
                            <small class="font-light">Collection this month</small>
                  </div>
              </div>
          </div>
          <div class="col-lg-12"><br/></div>
          <!--- END FOR FINANCE --->
            <!--- FOR PROCUREMENT --->
          	<div class="row">
            	<div class="col-lg-3">
            		<div style="background-color: #098262" class="card-hover p-10 text-white text-center">
                            <i class="mdi mdi-email-open fs-3 mb-1 font-16"></i>
                            <?php 
                              $from_date = date("Y-m-01");
                              $to_date = date("Y-m-t");
                              $cnt = get_count($conn, "rfq_m", "id", " trans_date BETWEEN '$from_date' AND '$to_date' "); 
                              ?>
                            <h5 class="mb-0 mt-1" id='rfq_cnt'><?php echo $cnt;?></h5>
                            <small class="font-light">RFQ this month</small>
                    </div>
            	</div>
            	<div class="col-lg-3">
                <div style="background-color: #0a5bad" class="card-hover p-10 text-white text-center">
                            <i class="mdi mdi-file-check fs-3 mb-1 font-16"></i>
                            <?php 
                              $from_date = date("Y-m-01");
                              $to_date = date("Y-m-t");
                              $cnt = get_count($conn, "qtp_m", "id", " trans_date BETWEEN '$from_date' AND '$to_date' "); 
                              ?>
                            <h5 class="mb-0 mt-1" id='cnt_qtp'><?php echo $cnt;?></h5>
                            <small class="font-light">QTP this month</small>
                          </div>
              </div>
              <div class="col-lg-3">
                <div style="background-color: #aba502" class="card-hover p-10 text-white text-center">
                            <i class="mdi mdi-file-powerpoint fs-3 mb-1 font-16"></i>
                            <?php 
                              $from_date = date("Y-m-01");
                              $to_date = date("Y-m-t");
                              $cnt = get_count($conn, "po_m", "id", " trans_date BETWEEN '$from_date' AND '$to_date' "); 
                              ?>
                            <h5 class="mb-0 mt-1" id="cnt_po"><?php echo $cnt;?></h5>
                            <small class="font-light">PO this month</small>
                          </div>
              </div>
              <div class="col-lg-3">
                <div style="background-color: #bf260d" class="card-hover p-10 text-white text-center">
                            <i class="mdi mdi-truck-delivery fs-3 mb-1 font-16"></i>
                            <?php 
                              $from_date = date("Y-m-01");
                              $to_date = date("Y-m-t");
                              $cnt = get_count($conn, "del_m", "id", " del_date BETWEEN '$from_date' AND '$to_date' "); 
                              ?>
                            <h5 class="mb-0 mt-1" id="cnt_del"><?php echo $cnt;?></h5>
                            <small class="font-light">Deliveries this month</small>
                          </div>
              </div>
        	</div>
          <!--- END FOR PROCUREMENT --->
          <?php } ?>
          <div class="row"></div>
          <div class="col-lg-12"><br/></div>
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="">
                  <div class="row">
                    <div class="col-lg-12">
                      <div class="card-body b-l calender-sidebar">
                        <div id="calendar"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
<div class="row">
    <div id="assetModal" class="modal">
      <!-- Modal content -->
      <div class="modal-content">
        <div class="row" style='text-align:right'>
          <span class="close">&times;</span>
        </div>
        
        <div class="row">
          <div class='col-lg-12' id='asset_div' style='text-align:center'></div>
        </div>
      </div>
    </div>
</div>
<?php 
  	include("./inc/footer_logged_in.inc");
	}
?>   	
<?php 
	include("include/footer.inc");

?>

<script type="text/javascript">
    var assetModal = document.getElementById("assetModal");
    var span = document.getElementsByClassName("close")[0];
    span.onclick = function() {
      assetModal.style.display = "none";
    }
    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
      if (event.target == assetModal) {
        assetModal.style.display = "none";
      }
    } 

    function asset_click(type){
      var params = "type=" + type + 
          "&expiry_from=" + $("#expiry_from").val() +
          "&expiry_to=" + $("#expiry_to").val() + 
          "&expired_from=" + $("#expired_from").val() +
          "&expired_to=" + $("#expired_to").val();
          $.ajax({
            type: 'POST',
            url: 'index_asset_dlg.php',
            data: params,
            success: function(data){
              $("#asset_div").html(data);
              assetModal.style.display = "block";
            }
          });

    }
  //Date for the calendar events (dummy data)
    var date = new Date();
    var d = date.getDate(),
        m = date.getMonth(),
        y = date.getFullYear();
    $('#calendar').fullCalendar({
        dayClick: function(date, jsEvent, view) {
          //alert(date.format());

      },
      eventClick: function (calEvent, jsEvent, view) {
        var dateEvent = calEvent.start.format('YYYY-MM-DD');
        var event = calEvent.type;
        

      },
      //Random default events
      
      events: "get_calendar_events.php",
      editable: true,
      droppable: true, // this allows things to be dropped onto the calendar !!!
      drop: function (date, allDay) { // this function is called when something is dropped

        // retrieve the dropped element's stored Event Object
        var originalEventObject = $(this).data('eventObject');

        // we need to copy it, so that multiple events don't have a reference to the same object
        var copiedEventObject = $.extend({}, originalEventObject);

        // assign it the date that was reported
        copiedEventObject.start = date;
        copiedEventObject.allDay = allDay;
        copiedEventObject.backgroundColor = $(this).css("background-color");
        copiedEventObject.borderColor = $(this).css("border-color");

        // render the event on the calendar
        // the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)
        $('#calendar').fullCalendar('renderEvent', copiedEventObject, true);

        // is the "remove after drop" checkbox checked?
        if ($('#drop-remove').is(':checked')) {
          // if so, remove the element from the "Draggable Events" list
          $(this).remove();
        }

      }
    });
</script>
