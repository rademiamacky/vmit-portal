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

	$qchk = "SELECT * FROM ".$_POST['table']." WHERE vlts_trip_ticket_id = '".$_POST['vlts_trip_ticket_id']."' AND id != '".$_POST['id']."'";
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
	$query = "UPDATE ".$_POST['table']." SET 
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
		vlts_invoice_no = '$ref_no'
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
		