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

	$subsidiary_id = $_POST['subsidiary_id'];
	$billing_id = $_POST['billing_id'];
	$code_subsidiary = select_value_by_id($conn, $subsidiary_id, "code_subsidiary", "subsidiary");
	$amount_due = 0;
	$amount_vat = 0;
	$amount_billed = 0;
	$trans_id = "";

	if($code_subsidiary == "VMIT"){
		$query = "SELECT amount, trans_id FROM billing_item WHERE billing_id = '$billing_id'";
		$res = $conn->query($query);
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$amount_due += $row['amount'];
			$trans_id = $row['trans_id'];
		}
		$clients_id = select_value_by_id($conn, $trans_id, "name_client", "clients");
		$bus_type = "LOCAL";
		$amount_vat = $amount_due * (12/100);
		$amount_billed = $amount_due + $amount_vat;
	}else if($code_subsidiary == "VLTS"){

		$query = "SELECT SUM(amount) AS amount, trans_id FROM billing_item WHERE billing_id = '$billing_id' GROUP BY trans_id";
		$res = $conn->query($query);
		if($row = $res->fetch(PDO::FETCH_ASSOC)){
			$amount_due = $row['amount'];
			$trans_id = $row['trans_id'];
		}
		$vlts_clients_agent_id = select_value_by_id($conn, $trans_id, "vlts_clients_agent_id", "vlts_trip_ticket");
		$vlts_clients_id = select_value_by_id($conn, $trans_id, "vlts_clients_id", "vlts_trip_ticket");
		$bus_type = "LOCAL";
		if($vlts_clients_agent_id != ""){
			$bus_type = select_value_by_id($conn, $vlts_clients_agent_id, "bus_type", "vlts_clients_agent");
		}
		if($bus_type == "LOCAL"){
			$amount_vat = $amount_due * (12/100);
		}
		$amount_billed = $amount_due + $amount_vat;
	}else{
		$query = "SELECT SUM(amount) AS amount, trans_id FROM billing_item WHERE billing_id = '$billing_id' GROUP BY trans_id";
		$res = $conn->query($query);
		if($row = $res->fetch(PDO::FETCH_ASSOC)){
			$amount_due = $row['amount'];
			$trans_id = $row['trans_id'];
		}
		$vpms_clients_principal_id = select_value_by_id($conn, $trans_id, "vpms_clients_principal_id", "vpms_operation");
		$vpms_clients_id = select_value_by_id($conn, $trans_id, "vpms_clients_id", "vpms_operation");
		$bus_type = "LOCAL";
		if($vpms_clients_principal_id != ""){
			$bus_type = select_value_by_id($conn, $vpms_clients_principal_id, "bus_type", "vpms_clients_principals");
		}
		if($bus_type == "LOCAL"){
			$amount_vat = $amount_due * (12/100);
		}
		$amount_billed = $amount_due + $amount_vat;
	}
	$str['amount_due'] = $amount_due;
	$str['amount_vat'] = $amount_vat;
	$str['amount_billed'] = $amount_billed;

	$str = json_encode($str);

	echo $str;

?>