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

	$check_exp_id = $_POST['check_exp_id'];
	$str = "";
	$query = "SELECT * FROM check_exp_item WHERE check_exp_id = '$check_exp_id'";
	$res = $conn->query($query);
	if($res->rowCount() > 0){
		$rowno = 1;
		$total = 0;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$total += $row['item_amount'];
			$str .= "<tr>
			<td align='center'><a href='#' onclick='check_exp_item_details(".'"'.$row['id'].'"'.")'>$rowno | <i class = 'mdi mdi-pencil-circle'></i></a></td>
				</td>
			<td>". urldecode($row['description'])."</td>
			<td>".select_value_by_id($conn, $row['account_id'], "account_name", "account") ."</td>
			<td align='right'>".number_format($row['item_amount'])."</td></tr>";	
			$rowno++;
		}
		$str .= "<tr><td colspan='3' align='right'><b>Total :</b></td><td align='right'><b>Php ".number_format($total)."</b></td></tr>";
	}else{
		$str .= "<tr><td colspan='4'>No records to display.</td></tr>";
	}	
	echo $str;
?>
		