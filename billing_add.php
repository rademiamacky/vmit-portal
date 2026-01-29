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

	if($_POST['invoice_no'] != ""){
		$qchk = "SELECT * FROM billing WHERE invoice_no = '".$_POST['invoice_no']."'";
		$rchk = $conn->query($qchk);
		if($rchk->rowCount() > 0){
			$result = array(
					'success' => false,
					'message' => "Invoice No. already exists. No record saved."
					);
			$str = json_encode($result);
			echo $str; 
			exit;
		}
	}
	
	$ref_no = "BS-".date("Ym");
	$qref = "SELECT MAX(bs_no) AS trip_no FROM ".$_POST['table']." WHERE bs_no LIKE '$ref_no%'";
	$rRef = $conn->query($qref);
	if($rRef->rowCount() > 0){
		if($rowRef = $rRef->fetch(PDO::FETCH_ASSOC)){
			if($rowRef['trip_no'] != ""){
				$ref_no_ = substr($rowRef['trip_no'], -3);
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
	$amount_billed = ($_POST['amount_billed'] != "" ? $_POST['amount_billed'] : 0);
	

	$query = "INSERT billing SET id = '".$_POST['id']."',
		bill_date = '".$_POST['bill_date']."',
		due_date = '".$_POST['due_date']."',
		bs_no = '".$ref_no."',
		invoice_no = '".$_POST['invoice_no']."',
		terms = '".$_POST['terms']."',
		subsidiary_id = '".$_POST['subsidiary_id']."',
		client_id = '".$_POST['client_id']."',
		client_principal_id = '".$_POST['client_principal_id']."',
		vmit_po_m_id = '".$_POST['po_m_id']."',
		vlts_trip_ticket_id = '".$_POST['vlts_trip_ticket_id']."',
		vpms_operation_id = '".$_POST['vpms_operation_id']."',
		vmcs_operation_id = '',
		vsa_operation_id = '',
		ref_no = '".$ref_no."',
		amount_due = '".$amount_due."',
		amount_vat = '".$amount_vat."',
		amount_disc = '0',
		amount_billed = '".$amount_billed."',
		filename = '".$_POST['filename']."',
		prepared_by_id = '".$_SESSION['login_id']."',
		login_id = '".$_SESSION['login_id']."',
		last_update = NOW(),
		client_ref_no = '".$_POST['client_ref_no']."',
		vlts_ref_no = '".$_POST['vlts_ref_no']."',
		trans_no = '".$_POST['trans_no']."'";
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
		