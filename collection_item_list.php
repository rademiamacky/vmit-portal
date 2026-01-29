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

	$str = "";
	$collection_id = $_POST['collection_id'];

	$query = "SELECT collection_item.*, billing.invoice_no, billing.bill_date
		FROM collection_item
		LEFT JOIN billing ON collection_item.billing_id = billing.id
		WHERE collection_id = '".$collection_id."' ORDER BY billing.invoice_no";
	$res = $conn->query($query);
	if($res->rowCount() > 0){
		$rowno = 1;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$str .= "<tr><td>$rowno</td>
				<td>".format_date($row['bill_date'])."</td>
				<td>". $row['invoice_no'] ."</td>
				<td align='right'>". number_format($row['billing_amount'], 2) ."</td>
				<td align='center'>
				<a href='#' onclick='delete_collection_item(".'"'.$row['id'].'"'.")'>
					Delete </a></td>
				</td></tr>";

			$rowno++;
		}
	}else{
		$str .= "<tr><td colspan='5'>NO RECORD TO DISPLAY</td></tr>";
	}


	echo $str;
?>
