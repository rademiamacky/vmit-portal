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

	$qchk = "SELECT * FROM post WHERE code_post = '".$_POST['code_post']."'";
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

	$query = "INSERT post SET id = '".$_POST['id']."',
		code_post = '".$_POST['code_post']."',
		name_post = '".$_POST['name_post']."',
		approver_post_id = '".$_POST['approver_post_id']."',
		details = '".urlencode($_POST['details'])."',
		login_id = '".$_SESSION['login_id']."',
		last_update = NOW(),
		mgt_level = '".$_POST['mgt_level']."'";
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
		