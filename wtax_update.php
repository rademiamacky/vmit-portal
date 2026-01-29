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

	$qchk = "SELECT * FROM wtax WHERE freq = '".$_POST['freq']."' AND tax_amount_from = '".str_replace(",", "", $_POST['tax_amount_from'])."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Frequency with Taxable Income From already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
	$qchk = "SELECT * FROM wtax WHERE freq = '".$_POST['freq']."' AND tax_amount_to = '".str_replace(",", "", $_POST['tax_amount_to'])."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Frequency with Taxable Income To already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $tax_amount_from = ($_POST['tax_amount_from'] == "" ? 0 : str_replace(",", "",$_POST['tax_amount_from']));	
    $tax_amount_to = ($_POST['tax_amount_to'] == "" ? 0 : str_replace(",", "",$_POST['tax_amount_to']));	
    $fix_tax = ($_POST['fix_tax'] == "" ? 0 : str_replace(",", "",$_POST['fix_tax']));	
    $rate_excess = ($_POST['rate_excess'] == "" ? 0 : str_replace(",", "",$_POST['rate_excess']));

	$query = "UPDATE wtax SET 
        freq = '".$_POST['freq']."',
		tax_amount_from = '".$tax_amount_from."',
		tax_amount_to = '".$tax_amount_to."',
        fix_tax = '".$fix_tax."',
        rate_excess = '".$rate_excess."',
		encoded_by_id = '".$_SESSION['login_id']."',
		date_log = NOW()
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
		