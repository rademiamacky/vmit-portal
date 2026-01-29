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

	$amount = $_REQUEST["amount"];
	$supplier_id = $_REQUEST['supplier_id'];
	$str = 0;
	if($supplier_id != ""){
		$vat_type_id = select_value_by_id($conn, $supplier_id, "supplier_tax_type_id", "supplier");
		$vat_type = select_value_by_id($conn, $vat_type_id, "desc_supplier_tax_type", "supplier_tax_type");
		if(strpos($vat_type, "VAT REG") !== false){
			$str =  (($amount / 1.12) * 0.12);
			
		}
	}
	echo $str;
?>