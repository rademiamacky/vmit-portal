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

	$ref_no = $_SESSION['domain'].date("ym");
	$qref = "SELECT MAX(ref_no) AS ref_no FROM cash_exp WHERE ref_no LIKE '$ref_no%'";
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
	
	$amount_due = ($_POST['amount_due'] != "" ? $_POST['amount_due'] : 0);
	$amount_vat = ($_POST['amount_vat'] != "" ? $_POST['amount_vat'] : 0);
	$amount_total = ($_POST['amount_total'] != "" ? $_POST['amount_total'] : 0);

	$query = "INSERT cash_exp SET id = '".$_POST['id']."',
		ref_no = '".$ref_no."',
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
		