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

	$str = "<table class='table table-striped table-bordered'>
		<tr style='background-color:black;color:white;text-align:center'>
			<th>INVOICE NO.</th>
			<th>DATE</th>
			<th>AMOUNT</th></tr>";
	//replace this variable with appropriate field name
	$ref_no = $_REQUEST["term"];
	$code_subsidiary = select_value_by_id($conn, $_REQUEST['subsidiary_id'], "code_subsidiary", "subsidiary");
	$query = "SELECT * FROM billing
		WHERE invoice_no LIKE '%$ref_no%' 
		AND subsidiary_id = '".$_REQUEST['subsidiary_id']."'
		AND client_id = '".$_REQUEST['client_id']."'
		AND id NOT IN (SELECT billing_id FROM collection_item WHERE collection_id IN (SELECT id FROM collection))
		ORDER BY bill_date DESC, invoice_no ASC LIMIT 50 ";
	
	$result = $conn->query($query);
	$rowno = 1;
	while ($row = $result->fetch(PDO::FETCH_ASSOC)){
		$class = ($rowno % 2 == 0 ? "class='alternate'" : "");
		
		
		$str .= 
			"<tr $class>
			<td><a href='' onclick='billing_select(" . '"' .$row['id'] .'"'.");return false;'>" . $row['invoice_no']  . "</a></td>
			<td>".date("M d, Y", strtotime($row['bill_date']))."</td>
			<td>". number_format($row['amount_billed'], 2)."</td>" . 
			"</tr>";
		$rowno++;
	}
	$str .= "</table>";
	echo $str;
?>
