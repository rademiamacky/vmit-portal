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

	$qchk = "SELECT * FROM collection WHERE or_no = '".$_POST['or_no']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "O.R. No. already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
	$total_amount = ($_POST['total_amount'] != "" ? $_POST['total_amount'] : 0);
	$tax_amount = ($_POST['tax_amount'] != "" ? $_POST['tax_amount'] : 0);
	$collected_amount = $total_amount - $tax_amount;

	$query = "INSERT collection SET id = '".$_POST['id']."',
		collection_date = '".$_POST['collection_date']."',
		ref_no = '".$_POST['ref_no']."',
		or_date = '".$_POST['or_date']."',
		or_no = '".$_POST['or_no']."',
		subsidiary_id = '".$_POST['subsidiary_id']."',
		client_id = '".$_POST['client_id']."',
		total_amount = '".$total_amount."',
		tax_amount = '".$tax_amount."',
		collected_amount = '".$collected_amount."',
		remarks = '".urlencode($_POST['remarks'])."',
		prepared_by_id = '".$_SESSION['login_id']."',
		encoded_by_id = '".$_SESSION['login_id']."',
		date_log = NOW()";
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
		