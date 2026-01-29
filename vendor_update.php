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

	$qchk = "SELECT * FROM supplier WHERE name_supplier = '".$_POST['name_supplier']."' 
        AND subsidiary_id = '".$_POST['subsidiary_id']."' AND vendor = 'Y' AND id != '".$_POST['id']."'";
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

	$query = "UPDATE supplier SET 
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
		supplier_tax_type_id = '".$_POST['supplier_tax_type_id']."',
		vendor = 'Y'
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
		