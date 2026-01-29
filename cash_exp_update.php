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

	
	$amount_due = ($_POST['amount_due'] != "" ? $_POST['amount_due'] : 0);
	$amount_vat = ($_POST['amount_vat'] != "" ? $_POST['amount_vat'] : 0);
	$amount_total = ($_POST['amount_total'] != "" ? $_POST['amount_total'] : 0);

	$query = "UPDATE cash_exp SET 
		date_trans = '".$_POST['date_trans']."',
		supplier_id = '".$_POST['supplier_id']."',
		payee = '".urlencode($_POST['payee'])."',
		cost_center_id = '".$_POST['cost_center_id']."',
		subsidiary_id = '".$_POST['subsidiary_id']."',
		account_id = '".$_POST['account_id']."',
		amount_due = '".$amount_due."',
		amount_vat = '".$amount_vat."',
		amount_total = '".$amount_total."',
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
		