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

	if(!isset($_SESSION['login_id'])){
		$result = array(
				'success' => false,
				'message' => "Your session has expired. Please relogin."
				);
		$str = json_encode($result);
		echo $str;
		exit;
	}

	$qchk = "SELECT * FROM check_exp WHERE check_no = '".$_POST['check_no']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Check No. already exists. No record saved."
					);
		$str = json_encode($result);
		echo $str; 
		exit;
	
	}
	
	$check_amount = ($_POST['check_amount'] != "" ? $_POST['check_amount'] : 0);

	$query = "UPDATE check_exp SET 
		check_date = '".$_POST['check_date']."',
		supplier_id = '".$_POST['supplier_id']."',
		payee = '".urlencode($_POST['payee'])."',
		check_no = '".$_POST['check_no']."',
		cost_center_id = '".$_POST['cost_center_id']."',
		subsidiary_id = '".$_POST['subsidiary_id']."',
		check_amount = '".$check_amount."',
		cancel = '".$_POST['cancel']."',
		remarks = '".urlencode($_POST['remarks'])."',
		received_by_id = '".$_POST['received_by_id']."',
		approved_by_id = '".$_POST['approved_by_id']."'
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
		