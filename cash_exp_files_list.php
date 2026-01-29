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
	$id = $_POST['id'];
	$query = "SELECT * FROM cash_exp_files WHERE cash_exp_id = '$id'";
	$res = $conn->query($query);
	if($res->rowCount() > 0){
		$rowno = 1;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$str .= "<tr><td>$rowno <a href='../assets/scanned_files/".$row['filename']."' target='_blank'>".$row['filename']."</a></td>
				<td align='center'><a href='#' onclick='delete_cash_exp_files(".'"'.$row['id'].'"'.")'>Delete</a></td></tr>";
			$rowno++;
		}
	}else{
		$str .= "<tr><td colspan='2'>No records to display.</td></tr>";
	}
	echo $str;
?>
		