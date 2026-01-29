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

	$id = $_POST['id'];
	$table = $_POST['table'];
	$str = "";
	$query = "SELECT * FROM $table WHERE id = '$id'";
	$res = $conn->query($query);
	if($row = $res->fetch(PDO::FETCH_ASSOC)){
		if(isset($row['login_id'])){
			$str .= "Encoded By : ". select_value_by_id($conn, $row['login_id'], "CONCAT(lname, ', ', fname)", "emp");
			$str .= " dated ". format_date($row['last_update']);
		}else{
			$str .= "Encoded By : ". select_value_by_id($conn, $row['encoded_by_id'], "CONCAT(lname, ', ', fname)", "emp");
			$str .= " dated ". format_date($row['date_log']);
		}
	}

	echo $str;
?>
		