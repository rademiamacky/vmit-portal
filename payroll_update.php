<?php
    require("./php/conn.php");
    require("./php/functions.php");
    
    session_start();
    date_default_timezone_set('Asia/Manila');
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

	$str = "";
    $payroll_id = $_POST['payroll_id'];
    $basic_pay = ($_POST['basic_pay'] != "" ? str_replace(",", "", $_POST['basic_pay']) : 0);
    $reg_hol_pay = ($_POST['reg_hol_pay'] != "" ? str_replace(",", "", $_POST['reg_hol_pay']) : 0);
    $spc_hol_pay = ($_POST['spc_hol_pay'] != "" ? str_replace(",", "", $_POST['spc_hol_pay']) : 0);
    $leave_pay = ($_POST['leave_pay'] != "" ? str_replace(",", "", $_POST['leave_pay']) : 0);
    $ot_pay = ($_POST['ot_pay'] != "" ? str_replace(",", "", $_POST['ot_pay']) : 0);
    $allowance = ($_POST['allowance'] != "" ? str_replace(",", "", $_POST['allowance']) : 0);
    $other_income = ($_POST['other_income'] != "" ? str_replace(",", "", $_POST['other_income']) : 0);
    $pay_13th = ($_POST['pay_13th'] != "" ? str_replace(",", "", $_POST['pay_13th']) : 0);
    $late_ded = ($_POST['late_ded'] != "" ? str_replace(",", "", $_POST['late_ded']) : 0);
    $ut_ded = ($_POST['ut_ded'] != "" ? str_replace(",", "", $_POST['ut_ded']) : 0);
    $absences_ded = ($_POST['absences_ded'] != "" ? str_replace(",", "", $_POST['absences_ded']) : 0);
    $loans_ded = ($_POST['loans_ded'] != "" ? str_replace(",", "", $_POST['loans_ded']) : 0);
    $other_ded = ($_POST['other_ded'] != "" ? str_replace(",", "", $_POST['other_ded']) : 0);
    $sss_ee = ($_POST['sss_ee'] != "" ? str_replace(",", "", $_POST['sss_ee']) : 0);
    $sss_ec_ee = ($_POST['sss_ec_ee'] != "" ? str_replace(",", "", $_POST['sss_ec_ee']) : 0);
    $sss_wisp_ee = ($_POST['sss_wisp_ee'] != "" ? str_replace(",", "", $_POST['sss_wisp_ee']) : 0);
    $phic_ee = ($_POST['phic_ee'] != "" ? str_replace(",", "", $_POST['phic_ee']) : 0);
    $hdmf_ee = ($_POST['hdmf_ee'] != "" ? str_replace(",", "", $_POST['hdmf_ee']) : 0);
    $wtax = ($_POST['wtax'] != "" ? str_replace(",", "", $_POST['wtax']) : 0);
    
    $gross_pay = $basic_pay + $reg_hol_pay + $spc_hol_pay + $leave_pay + $ot_pay + $other_income + $pay_13th + $allowance;
    $gross_ded = $late_ded + $ut_ded + $absences_ded + $loans_ded + $other_ded + $sss_ee + $sss_ec_ee + $sss_wisp_ee + $phic_ee + $hdmf_ee + $wtax;
    $net_pay = $gross_pay - $gross_ded;

    $query = "UPDATE payroll SET 
        reg_hol_pay = '".$reg_hol_pay."',
        spc_hol_pay = '".$spc_hol_pay."',
        leave_pay = '".$leave_pay."',
        ot_pay = '".$ot_pay."',
        other_income = '".$other_income."',
        allowance = '".$allowance."',
        pay_13th = '".$pay_13th."',
        gross_pay = '".$gross_pay."',
        late_ded = '".$late_ded."',
        ut_ded = '".$ut_ded."',
        absences_ded = '".$absences_ded."',
        loans_ded = '".$loans_ded."',
        other_ded = '".$other_ded."',
        sss_ee = '".$sss_ee."',
        sss_ec_ee = '".$sss_ec_ee."',
        sss_wisp_ee = '".$sss_wisp_ee."',
        phic_ee = '".$phic_ee."',
        hdmf_ee = '".$hdmf_ee."',
        wtax = '".$wtax."',
        gross_ded = '".$gross_ded."',
        net_pay = '".$net_pay."',
        posted = '".$_POST['posted']."'
        WHERE id = '".$_POST['payroll_id']."' ";
    $conn->query($query);
    echo "Record saved successfully.";
?>
		