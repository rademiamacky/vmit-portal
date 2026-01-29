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

	$qchk = "SELECT * FROM income_type WHERE code_income_type = '".$_POST['code_income_type']."'";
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

	$qchk = "SELECT * FROM income_type WHERE name_income_type = '".$_POST['name_income_type']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Income Name already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	$max_amount = ($_POST['max_amount'] != "" ? $_POST['max_amount'] : 0);

	$query = "INSERT income_type SET id = '".$_POST['id']."',
        code_income_type = '".$_POST['code_income_type']."',
		name_income_type = '".$_POST['name_income_type']."',
		max_amount = '".$_POST['max_amount']."',
		login_id = '".$_SESSION['login_id']."',
		last_update = NOW()";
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
		