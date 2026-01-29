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

	$qchk = "SELECT * FROM emp WHERE lname = '".$_POST['lname']."' AND fname = '".$_POST['fname']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Employee already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	$late_exempt = ($_POST['late_exempt'] != "" ? $_POST['late_exempt'] : "N");
	$ut_exempt = ($_POST['ut_exempt'] != "" ? $_POST['ut_exempt'] : "N");
	$dtr_exempt = ($_POST['dtr_exempt'] != "" ? $_POST['dtr_exempt'] : "N");
	$w_wtax = ($_POST['w_wtax'] != "" ? $_POST['w_wtax'] : "N");
	$w_wtax_5 = ($_POST['w_wtax_5'] != "" ? $_POST['w_wtax_5'] : "N");
	$w_hol = ($_POST['w_hol'] != "" ? $_POST['w_hol'] : "N");
	$allowance = ($_POST['allowance'] != "" ? $_POST['allowance'] : 0);

	$query = "UPDATE emp SET 
		emp_no = '".$_POST['emp_no']."',
		lname = '".$_POST['lname']."',
		fname = '".$_POST['fname']."',
		mname = '".$_POST['mname']."',
		mobile_no = '".$_POST['mobile_no']."',
		email = '".$_POST['email']."',
		address = '".$_POST['address']."',
		gender = '".$_POST['gender']."',
		cstatus = '".$_POST['cstatus']."',
		bdate = '".date("Y-m-d", strtotime($_POST['bdate']))."',
		hired_date = '".($_POST['hired_date'] != "" ? date("Y-m-d", strtotime($_POST['hired_date'])) : "1970-01-01")."',
		resigned_date = '1970-01-01',
		post_id = '".$_POST['post_id']."',
		dept_id = '".$_POST['dept_id']."',
		subsidiary_id = '".$_POST['subsidiary_id']."',
		sss_no = '".$_POST['sss_no']."',
		phic_no = '".$_POST['phic_no']."',
		hdmf_no = '".$_POST['hdmf_no']."',
		bank_acct_no = '".$_POST['bank_acct_no']."',
		bank = '".$_POST['bank']."',
		tin = '".$_POST['tin']."',
		day_rate = '". str_replace(",", "", $_POST['day_rate'])."',
		month_rate = '". str_replace(",", "", $_POST['month_rate'])."',
		pay_group_id = '".$_POST['pay_group_id']."',
		shift_id = '".$_POST['shift_id']."',
		late_exempt = '".$late_exempt."',
		ut_exempt = '".$ut_exempt."',
		dtr_exempt = '".$dtr_exempt."',
		w_wtax = '".$w_wtax."',
		w_wtax_5 = '".$w_wtax_5."',
		w_hol = '".$w_hol."',
		image_file = '".$_POST['image_file']."',
		dig_signature = '".$_POST['dig_signature']."',
		emergency_contact_name = '".$_POST['emergency_contact_name']."',
		emergency_contact_no = '".$_POST['emergency_contact_no']."',
		emergency_contact_relation = '".$_POST['emergency_contact_relation']."',
		login_name = '".$_POST['login_name']."',
		login_pass = '".$_POST['login_pass']."',
		active = '".$_POST['active']."',
		comp_email = '".$_POST['comp_email']."',
		blood_type = '".$_POST['blood_type']."',
		remarks = '".urlencode($_POST['remarks'])."',
		login_id = '".$_SESSION['login_id']."',
		last_update = NOW(),
		allowance = '".$allowance."',
		date_reg = '".($_POST['date_reg'] != "" ? date("Y-m-d", strtotime($_POST['date_reg'])) : "1970-01-01")."'
		WHERE id = '".$_POST['id']."'";
	$res = $conn->query($query);
	try{
		$result = array(
				'success' => true,
				'message' => "Record saved successfully."
				);
		$str = json_encode($result);
		
	}catch(PDOException $e){
		$result = array(
				'success' => false,
				'message' => "Error saving. ". $e
				);
		$str = json_encode($result);
		
	}
	echo $str;
?>
		