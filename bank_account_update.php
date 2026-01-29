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

	$qchk = "SELECT * FROM bank_account WHERE bank_name = '".$_POST['bank_name']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Bank Name already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	$qchk = "SELECT * FROM bank_account WHERE account_no = '".$_POST['account_no']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Account No. already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	
	$query = "UPDATE bank_account SET 
        bank_id = '".$_POST['bank_id']."',
		account_id = '".$_POST['account_id']."',
		bank_name = '".$_POST['bank_name']."',
        account_no = '".$_POST['account_no']."',
        subsidiary_id = '".$_POST['subsidiary_id']."',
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
		