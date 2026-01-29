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

	$qchk = "SELECT * FROM collection_item WHERE billing_id = '".$_POST['billing_id']."' AND collection_id = '".$_POST['collection_id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Item already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
	
	$billing_amount = select_value_by_id($conn, $_POST['billing_id'], "amount_billed", "billing");
	$billing_amount = ($billing_amount != "" ? $billing_amount : 0);

	$vlts_trip_ticket_id = select_value_by_id($conn, $_POST['billing_id'], "vlts_trip_ticket_id", "billing");
	$vmit_po_m_id = select_value_by_id($conn, $_POST['billing_id'], "vmit_po_m_id", "billing");
	$vpms_operation_id = select_value_by_id($conn, $_POST['billing_id'], "vpms_operation_id", "billing");
	$vmcs_operation_id = select_value_by_id($conn, $_POST['billing_id'], "vmcs_operation_id", "billing");
	$vsa_operation_id = select_value_by_id($conn, $_POST['billing_id'], "vsa_operation_id", "billing");

	$query = "INSERT collection_item SET id = UUID(),
		collection_id = '".$_POST['collection_id']."',
		billing_id = '".$_POST['billing_id']."',
		billing_amount = '".$billing_amount."',
		vmit_po_m_id = '".$vmit_po_m_id."',
		vlts_trip_ticket_id = '".$vlts_trip_ticket_id."',
		vpms_operation_id = '".$vpms_operation_id."',
		vmcs_operation_id = '".$vmcs_operation_id."',
		vsa_operation_id = '".$vsa_operation_id."'";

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
		