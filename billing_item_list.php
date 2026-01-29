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
	$billing_id = $_POST['billing_id'];
	$query = "SELECT * FROM billing_item WHERE billing_id = '$billing_id' ORDER BY order_no";
	$res = $conn->query($query);
	if($res->rowCount() > 0){
		$rowno = 1;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$str .= "<tr>
				<td align='center'>$rowno</td>
				<td align='center'>".($row['qty'] > 0 ? $row['qty'] : "")."</td>
				<td align='center'>". $row['unit']."</td>
				<td align='left'>".$row['desc_item']."</td>
				<td align='center'>". number_format($row['unit_price'], 2)."</td>
				<td align='center'>". number_format($row['amount'], 2)."</td></tr>";
			$rowno++;
		}
	}else{
		$str .= "<tr><td colspan='6'>No records to display.</td></tr>";
	}
	echo $str;
?>
		