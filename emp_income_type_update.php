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

	$qchk = "SELECT * FROM emp_income_type WHERE emp_id = '".$_POST['emp_id']."' AND income_type_id = '".$_POST['income_type_id']."' AND (effective_date_from BETWEEN '".$_POST['effective_date_from']."' AND '".$_POST['effective_date_to']."') AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Employee has still active similar other income. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $qchk = "SELECT * FROM emp_income_type WHERE emp_id = '".$_POST['emp_id']."' AND income_type_id = '".$_POST['income_type_id']."' AND (effective_date_to BETWEEN '".$_POST['effective_date_from']."' AND '".$_POST['effective_date_to']."') AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Employee has still active similar other income. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	$query = "UPDATE emp_income_type SET 
        emp_id = '".$_POST['emp_id']."',
		income_type_id = '".$_POST['income_type_id']."',
        trans_date = '".$_POST['trans_date']."',
        effective_date_from = '".$_POST['effective_date_from']."',
        effective_date_to = '".$_POST['effective_date_to']."',
        income_amount = '".str_replace(",","", $_POST['income_amount'])."',
        freq = '".$_POST['freq']."',
        remarks = '".$_POST['remarks']."',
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
		