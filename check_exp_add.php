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

	$qchk = "SELECT * FROM check_exp WHERE check_no = '".$_POST['check_no']."'";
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

	$ref_no = date("ym");
	$qref = "SELECT MAX(ref_no) AS ref_no FROM check_exp WHERE ref_no LIKE '$ref_no%'";
	$rRef = $conn->query($qref);
	if($rRef->rowCount() > 0){
		if($rowRef = $rRef->fetch(PDO::FETCH_ASSOC)){
			if($rowRef['ref_no'] != ""){
				$ref_no_ = substr($rowRef['ref_no'], -3);
				$ref_no_++;
				$ref_no = $ref_no . str_pad($ref_no_, 3 ,"0", STR_PAD_LEFT);	
			}else{
				$ref_no = $ref_no . "001";
			}
		}
	}else{
		$ref_no = $ref_no . "001";
	}
	
	$check_amount = ($_POST['check_amount'] != "" ? $_POST['check_amount'] : 0);

	$query = "INSERT check_exp SET id = '".$_POST['id']."',
		ref_no = '".$ref_no."',
		check_date = '".$_POST['check_date']."',
		supplier_id = '".$_POST['supplier_id']."',
		payee = '".urlencode($_POST['payee'])."',
		check_no = '".$_POST['check_no']."',
		cost_center_id = '".$_POST['cost_center_id']."',
		subsidiary_id = '".$_POST['subsidiary_id']."',
		check_amount = '".$check_amount."',
		cancel = 'N',
		remarks = '".urlencode($_POST['remarks'])."',
		received_by_id = '".$_POST['received_by_id']."',
		approved_by_id = '".$_POST['approved_by_id']."',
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
		