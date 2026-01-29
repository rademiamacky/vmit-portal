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
	$query = "SELECT * FROM check_exp_files WHERE check_exp_id = '$check_exp_id'";
	$res = $conn->query($query);
	if($res->rowCount() > 0){
		$rowno = 1;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$str .= "<tr>
			<td align='center'><a href='#' onclick='check_exp_files_delete(".'"'.$row['id'].'"'.")'>$rowno | <i class = 'mdi mdi-delete'></i></a></td>
				</td>
			<td><a href='../assets/scanned_files/".$row['filename']."' target='_blank'>". $row['filename']."</a></td></tr>";	
			$rowno++;
		}
		
	}else{
		$str .= "<tr><td colspan='2'>No records to display.</td></tr>";
	}	
	echo $str;
?>
		