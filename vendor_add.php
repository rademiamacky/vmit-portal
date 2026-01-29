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

	$qchk = "SELECT * FROM supplier WHERE name_supplier = '".$_POST['name_supplier']."' AND subsidiary_id = '".$_POST['subsidiary_id']."' AND vendor = 'Y'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Supplier Name already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	$code_supplier = date("Ym");
	$qref = "SELECT MAX(code_supplier) AS code_supplier FROM supplier WHERE code_supplier LIKE '$code_supplier%'";
	$rRef = $conn->query($qref);
	if($rRef->rowCount() > 0){
		if($rowRef = $rRef->fetch(PDO::FETCH_ASSOC)){
			if($rowRef['code_supplier'] != ""){
				$ref_no_ = substr($rowRef['code_supplier'], -3);
				$ref_no_++;
				$code_supplier = $code_supplier . str_pad($ref_no_, 3 ,"0", STR_PAD_LEFT);	
			}else{
				$code_supplier = $code_supplier . "001";
			}
		}
	}else{
		$code_supplier = $code_supplier . "001";
	}
	$query = "INSERT supplier SET id = '".$_POST['id']."',
		code_supplier = '".$code_supplier."',
		name_supplier = '".$_POST['name_supplier']."',
		bus_style = '".$_POST['bus_style']."',
		complete_address = '".$_POST['complete_address']."',
		contact_no = '".$_POST['contact_no']."',
		vmit_sup_no ='',
		email = '".$_POST['email']."',
		contact_person = '',
		image_file = '',
		terms_no = 0,
		pay_terms = '',
		tin = '".$_POST['tin']."',
		website = '".$_POST['website']."',
		bank = '',
		bank_acct_name = '',
		bank_acct_no = '',
		remarks = '". urlencode($_POST['remarks'])."',
		login_id = '".$_SESSION['login_id']."',
		last_update = NOW(),
		subsidiary_id = '".$_POST['subsidiary_id']."',
		supplier_tax_type_id = '".$_POST['supplier_tax_type_id']."',
		vendor = 'Y'";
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
		