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

	
	$pay_amount = ($_POST['pay_amount'] != "" ? $_POST['pay_amount'] : 0);
	
	$query = "UPDATE pay_sched SET
		pay_date = '".$_POST['pay_date']."',
		repeat_type = '".$_POST['repeat_type']."',
		description = '".urlencode($_POST['description'])."',
		pay_amount = '".$pay_amount."',
		encoded_by_id = '".$_SESSION['login_id']."',
		date_log = NOW()
		WHERE  id = '".$_POST['id']."'";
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
		