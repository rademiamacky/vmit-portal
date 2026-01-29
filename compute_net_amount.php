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
    $tax_amt = 0;
	$amount = $_REQUEST["term"];
	$supplier_id = $_REQUEST['supplier_id'];
    $supplier_tax_type_id = select_value_by_id($conn, $supplier_id, "supplier_tax_type_id", "supplier");
    $tax_pct = select_value_by_id($conn, $supplier_tax_type_id, "tax_pct", "supplier_tax_type"); 
    if($tax_pct > 0){
        $tax_amt = ($amount / 1.12);
    }else{
        $tax_amt = $amount;
    }
	echo $tax_amt;
?>
