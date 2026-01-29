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

	$qchk = "SELECT * FROM ".$_POST['table']." WHERE vlts_trip_ticket_id = '".$_POST['vlts_trip_ticket_id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Record already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
	$ref_no = "BS-".date("Ym");
	$qref = "SELECT MAX(vlts_invoice_no) AS trip_no FROM ".$_POST['table']." WHERE vlts_invoice_no LIKE '$ref_no%'";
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

	//$bill_date = str_replace(",", "", $_POST['unit_price']) + str_replace(",", "", $_POST['vat_amount']);
	$query = "INSERT ".$_POST['table']." SET id = '".$_POST['id']."',
		vlts_clients_id = '".$_POST['vlts_clients_id']."',
		vlts_clients_agent_id = '".$_POST['vlts_clients_agent_id']."',
		vlts_trip_ticket_id = '".$_POST['vlts_trip_ticket_id']."',
		bill_date = '".date("Y-m-d", strtotime($_POST['bill_date']))."',
		due_date = '".(isset($_POST['due_date']) && $_POST['due_date'] != '' ? date("Y-m-d", strtotime($_POST['due_date'])) : "1970-01-01")."',
		invoice_no = '".$_POST['invoice_no']."',
		terms = '".$_POST['terms']."',
		qty = '".$_POST['qty']."',
		unit = '".$_POST['unit']."',
		description = '".urlencode($_POST['description'])."',
		unit_price = '".str_replace(",", "", $_POST['unit_price'])."',
		bill_amount = '".str_replace(",", "", $_POST['amount_due'])."',
		vat_amount = '".str_replace(",", "", $_POST['vat_amount'])."',
		amount_due = '".str_replace(",", "", $_POST['amount_due'])."',
		filename = '".$_POST['filename']."',
		prepared_by_id = '". $_SESSION['login_id']."',
		login_id = '". $_SESSION['login_id']."',
		last_update = NOW(), 
		vlts_invoice_no = '$ref_no'";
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
		