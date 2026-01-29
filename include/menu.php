<body>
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
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full" data-sidebar-position="absolute"
      data-header-position="absolute" data-boxed-layout="full">
      <!-- ============================================================== -->
      <!-- Topbar header - style you can find in pages.scss -->
      <!-- ============================================================== -->
      <header class="topbar" data-navbarbg="skin5">
        <nav class="navbar top-navbar navbar-expand-md navbar-dark">
          <div class="navbar-header" data-logobg="skin5" style="background-color: #11518c">
            <!-- ============================================================== -->
            <!-- Logo -->
            <!-- ============================================================== -->
            <a class="navbar-brand" href="index.php">
              <!-- Logo icon -->
              <b class="logo-icon ps-2">
                <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                <!-- Dark Logo icon -->
                <img
                  src="../assets/img/vertex-holdings.png"
                  alt="homepage"
                  class="light-logo"
                  width="50"
                  style="border-radius: 65%;background: #fff;"

                />
              </b>
              <!--End Logo icon -->
              <!-- Logo text -->
              <span class="logo-text ms-2">
                <!-- dark Logo text -->
                VERTEX PORTAL
              </span>
              <!-- Logo icon -->
              <!-- <b class="logo-icon"> -->
              <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
              <!-- Dark Logo icon -->
              <!-- <img src="../assets/images/logo-text.png" alt="homepage" class="light-logo" /> -->

              <!-- </b> -->
              <!--End Logo icon -->
            </a>
            <!-- ============================================================== -->
            <!-- End Logo -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Toggle which is visible on mobile only -->
            <!-- ============================================================== -->
            <a
              class="nav-toggler waves-effect waves-light d-block d-md-none"
              href="javascript:void(0)"
              ><i class="ti-menu ti-close"></i
            ></a>
          </div>
          <!-- ============================================================== -->
          <!-- End Logo -->
          <!-- ============================================================== -->
          <div
            class="navbar-collapse collapse"
            id="navbarSupportedContent"
            data-navbarbg="skin5"
          >
            <!-- ============================================================== -->
            <!-- toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav float-start me-auto">
              <li class="nav-item d-none d-lg-block">
                <a
                  class="nav-link sidebartoggler waves-effect waves-light"
                  href="javascript:void(0)"
                  data-sidebartype="mini-sidebar"
                  ><i class="mdi mdi-menu font-24"></i
                ></a>
              </li>
              <!-- ============================================================== -->
              <!-- create new -->
              <!-- ============================================================== -->
              
            </ul>
            <!-- ============================================================== -->
            <!-- Right side toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav float-end">
             
              <!-- ============================================================== -->
              <!-- End Comment -->
              <!-- ============================================================== -->
             

              <!-- ============================================================== -->
              <!-- User profile and search -->
              <!-- ============================================================== -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php 
                    $image_file = get_field_value($conn, $_SESSION['emp_id'], "image_file", "emp");
                    if($image_file == ""){
                      echo "<img src='../assets/img/vertex-holdings.png' alt='user' class='rounded-circle' style='border: 1px solid black; ' width='50'/>";
                    }else{
                      echo "<img src='./assets/images/".$image_file."'' alt='user' class='rounded-circle' width='31'/>";
                    }
                ?>
                  
                </a>
                <ul class="dropdown-menu dropdown-menu-end user-dd animated" aria-labelledby="navbarDropdown">
                  <a class="dropdown-item" href="javascript:void(0)"><i class="mdi mdi-account me-1 ms-1"></i> My Profile</a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="./php/logout.php" onclick="return confirm('Are you sure you want to Logout?');"
                    ><i class="fa fa-power-off me-1 ms-1"></i> Logout</a>
                </ul>
              </li>
              <!-- ============================================================== -->
              <!-- User profile and search -->
              <!-- ============================================================== -->
            </ul>
          </div>
        </nav>
      </header>
      <!-- ============================================================== -->
      <!-- End Topbar header -->
      <!-- ============================================================== -->
      <!-- ============================================================== -->
      <!-- Left Sidebar - style you can find in sidebar.scss  -->
      <!-- ============================================================== -->
      <aside class="left-sidebar" data-sidebarbg="skin5">
        <!-- Sidebar scroll-->
        <div class="scroll-sidebar">
          <!-- Sidebar navigation-->
          <nav class="sidebar-nav">
            <ul id="sidebarnav" class="pt-4">
              <li class="sidebar-item">
                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="index.php" aria-expanded="false"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Dashboard</span></a>
              </li>
              <?php if($_SESSION['code_type'] == "System Administration") { ?>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-chart-bar"></i
                  ><span class="hide-menu">Finance Transactions </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="expenses.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Expenses </span></a>
                  </li>
                  <!--li class="sidebar-item">
                    <a href="check_exp.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Check Transactions </span></a>
                  </li-->
                  <li class="sidebar-item">
                    <a href="pay_sched.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Payables Schedule </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Budget Requests </span></a>
                  </li>
                  <li><hr/></li>
                  <li class="sidebar-item">
                    <a href="account.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Account Types </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="bank_account.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Bank Accounts </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="cost_center.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Payment Methods </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="bus_location.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Locations </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="supplier_tax_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> VAT Rates </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="supplier.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Suppliers Database </span></a>
                  </li>
                  
                </ul>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"><i class="mdi mdi-receipt"></i>
                  <span class="hide-menu">Billing and Collections </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="billing.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Billings </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="collection.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Collections </span>
                    </a>
                  </li>
                  <li class="sidebar-item"><hr/></li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Purchase Orders Summary </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Trip Tickets Summary </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Offshore Operations Summary </span>
                    </a>
                  </li>
                  <li class="sidebar-item"><hr/></li>
                  <li class="sidebar-item">
                    <a href="rep_billing.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Billing Summary Report</span>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- ASSETS MNGT-->
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                  <i class="mdi mdi-clipboard-text-clock"></i>
                  <span class="hide-menu">Assets Management</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="fixed_asset_cat.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Assets Category </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="asset_docs.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Document Types</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="asset_location.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Locations</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="vendor.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Vendors</span></a>
                  </li>
                  <li><hr/></li>
                  <li class="sidebar-item">
                    <a href="fixed_asset_item.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Asset Units</span></a>
                  </li>
                  
                  <li class="sidebar-item">
                    <a href="accountability.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Accountability</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Car Maintenance</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Repair and Maintenance</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Schedule Repair<br/>and Maintenance</span></a>
                  </li>
                  <li><hr/></li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Assets Status Report</span></a>
                  </li>
                </ul>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                  <i class="mdi mdi-clipboard-check-multiple-outline"></i>
                  <span class="hide-menu">Office Supplies Inventory</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Supplies Category</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Suppliers</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Items</span></a>
                  </li>
                  <li><hr/></li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Restocking</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Supplies Request</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                      <i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Reports</span></a>
                    <ul aria-expanded="false" class="collapse first-level">
                      <li class="sidebar-item">
                        <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu">Low Stock Alert Report</span>
                        </a>
                      </li>
                      <li class="sidebar-item">
                        <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu">Inventory Status Report</span>
                        </a>
                      </li>
                      
                    </ul>
                  </li>
                </ul>
              </li>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-database"></i
                  ><span class="hide-menu">Database </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                    
                  <li class="sidebar-item">
                    <a href="_subsidiary.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Business Unit </span></a
                    >
                  </li>
                </ul>
              </li>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-database"></i
                  ><span class="hide-menu">HR & Payroll Database </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                    
                  <li class="sidebar-item">
                    <a href="_dept.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Department </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="_post.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Job Position </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="hr_docs.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Docs & Requirements</span></a
                    >
                  </li>

                  <li class="sidebar-item">
                    <a href="holiday.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Holidays </span></a
                    >
                  </li>

                  <li class="sidebar-item">
                    <a href="leave_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Leaves Type </span></a
                    >
                  </li> 

                  <li class="sidebar-item">
                    <a href="shift.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Shift Types </span></a
                    >
                  </li>

                  <li class="sidebar-item">
                    <a href="pay_group.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Pay Groups </span></a
                    >
                  </li>
                  
                  <li class="sidebar-item">
                    <a href="ded_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Deduction Types </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="loan_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Loan Types </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="income_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Income Types </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="ot_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Overtime Types </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="sss.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> SSS Table </span></a
                    >
                  </li>

                  <!--li class="sidebar-item">
                    <a href="#" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> PHIC Table </span></a
                    >
                  </li>

                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> HDMF Table </span></a
                    >
                  </li-->

                  <li class="sidebar-item">
                    <a href="wtax.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> WTax Table </span></a
                    >
                  </li>
                </ul>
              </li>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-file"></i
                  ><span class="hide-menu">Employee 201 </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="_emp.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Database </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_hr_docs.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Docs & Reqs </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Evaluations </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_leave_type_cred.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Leave Credits </span></a
                    >
                  </li>
                  
                  <li class="sidebar-item">
                    <a href="emp_ded_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Deductions </span></a
                    >
                  </li>
                 
                  <li class="sidebar-item">
                    <a href="emp_income_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Other Incomes </span></a
                    >
                  </li>

                  
                  
                </ul>
              </li>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-calendar"></i
                  ><span class="hide-menu">Employee Applications</span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="emp_leave_type.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Filed Leaves </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_ot.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Filed Overtimes </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_ob.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Filed Official Business </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_loan.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Filed CA/Loans </span></a>
                  </li>
                </ul>
              </li>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-cash"></i
                  ><span class="hide-menu">Payroll Processing </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="pay_period.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Pay Periods </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_dtr.php" class="sidebar-link">
                      <i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Employee DTR </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="time_record.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Time Records </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="payroll.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Process Payroll </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="payslip.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Payslips </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                      <i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Reports</span></a>
                    <ul aria-expanded="false" class="collapse first-level">
                      <li class="sidebar-item">
                        <a href="rep_dtr.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu"> Employee DTR Report </span>
                        </a>
                      </li>
                      <li class="sidebar-item">
                        <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu"> Employee Loan History </span>
                        </a>
                      </li>
                      <li class="sidebar-item">
                        <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu"> Employee Payslips </span>
                        </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>
              <!-- FOR BILLING & COLLECTION ACCESS -->
              <?php } else if($_SESSION['post_type'] == "AR"){ ?> 
                <li class="sidebar-item">
                <a class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"><i class="mdi mdi-receipt"></i>
                  <span class="hide-menu">Billing and Collections </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="billing.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Billings </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="collection.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Collections </span>
                    </a>
                  </li>
                  <li class="sidebar-item"><hr/></li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Purchase Orders Summary </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Trip Tickets Summary </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Offshore Operations Summary </span>
                    </a>
                  </li>
                  <li class="sidebar-item"><hr/></li>
                  <li class="sidebar-item">
                    <a href="rep_billing.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Billing Summary Report</span>
                    </a>
                  </li>
                </ul>
              </li>

              <?php } else if($_SESSION['code_type'] == "Employee" && ($_SESSION['post_type'] == "HR" || $_SESSION['post_type'] == "APM")){ ?>
                <li class="sidebar-item">
                  <a
                    class="sidebar-link has-arrow waves-effect waves-dark"
                    href="javascript:void(0)"
                    aria-expanded="false"
                    ><i class="mdi mdi-database"></i
                    ><span class="hide-menu">HR & Payroll Database </span></a
                  >
                  <ul aria-expanded="false" class="collapse first-level">
                      
                    <li class="sidebar-item">
                      <a href="_dept.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Department </span></a>
                    </li>
                    <li class="sidebar-item">
                      <a href="_post.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Job Position </span></a
                      >
                    </li>
                    <li class="sidebar-item">
                      <a href="hr_docs.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Docs & Requirements</span></a
                      >
                    </li>

                    <li class="sidebar-item">
                      <a href="holiday.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Holidays </span></a
                      >
                    </li>

                    <li class="sidebar-item">
                      <a href="leave_type.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Leaves Type </span></a
                      >
                    </li> 

                    <li class="sidebar-item">
                      <a href="shift.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Shift Types </span></a
                      >
                    </li>

                    <li class="sidebar-item">
                      <a href="pay_group.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Pay Groups </span></a
                      >
                    </li>
                    
                    <li class="sidebar-item">
                      <a href="ded_type.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Deduction Types </span></a
                      >
                    </li>
                    <li class="sidebar-item">
                    <a href="loan_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Loan Types </span></a
                    >
                  </li>
                    <li class="sidebar-item">
                      <a href="income_type.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Income Types </span></a
                      >
                    </li>
                    <li class="sidebar-item">
                      <a href="ot_type.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> Overtime Types </span></a
                      >
                    </li>
                    <li class="sidebar-item">
                      <a href="sss.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> SSS Table </span></a
                      >
                    </li>

                    <!--li class="sidebar-item">
                      <a href="#" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> PHIC Table </span></a
                      >
                    </li>

                    <li class="sidebar-item">
                      <a href="#" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> HDMF Table </span></a
                      >
                    </li-->

                    <li class="sidebar-item">
                      <a href="wtax.php" class="sidebar-link"
                        ><i class="mdi mdi-checkbox-blank-outline"></i
                        ><span class="hide-menu"> WTax Table </span></a
                      >
                    </li>
                  </ul>
                </li>
                <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-file"></i
                  ><span class="hide-menu">Employee 201 </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="_emp.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Database </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_hr_docs.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Docs & Reqs </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_leave_type_cred.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Leave Credits </span></a
                    >
                  </li>
                  
                  <li class="sidebar-item">
                    <a href="emp_ded_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Deductions </span></a
                    >
                  </li>
                 
                  <li class="sidebar-item">
                    <a href="emp_income_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Employee Other Incomes </span></a
                    >
                  </li>
                  
                  
                </ul>
              </li>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-calendar"></i
                  ><span class="hide-menu">Employee Applications</span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="emp_leave_type.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Filed Leaves </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_ot.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Filed Overtimes </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_ob.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Filed Official Business </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_loan.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Filed CA/Loans </span></a>
                  </li>
                </ul>
              </li>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-cash"></i
                  ><span class="hide-menu">Payroll Processing </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="pay_period.php" class="sidebar-link">
                      <i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Pay Periods </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="emp_dtr.php" class="sidebar-link">
                      <i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Employee DTR </span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="time_record.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Time Records </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="payroll.php" class="sidebar-link">
                      <i class="mdi mdi-checkbox-blank-outline"></i>
                      <span class="hide-menu"> Process Payroll </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="payslip.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Payslips </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                      <i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Reports</span></a>
                    <ul aria-expanded="false" class="collapse first-level">
                      <li class="sidebar-item">
                        <a href="rep_dtr.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu"> Employee DTR Report </span>
                        </a>
                      </li>
                      <li class="sidebar-item">
                        <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu"> Employee Loan History </span>
                        </a>
                      </li>
                      <li class="sidebar-item">
                        <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu"> Employee Payslips </span>
                        </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>
              <?php } else if($_SESSION['code_type'] == "Employee" && ($_SESSION['post_type'] == "FN" || $_SESSION['post_type'] == "AO")){ ?>
              <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-chart-bar"></i
                  ><span class="hide-menu">Finance Transactions </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="expenses.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Expenses </span></a>
                  </li>
                  <!--li class="sidebar-item">
                    <a href="check_exp.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Check Transactions </span></a>
                  </li-->
                  <li class="sidebar-item">
                    <a href="pay_sched.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Payables Schedule </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Budget Requests </span></a>
                  </li>
                  <li><hr/></li>
                  <li class="sidebar-item">
                    <a href="account.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Account Types </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="cost_center.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Payment Methods </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="bus_location.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Locations </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="supplier_tax_type.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> VAT Rates </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="supplier.php" class="sidebar-link"
                      ><i class="mdi mdi-checkbox-blank-outline"></i
                      ><span class="hide-menu"> Suppliers Database </span></a>
                  </li>
                  
                </ul>
              </li>
              <?php } else if($_SESSION['code_type'] == "Employee" && $_SESSION['post_type'] == "OM"){ ?>
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                  <i class="mdi mdi-clipboard-text-clock"></i>
                  <span class="hide-menu">Assets Management</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="fixed_asset_cat.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Assets Category </span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="asset_docs.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Document Types</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="asset_location.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Locations</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="vendor.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Vendors</span></a>
                  </li>
                  <li><hr/></li>
                  <li class="sidebar-item">
                    <a href="fixed_asset_item.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Asset Units</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="accountability.php" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Accountability</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Car Maintenance</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Repair and Maintenance</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Schedule Repair<br/>and Maintenance</span></a>
                  </li>
                  <li><hr/></li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Assets Status Report</span></a>
                  </li>
                </ul>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                  <i class="mdi mdi-clipboard-check-multiple-outline"></i>
                  <span class="hide-menu">Office Supplies Inventory</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Supplies Category</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Suppliers</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Items</span></a>
                  </li>
                  <li><hr/></li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Restocking</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Supplies Request</span></a>
                  </li>
                  <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                      <i class="mdi mdi-checkbox-blank-outline"></i>
                    <span class="hide-menu">Reports</span></a>
                    <ul aria-expanded="false" class="collapse first-level">
                      <li class="sidebar-item">
                        <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu">Low Stock Alert Report</span>
                        </a>
                      </li>
                      <li class="sidebar-item">
                        <a href="#" class="sidebar-link"><i class="mdi mdi-checkbox-blank-circle-outline"></i>
                          <span class="hide-menu">Inventory Status Report</span>
                        </a>
                      </li>
                      
                    </ul>
                  </li>
                </ul>
              </li>
              <?php }  ?>
              <li class="sidebar-item">
                <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false" href="./php/logout.php" onclick="return confirm('Are you sure you want to Logout?');"><i class="mdi mdi-exit-to-app"></i>
                  <span class="hide-menu">Logout</span></a>
              </li>
              
            </ul>
          </nav>
          <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
      </aside>