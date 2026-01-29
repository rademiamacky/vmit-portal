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

	$qchk = "SELECT * FROM holiday WHERE date_holiday = '".$_POST['date_holiday']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Date already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
	

	$query = "UPDATE holiday SET 
		date_holiday = '".$_POST['date_holiday']."',
		name_holiday = '". str_replace("'", "", $_POST['name_holiday'])."',
		hol_type = '".$_POST['hol_type']."',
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