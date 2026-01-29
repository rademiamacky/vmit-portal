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

	$qchk = "SELECT * FROM supplier_tax_type WHERE code_supplier_tax_type = '".$_POST['code_supplier_tax_type']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Code already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	$qchk = "SELECT * FROM supplier_tax_type WHERE desc_supplier_tax_type = '".$_POST['desc_supplier_tax_type']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Description already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	$tax_pct = ($_POST['tax_pct'] == "" ? 0 : $_POST['tax_pct']);	

	$query = "UPDATE supplier_tax_type SET 
		code_supplier_tax_type = '".$_POST['code_supplier_tax_type']."',
		desc_supplier_tax_type = '".$_POST['desc_supplier_tax_type']."',
		tax_pct = '$tax_pct',
		login_id = '".$_SESSION['login_id']."',
		last_update = NOW()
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
		