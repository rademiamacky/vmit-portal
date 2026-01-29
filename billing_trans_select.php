<?php
	require("./php/conn.php");
    require("./php/functions.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

	$id = $_POST['id'];
	$subsidiary_id = $_POST['subsidiary_id'];
	$billing_id = $_POST['billing_id'];
	$code_subsidiary = select_value_by_id($conn, $subsidiary_id, "code_subsidiary", "subsidiary");

	$conn->query("DELETE FROM billing_item WHERE billing_id = '$billing_id'");
	$str = "";
	if($code_subsidiary == "VMIT"){
		$query = "SELECT * FROM po_c WHERE po_m_id = '".$id."' ORDER BY order_no";
		$res = $conn->query($query);
		$rowno = 0;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$rowno++;

			$name_item = select_value_by_id($conn, $row['item_id'], "name_item", "item");
			$unit = select_value_by_id($conn, $row['item_id'], "unit", "item");
			$unit_cost = select_value_by_id($conn, $row['item_id'], "unit_cost", "item"); 
			$amount = $unit_cost * $row['qty'];
			
			$queryInsert = "INSERT billing_item SET id = UUID(),
				billing_id = '".$billing_id."',
				qty = '".$row['qty']."',
				unit = '".$row['unit']."',
				desc_item = '".urldecode($name_item)."',
				unit_price = '".$unit_cost."',
				amount = '".$amount."',
				trans_id = '".$row['id']."',
				trans_type = '".$code_subsidiary."',
				order_no = '".$row['order_no']."'";
			$conn->query($queryInsert);
			$str .= $queryInsert . "<br/>";
		}
	}else if($code_subsidiary == "VLTS"){
		$query = "SELECT * FROM vlts_trip_ticket WHERE id = '".$id."'";
		$res = $conn->query($query);
		$rowno = 0;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$rowno++;

			$bill_amount = get_field_value($conn, $row['vlts_rate_id'], "rate_amount", "vlts_rate");
			$bill_amount += get_field_value($conn, $row['vlts_rate_id'], "trade_disc", "vlts_rate");
			//$bill_amount += $row['other_fees'] + $row['overtime_rate'];

			$details = "VESSEL NAME : ". $row['vessel_name'] . "\n";
			$details .= "PICK UP : ". $row['pickup_point'] . "\n";
			$details .= "DROP OFF : ". $row['dropoff_point'] . "\n";
			$details .= "TIME : ". $row['pickup_arrival_time'] . "H\n";
			//$details .= "WAITING TIME / OT : ". $row['overtime'] . "\n";
			//$details .= "OTHER FEE : ". number_format($row['other_fees'], 2) . "\n";
			//$details .= "COORDINATOR : ". get_field_value($conn, $row['contact_person_id'], "CONCAT(fname, ' ', lname)", "vlts_clients_person") . "\n";
			//$details .= "PASSENGER NAME : \n";
			//$query_sub = "SELECT * FROM vlts_trip_ticket_c WHERE vlts_trip_ticket_id = '".$row['id']."'";
			//$res_sub = $conn->query($query_sub);
			//while($row_sub = $res_sub->fetch(PDO::FETCH_ASSOC)){
			//	$details .= "   ". $row_sub['lname'] . ", ". $row_sub['fname'] . "\n";
			//}
			//INSERT RATE FIRST
			$queryInsert = "INSERT billing_item SET id = UUID(),
				billing_id = '$billing_id',
				qty = 1,
				unit = 'WAY',
				desc_item = '$details',
				unit_price = '$bill_amount',
				amount = '$bill_amount',
				trans_id = '".$row['id']."',
				trans_type = '$code_subsidiary',
				order_no = 1";
			$conn->query($queryInsert);

			//ADDITONAL
			if($row['addition'] > 0){
				$details = "ADDITONAL PICK UP / DROP OFF :";
				$queryInsert = "INSERT billing_item SET id = UUID(),
					billing_id = '$billing_id',
					qty = '0',
					unit = '',
					desc_item = '$details',
					unit_price = '".$row['addition']."',
					amount = '".$row['addition']."',
					trans_id = '".$row['id']."',
					trans_type = '$code_subsidiary',
					order_no = 2";
					echo $queryInsert;
				$conn->query($queryInsert);
			}

			//ot
			$details = "WAITING TIME / OT : ";
			if($row['addition'] > 0){
					$order_no = 3;
			}else{
					$order_no = 2;
			}
			if($row['overtime'] > 0){
				if($row['trip_date'] >= '2023-07-05'){
					$unit_ot = "250";
				}else{
					$unit_ot = "300";
				}
				$overtime = (is_decimal($row['overtime']) ? $row['overtime'] : number_format($row['overtime'], 0));
				$queryInsert = "INSERT billing_item SET id = UUID(),
					billing_id = '$billing_id',
					qty = ".$overtime.",
					unit = 'HR',
					desc_item = '$details',
					unit_price = '".$unit_ot."',
					amount = '".$row['overtime_rate']."',
					trans_id = '".$row['id']."',
					trans_type = '$code_subsidiary',
					order_no = $order_no";
					echo $queryInsert;
				$conn->query($queryInsert);
			}else{
				$queryInsert = "INSERT billing_item SET id = UUID(),
					billing_id = '$billing_id',
					qty = '0',
					unit = '',
					desc_item = '$details',
					unit_price = '0',
					amount = '0',
					trans_id = '".$row['id']."',
					trans_type = '$code_subsidiary',
					order_no = $order_no";
					echo $queryInsert;
				$conn->query($queryInsert);
			}
			$details = "TOLL / PARKING FEE : ";
			if($row['addition'] > 0){
					$order_no = 4;
			}else{
					$order_no = 3;
			}
			$queryInsert = "INSERT billing_item SET id = UUID(),
					billing_id = '$billing_id',
					qty = '0',
					unit = '',
					desc_item = '$details',
					unit_price = '".$row['other_fees']."',
					amount = '".$row['other_fees']."',
					trans_id = '".$row['id']."',
					trans_type = '$code_subsidiary',
					order_no = $order_no";
					echo $queryInsert;
			$conn->query($queryInsert);
			
			$details = "RT-PCR : ";
			if($row['addition'] > 0){
					$order_no = 5;
			}else{
					$order_no = 4;
			}
			$queryInsert = "INSERT billing_item SET id = UUID(),
					billing_id = '$billing_id',
					qty = '0',
					unit = '',
					desc_item = '$details',
					unit_price = '".$row['rtpcr']."',
					amount = '".$row['rtpcr']."',
					trans_id = '".$row['id']."',
					trans_type = '$code_subsidiary',
					order_no = $order_no";
					echo $queryInsert;
				$conn->query($queryInsert);

			$details = "OTHER EXPENSES : ";
			if($row['addition'] > 0){
					$order_no = 6;
			}else{
					$order_no = 5;
			}
			$queryInsert = "INSERT billing_item SET id = UUID(),
					billing_id = '$billing_id',
					qty = '0',
					unit = '',
					desc_item = '$details',
					unit_price = '".$row['other_fees2']."',
					amount = '".$row['other_fees2']."',
					trans_id = '".$row['id']."',
					trans_type = '$code_subsidiary',
					order_no = $order_no";
					echo $queryInsert;
				$conn->query($queryInsert);

			$details = "COORDINATOR : ". get_field_value($conn, $row['contact_person_id'], "CONCAT(fname, ' ', lname)", "vlts_clients_person") . "\n";
			$details .= "PASSENGER NAME : \n";
			$query_sub = "SELECT * FROM vlts_trip_ticket_c WHERE vlts_trip_ticket_id = '".$row['id']."'";
			$res_sub = $conn->query($query_sub);
			while($row_sub = $res_sub->fetch(PDO::FETCH_ASSOC)){
				$details .= "   ". $row_sub['lname'] . ", ". $row_sub['fname'] . "\n";
			}
			if($row['addition'] > 0){
					$order_no = 6;
			}else{
					$order_no = 5;
			}
			$queryInsert = "INSERT billing_item SET id = UUID(),
					billing_id = '$billing_id',
					qty = '0',
					unit = '',
					desc_item = '$details',
					unit_price = '0',
					amount = '0',
					trans_id = '".$row['id']."',
					trans_type = '$code_subsidiary',
					order_no = $order_no";
					echo $queryInsert;
				$conn->query($queryInsert);
			
		}
	}else if($code_subsidiary == "VPMS"){
		$query = "SELECT * FROM vpms_operation WHERE id = '".$id."'";
		$res = $conn->query($query);
		$rowno = 0;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$rowno++;

			$bill_amount = $row['bill_amount'];
			$vessel_provider_amount = select_value_by_id($conn, $row['vpms_service_rate_id'], "vessel_provider_amount", "vpms_service_rate");
			$service_amount = select_value_by_id($conn, $row['vpms_service_rate_id'], "service_amount", "vpms_service_rate");
			$td = select_value_by_id($conn, $row['vpms_service_rate_id'], "td", "vpms_service_rate");
			$unit_price = $vessel_provider_amount + $service_amount + $td;
			$amount = $unit_price * $row['qty'];

			$details = select_value_by_id($conn, $row['vpms_service_id'], "desc_service", "vpms_service");
			$details .= " by ". '"' . select_value_by_id($conn, $row['vpms_vessel_provider_c_id'], "vessel_name", "vpms_vessel_provider_c"); 
			$details .= '"';

			$queryInsert = "INSERT billing_item SET id = UUID(),
				billing_id = '".$billing_id."',
				qty = '".$row['qty']."',
				unit = '".$row['unit']."',
				desc_item = '".urldecode($details)."',
				unit_price = '".$unit_price."',
				amount = '".$amount."',
				trans_id = '".$row['id']."',
				trans_type = '".$code_subsidiary."',
				order_no = 1";
			$conn->query($queryInsert);
			
		}
	}
	echo $str;

?>
