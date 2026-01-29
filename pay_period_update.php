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

	$qchk = "SELECT * FROM pay_period WHERE payroll_date = '".$_POST['payroll_date']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Payroll Date already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    //CHECK DATE & TIME VALIDITY
    if($_POST['payroll_from'] > $_POST['payroll_to'] ){
        $result = array(
            'success' => false,
            'message' => "Invalid date range of leave application. No record has been saved."
            );
        $str = json_encode($result);
        echo $str; 
        exit;
    }

	$w_tax = ($_POST['w_tax'] != "" ? $_POST['w_tax'] : "N");
	$w_sss = ($_POST['w_sss'] != "" ? $_POST['w_sss'] : "N");
	$w_phic = ($_POST['w_phic'] != "" ? $_POST['w_phic'] : "N");
	$w_hdmf = ($_POST['w_hdmf'] != "" ? $_POST['w_hdmf'] : "N");
	$w_13th_mo = ($_POST['w_13th_mo'] != "" ? $_POST['w_13th_mo'] : "N");

	$query = "UPDATE pay_period SET 
        payroll_from = '".$_POST['payroll_from']."',
		payroll_to = '".$_POST['payroll_to']."',
        payroll_date = '".$_POST['payroll_date']."',
		w_tax = '".$w_tax."',
		w_sss = '".$w_sss."',
		w_phic = '".$w_phic."',
		w_hdmf = '".$w_hdmf."',
		w_13th_mo = '".$w_13th_mo."',
		freq = '".$_POST['freq']."',
		encoded_by_id = '".$_SESSION['login_id']."',
		date_log = NOW()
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
		