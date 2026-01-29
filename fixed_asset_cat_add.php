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

	$qchk = "SELECT * FROM fixed_asset_cat WHERE fixed_asset_cat_code = '".$_POST['fixed_asset_cat_code']."'";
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

	$qchk = "SELECT * FROM fixed_asset_cat WHERE fixed_asset_cat_name = '".$_POST['fixed_asset_cat_name']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Name already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	
	$query = "INSERT fixed_asset_cat SET id = '".$_POST['id']."',
        fixed_asset_cat_code = '".$_POST['fixed_asset_cat_code']."',
		fixed_asset_cat_name = '".$_POST['fixed_asset_cat_name']."',
		account_id = '".$_POST['account_id']."',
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
		