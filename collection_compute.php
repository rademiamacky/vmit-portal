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

	$total = get_sum($conn, "collection_item", "billing_amount",  " collection_id = '".$_POST['id']."' ");
	if($total == ""){
		$total = 0;
	}

	$pct = 0;
	$subsidiary_id = $_POST['subsidiary_id'];
	$code_subsidiary = select_value_by_id($conn, $subsidiary_id, "code_subsidiary", "subsidiary");
	if($code_subsidiary == "VMIT"){
		$pct = 0.01;
	}else if($code_subsidiary == "VLTS"){
		$pct = 0.02;
	}else if($code_subsidiary == "VPMS"){
		$pct = 0.01;
	}

	$wtax = $total * $pct;
	$collected_amount = $total - $wtax;
 	
 	$result = array(
				'total_amount' => $total, 
				'tax_amount' => $wtax,
				'collected_amount' => $collected_amount
				);
	$str = json_encode($result);
		
	
	echo $str;
?>
		